<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sk extends Model
{
    protected $fillable = [
        'nomor_sk',
        'tahun',
        'coach_id',
        'daftar_lanah',
        'tanggal_terbit',
        'masa_berlaku_mulai',
        'masa_berlaku_selesai',
        'status',
        'catatan_penolakan'
    ];

    protected $casts = [
        'daftar_lanah' => 'array',
        'tanggal_terbit' => 'date',
        'masa_berlaku_mulai' => 'date',
        'masa_berlaku_selesai' => 'date',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }
}
