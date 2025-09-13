<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah data lama 'low' -> 'medium' dulu agar aman saat alter enum
        DB::table('tickets')->where('priority','low')->update(['priority'=>'medium']);
        // Alter enum (MySQL/MariaDB): ganti daftar nilai dan default
        DB::statement("ALTER TABLE `tickets` MODIFY `priority` ENUM('medium','high') NOT NULL DEFAULT 'medium'");
    }
    public function down(): void {
        // Optional rollback: tambahkan kembali 'low'
        DB::statement("ALTER TABLE `tickets` MODIFY `priority` ENUM('low','medium','high') NOT NULL DEFAULT 'medium'");
    }
    
};
