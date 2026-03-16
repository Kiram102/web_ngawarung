<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuks';

    protected $guarded = ['id'];

       public function produk(){
        return $this->belongsTo(Produk::class, 'product_id');
    }
}
