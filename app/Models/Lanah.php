<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lanah extends Model
{
    protected $fillable = [
        'kode_lanah',
        'nama_lanah',
        'jenjang',
        'keterangan',
        'status'
    ];

    public function coaches()
    {
        return $this->belongsToMany(Coach::class, 'coach_lanah');
    }

    public function tamids()
    {
        return $this->hasMany(Tamid::class);
    }
}
