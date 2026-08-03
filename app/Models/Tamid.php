<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamid extends Model
{
    protected $fillable = [
        'nis_internal',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_orang_tua',
        'nama_ayah',
        'nama_ibu',
        'nomor_hp_orang_tua',
        'alamat',
        'lanah_id',
        'status'
    ];

    public function lanah()
    {
        return $this->belongsTo(Lanah::class);
    }
}
