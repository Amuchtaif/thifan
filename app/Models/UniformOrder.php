<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniformOrder extends Model
{
    protected $fillable = [
        'nomor_pesanan',
        'coach_id',
        'uniform_product_id',
        'rekap_ukuran',
        'total_harga',
        'status_pembayaran',
        'status_pesanan',
        'bukti_pembayaran',
        'catatan'
    ];

    protected $casts = [
        'rekap_ukuran' => 'array'
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function uniformProduct()
    {
        return $this->belongsTo(UniformProduct::class);
    }
}
