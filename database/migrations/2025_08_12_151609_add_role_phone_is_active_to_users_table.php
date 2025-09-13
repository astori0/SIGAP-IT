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
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'role')) {
                $t->enum('role', ['pengadu','admin','kepala_dinas'])
                  ->default('pengadu')->after('password');
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $t->string('phone')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $t->boolean('is_active')->default(true)->after('phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            if (Schema::hasColumn('users', 'is_active')) $t->dropColumn('is_active');
            if (Schema::hasColumn('users', 'phone')) $t->dropColumn('phone');
            if (Schema::hasColumn('users', 'role')) $t->dropColumn('role');
        });
    }
};
