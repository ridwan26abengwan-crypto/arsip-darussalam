<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsips', function (Blueprint $table) {
            if (!Schema::hasColumn('arsips', 'nama_guru')) {
                $table->string('nama_guru')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'unit_guru')) {
                $table->string('unit_guru')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'mapel_guru')) {
                $table->string('mapel_guru')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'kategori_kirim')) {
                $table->string('kategori_kirim')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'sumber')) {
                $table->string('sumber', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('arsips', function (Blueprint $table) {
            foreach (['nama_guru', 'unit_guru', 'mapel_guru', 'kategori_kirim', 'sumber'] as $c) {
                if (Schema::hasColumn('arsips', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
