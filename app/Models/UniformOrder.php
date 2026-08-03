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

    public function payments()
    {
        return $this->hasMany(UniformOrderPayment::class)->orderBy('tanggal_bayar', 'asc')->orderBy('created_at', 'asc');
    }

    public function getTotalTerbayarAttribute()
    {
        return (float) $this->payments()->sum('jumlah_bayar');
    }

    public function getSisaPembayaranAttribute()
    {
        return max(0, (float) $this->total_harga - $this->total_terbayar);
    }

    public function syncStatusPembayaran()
    {
        $totalTerbayar = $this->total_terbayar;
        if ($totalTerbayar >= $this->total_harga && $this->total_harga > 0) {
            $this->status_pembayaran = 'lunas';
        } elseif ($totalTerbayar > 0) {
            $this->status_pembayaran = 'cicilan';
        } else {
            $this->status_pembayaran = 'belum_bayar';
        }
        $this->save();
    }
}

