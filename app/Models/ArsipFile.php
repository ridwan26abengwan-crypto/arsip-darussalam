<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipFile extends Model {
    protected $fillable = ['arsip_id', 'nama_file', 'path_file', 'tipe_file', 'ukuran'];

    public function arsip() {
        return $this->belongsTo(Arsip::class);
    }
}