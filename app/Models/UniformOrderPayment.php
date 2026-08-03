<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniformOrderPayment extends Model
{
    protected $fillable = [
        'uniform_order_id',
        'jumlah_bayar',
        'tanggal_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'catatan'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah_bayar' => 'float'
    ];

    public function uniformOrder()
    {
        return $this->belongsTo(UniformOrder::class);
    }
}
