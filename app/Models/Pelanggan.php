<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($pelanggan) {
            if ($pelanggan->total_hutang > 0) {
                throw new \Exception("Pelanggan '{$pelanggan->nama}' tidak bisa dihapus karena masih memiliki hutang Rp " . number_format($pelanggan->total_hutang, 0, ',', '.'));
            }
        });
    }

    public function hutangs()
    {
        return $this->hasMany(Hutang::class);
    }

    public function bayarHutangs()
    {
        return $this->hasMany(BayarHutang::class);
    }
}
