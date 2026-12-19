<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arsip extends Model {
    protected $fillable = ['nama_arsip', 'jenis', 'keterangan', 'tanggal', 'kelas'];

    public function files() {
        return $this->hasMany(ArsipFile::class);
    }
}