<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `arsips` MODIFY COLUMN `jenis` ENUM('dokumentasi','file','sarana') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("DELETE FROM `arsips` WHERE `jenis` = 'sarana'");
        DB::statement("ALTER TABLE `arsips` MODIFY COLUMN `jenis` ENUM('dokumentasi','file') NOT NULL");
    }
};