<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model {
    protected $fillable = ['siswa_id', 'jenis_pembayaran_id', 'jumlah_bayar', 'tanggal_bayar', 'status'];

    public function siswa() {
        return $this->belongsTo(Siswa::class);
    }

    public function jenisPembayaran() {
        return $this->belongsTo(JenisPembayaran::class);
    }
}