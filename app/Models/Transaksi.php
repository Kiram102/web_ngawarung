<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'total',
        'uang_bayar',
        'kembalian',
        'metode_pembayaran',
        'status_pembayaran',
        'snap_token',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'total' => 'decimal:0',
        'uang_bayar' => 'decimal:0',
        'kembalian' => 'decimal:0',
    ];

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function manajemenKeuangans()
    {
        return $this->hasMany(ManajemenKeuangan::class);
    }
}
