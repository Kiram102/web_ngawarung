<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManajemenKeuangan extends Model
{
    protected $fillable = [
        'uang',
        'type',
        'keterangan',
        'transaksi_id',
        'tanggal',
        'stok_masuk_id',
        'hutang_id',
        'bayar_id'
    ];

    protected $casts = [
        'uang' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
