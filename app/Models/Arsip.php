<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model {
    protected $fillable = ['nama_arsip', 'jenis', 'keterangan', 'tanggal', 'kelas', 'nama_guru', 'unit_guru', 'mapel_guru', 'kategori_kirim', 'sumber'];

    public function files() {
        return $this->hasMany(ArsipFile::class);
    }
}