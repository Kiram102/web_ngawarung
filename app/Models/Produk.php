<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'stok',
        'harga',
        'barcode',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'produk_id');
    }

    public function cart(){
        return $this->hasMany(Cart::class, 'produk_id');
    }

    public function stok_masuk(){
        return $this->hasMany(StokMasuk::class, 'product_id'); // PERHATIKAN: product_id bukan produk_id
    }

    public function stok_keluar(){
        return $this->hasMany(StokKeluar::class, 'produk_id');
    }

    public function hutangs()
    {
        return $this->hasMany(Hutang::class, 'produk_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($produk) {

            $jumlahCart = $produk->cart()->count();
            if ($jumlahCart > 0) {
                throw new \Exception("Produk '{$produk->nama_produk}' tidak bisa dihapus karena masih ada {$jumlahCart} item di keranjang!");
            }

            $jumlahTransaksi = $produk->detailTransaksis()->count();
            if ($jumlahTransaksi > 0) {
                throw new \Exception("Produk '{$produk->nama_produk}' tidak bisa dihapus karena sudah pernah ditransaksikan {$jumlahTransaksi} kali!");
            }

            $jumlahStokMasuk = $produk->stok_masuk()->count();
            if ($jumlahStokMasuk > 0) {
                throw new \Exception("Produk '{$produk->nama_produk}' tidak bisa dihapus karena memiliki {$jumlahStokMasuk} riwayat stok masuk!");
            }

            $jumlahStokKeluar = $produk->stok_keluar()->count();
            if ($jumlahStokKeluar > 0) {
                throw new \Exception("Produk '{$produk->nama_produk}' tidak bisa dihapus karena memiliki {$jumlahStokKeluar} riwayat stok keluar!");
            }

            $jumlahHutang = $produk->hutangs()->count();
            if ($jumlahHutang > 0) {
                throw new \Exception("Produk '{$produk->nama_produk}' tidak bisa dihapus karena masih digunakan oleh {$jumlahHutang} hutang!");
            }
        });
    }
}
