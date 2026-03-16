<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function($kategori) {
            if ($kategori->produks()->count() > 0) {
                 throw new \Exception('Kategori tidak bisa dihapus karena masih digunakan oleh ' . $kategori->produks()->count() . ' produk!');
            }
        });
    }
}
