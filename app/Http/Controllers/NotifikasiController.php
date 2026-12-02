<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $notifikasis = $request->user()->notifications()->paginate(15);

        return view('notifikasi.index', compact('notifikasis'));
    }

    public function jumlah(Request $request)
    {
        return response()->json(['jumlah' => $request->user()->unreadNotifications()->count()]);
    }

    // Tandai dibaca lalu arahkan ke halaman terkait
    public function buka(Request $request, string $id)
    {
        $n = $request->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        $url = $n->data['url'] ?? null;
        $aman = is_string($url) && str_starts_with($url, '/') && ! str_starts_with($url, '//');

        return redirect($aman ? $url : route('notifikasi.index'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    }
}
