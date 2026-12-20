<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Kiriman portal guru yang berisi foto/video tapi tersimpan sebagai "file" dipindah ke "dokumentasi".
    public function up(): void
    {
        $exts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'mov', 'avi', 'mkv', 'webm', '3gp'];
        $ids = DB::table('arsips')
            ->where('sumber', 'portal-guru')
            ->where('jenis', 'file')
            ->whereIn('id', DB::table('arsip_files')->whereIn(DB::raw('LOWER(tipe_file)'), $exts)->select('arsip_id'))
            ->pluck('id');
        if ($ids->isNotEmpty()) {
            DB::table('arsips')->whereIn('id', $ids)->update(['jenis' => 'dokumentasi']);
        }
    }

    public function down(): void {}
};
