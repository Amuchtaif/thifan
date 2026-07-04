<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    protected $fillable = [
        'kode_pelatih',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'nomor_hp',
        'email',
        'alamat',
        'domisili',
        'pendidikan_terakhir',
        'tingkatan',
        'foto',
        'status',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lanahs()
    {
        return $this->belongsToMany(Lanah::class, 'coach_lanah');
    }

    public function sks()
    {
        return $this->hasMany(Sk::class);
    }
}
