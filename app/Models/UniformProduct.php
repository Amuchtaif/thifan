<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniformProduct extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
        'foto',
        'status'
    ];

    public function orders()
    {
        return $this->hasMany(UniformOrder::class);
    }
}
