<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerRegistration extends Model
{
    protected $fillable = [
        'nama_lengkap', 'niat_nik', 'tempat_lahir', 'tanggal_lahir',
        'alamat_lengkap', 'domisili', 'tahun_latihan', 'tingkatan', 'lanah',
        'jenis_kelamin', 'whatsapp', 'email', 'pendidikan_terakhir', 'pekerjaan',
        'pengalaman_mengajar', 'hafalan_quran', 'kemampuan_tahsin', 'lanah_diminati',
        'motivasi', 'foto_diri', 'ktp', 'cv', 'status'
    ];
}
