<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawai_sekolah', function (Blueprint $table) {
            if (!Schema::hasColumn('pegawai_sekolah', 'kelas')) {
                $table->string('kelas', 10)->nullable()->after('jabatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pegawai_sekolah', function (Blueprint $table) {
            if (Schema::hasColumn('pegawai_sekolah', 'kelas')) {
                $table->dropColumn('kelas');
            }
        });
    }
};