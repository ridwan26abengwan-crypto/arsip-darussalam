<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiSekolah extends Model
{
    protected $table = 'pegawai_sekolah';

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'kelas',
        'no_hp',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];
}