<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // Urutan tampil role
    private const URUTAN_ROLE = ['super_admin', 'admin', 'petugas', 'penggalang_dana', 'donatur'];

    // Role yang boleh diberikan Admin biasa. Role admin & super_admin hanya oleh Super Admin.
    private const ROLE_ADMIN_BIASA = ['petugas', 'penggalang_dana', 'donatur'];

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $role = $request->query('role');

        $users = User::with('roles')
            ->when($cari !== '', fn ($q) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")
            ))
            ->when(in_array($role, self::URUTAN_ROLE, true), fn ($q) => $q->role($role))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'users'      => $users,
            'urutanRole' => self::URUTAN_ROLE,
            'rolesBoleh' => $this->rolesBoleh($request->user()),
            'ringkasan'  => Role::withCount('users')->pluck('users_count', 'name'),
            'total'      => User::count(),
        ]);
    }

    public function updateRole(Request $request, User $user)
    {
        $aktor = $request->user();

        $request->validate(['role' => ['required', Rule::in($this->rolesBoleh($aktor))]]);

        abort_if($user->id === $aktor->id, 422, __('Tidak dapat mengubah role akun sendiri.'));

        // Admin biasa tidak boleh menyentuh akun admin / super admin
        abort_if(
            ! $aktor->hasRole('super_admin') && $user->hasAnyRole(['admin', 'super_admin']),
            403,
            __('Hanya Super Admin yang dapat mengubah akun admin.')
        );

        // Jangan sampai sistem kehilangan Super Admin terakhir
        abort_if(
            $user->hasRole('super_admin') && $request->role !== 'super_admin' && User::role('super_admin')->count() <= 1,
            422,
            __('Minimal harus ada satu Super Admin.')
        );

        $user->syncRoles($request->role);

        Notifikasi::kirim($user, 'Rolemu diubah menjadi :role.', ['role' => __($request->role)],
            route('dashboard', [], false), 'info');

        return back()->with('success', __('Role :nama diubah menjadi :role.', ['nama' => $user->name, 'role' => __($request->role)]));
    }

    private function rolesBoleh(User $aktor): array
    {
        return $aktor->hasRole('super_admin')
            ? array_values(array_diff(self::URUTAN_ROLE, ['super_admin']))
            : self::ROLE_ADMIN_BIASA;
    }
}
