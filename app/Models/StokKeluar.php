<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokKeluar extends Model
{
    protected $table = 'stok_keluars';
    

    protected $fillable = [
        'produk_id',
        'quantity',
        'jenis_keluar',
        'keterangan',
        'tanggal_keluar',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'tanggal_keluar' => 'date',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
