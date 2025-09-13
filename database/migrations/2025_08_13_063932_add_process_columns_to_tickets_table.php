<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('tickets', function (Blueprint $t) {
            $t->foreignId('handler_admin_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $t->timestamp('started_at')->nullable()->after('status');
            $t->timestamp('resolved_at')->nullable()->after('started_at');
            // closed_at sudah ada
        });
    }
    public function down(): void {
        Schema::table('tickets', function (Blueprint $t) {
            $t->dropConstrainedForeignId('handler_admin_id');
            $t->dropColumn(['started_at','resolved_at']);
        });
    }
};
