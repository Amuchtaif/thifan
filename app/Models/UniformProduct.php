<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniformProduct extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok_per_ukuran',
        'stok',
        'deskripsi',
        'foto',
        'status'
    ];

    protected $casts = [
        'stok_per_ukuran' => 'array'
    ];

    public function orders()
    {
        return $this->hasMany(UniformOrder::class);
    }

    /**
     * Get stock per size with default fallback array.
     */
    public function getStokPerUkuranAttribute($value)
    {
        $decoded = is_string($value) ? json_decode($value, true) : $value;
        if (!is_array($decoded)) {
            $decoded = [];
        }

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $result = [];
        foreach ($sizes as $size) {
            $result[$size] = isset($decoded[$size]) ? (int) $decoded[$size] : 0;
        }
        return $result;
    }

    /**
     * Get total stock dynamically from size breakdown.
     */
    public function getTotalStokAttribute()
    {
        return array_sum($this->stok_per_ukuran ?: []);
    }

    /**
     * Get human-readable per size stock string.
     */
    public function getStokPerUkuranStringAttribute()
    {
        $parts = [];
        foreach ($this->stok_per_ukuran as $size => $qty) {
            if ($qty > 0) {
                $parts[] = "{$size}: {$qty}";
            }
        }
        return !empty($parts) ? implode(', ', $parts) : 'Semua ukuran habis';
    }

    /**
     * Deduct stock for specified sizes.
     */
    public function potongStok(array $rekapUkuran)
    {
        $stokMap = $this->stok_per_ukuran;
        foreach ($rekapUkuran as $size => $qty) {
            if ($qty > 0) {
                $current = isset($stokMap[$size]) ? (int)$stokMap[$size] : 0;
                $stokMap[$size] = max(0, $current - (int)$qty);
            }
        }

        $totalStok = array_sum($stokMap);
        $this->stok_per_ukuran = $stokMap;
        $this->stok = $totalStok;

        if ($totalStok <= 0) {
            $this->status = 'habis';
        }

        $this->save();
    }

    /**
     * Restore stock for specified sizes.
     */
    public function kembalikanStok(array $rekapUkuran)
    {
        $stokMap = $this->stok_per_ukuran;
        foreach ($rekapUkuran as $size => $qty) {
            if ($qty > 0) {
                $current = isset($stokMap[$size]) ? (int)$stokMap[$size] : 0;
                $stokMap[$size] = $current + (int)$qty;
            }
        }

        $totalStok = array_sum($stokMap);
        $this->stok_per_ukuran = $stokMap;
        $this->stok = $totalStok;

        if ($totalStok > 0 && $this->status === 'habis') {
            $this->status = 'tersedia';
        }

        $this->save();
    }
}
