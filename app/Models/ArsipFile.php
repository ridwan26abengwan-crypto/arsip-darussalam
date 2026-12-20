<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipFile extends Model {
    protected $fillable = ['arsip_id', 'nama_file', 'path_file', 'tipe_file', 'ukuran'];

    public const FOTO_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    public const VIDEO_EXT = ['mp4', 'mov', 'avi', 'mkv', 'webm', '3gp'];

    public static function kategoriDariEkstensi(?string $ext): string {
        $ext = strtolower((string) $ext);
        if (in_array($ext, self::FOTO_EXT, true)) return 'foto';
        if (in_array($ext, self::VIDEO_EXT, true)) return 'video';
        return 'dokumen';
    }

    /** foto | video | dokumen */
    public function getKategoriMediaAttribute(): string {
        $ext = pathinfo((string) $this->path_file, PATHINFO_EXTENSION) ?: $this->tipe_file;
        return self::kategoriDariEkstensi($ext);
    }

    public function arsip() {
        return $this->belongsTo(Arsip::class);
    }
}