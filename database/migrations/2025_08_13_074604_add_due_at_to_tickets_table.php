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
            $t->timestamp('due_at')->nullable()->index()->after('status');
        });
    }
    public function down(): void {
        Schema::table('tickets', function (Blueprint $t) {
            $t->dropColumn('due_at');
        });
    }
};
