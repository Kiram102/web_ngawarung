<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'nama_produk',
        'harga',
        'qty',
        'subtotal',
        'user_id'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'qty' => 'integer',
    ];

    /**
     * Relasi ke tabel produks
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
