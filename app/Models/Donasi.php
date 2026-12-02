<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    protected $table = 'donasis';
    protected $fillable = [
        'donatur_id',
        'kampanye_id',
        'tanggal_donasi',
        'tanggal_verifikasi',
        'nominal',
        'order_id',
        'payment_method',
        'payment_status',
        'payment_reference',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public const METODE_PEMBAYARAN = [
        'bca' => ['nama' => 'BCA Virtual Account', 'grup' => 'Transfer Bank', 'prefix' => '8801'],
        'bri' => ['nama' => 'BRI Virtual Account', 'grup' => 'Transfer Bank', 'prefix' => '8802'],
        'bni' => ['nama' => 'BNI Virtual Account', 'grup' => 'Transfer Bank', 'prefix' => '8803'],
        'mandiri' => ['nama' => 'Mandiri Virtual Account', 'grup' => 'Transfer Bank', 'prefix' => '8804'],
        'dana' => ['nama' => 'DANA', 'grup' => 'E-Wallet', 'prefix' => 'DN'],
        'gopay' => ['nama' => 'GoPay', 'grup' => 'E-Wallet', 'prefix' => 'GP'],
        'ovo' => ['nama' => 'OVO', 'grup' => 'E-Wallet', 'prefix' => 'OV'],
        'shopeepay' => ['nama' => 'ShopeePay', 'grup' => 'E-Wallet', 'prefix' => 'SP'],
        'qris' => ['nama' => 'QRIS (Simulasi)', 'grup' => 'QRIS', 'prefix' => 'QR'],
    ];

    public function getStatusEfektifAttribute(): string
    {
        if ($this->payment_status) {
            return $this->payment_status;
        }

        return $this->tanggal_verifikasi ? 'paid' : 'pending';
    }

    public function getMetodeNamaAttribute(): string
    {
        return self::METODE_PEMBAYARAN[$this->payment_method]['nama'] ?? strtoupper((string) $this->payment_method ?: 'Simulasi');
    }

    // Kode unik donasi, dipakai sebagai isi barcode. Contoh: GK-00123
    public function getKodeAttribute(): string
    {
        return 'GK-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function donatur() { return $this->belongsTo(Donatur::class); }
    public function kampanye() { return $this->belongsTo(Kampanye::class); }
}
