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
    /*Schema::create('users', function (Blueprint $t) {
      $t->id();
      $t->string('name');
      $t->string('email')->unique();
      $t->string('password');
      $t->enum('role', ['pengadu','admin','kepala_dinas'])->index();
      $t->string('phone')->nullable();
      $t->boolean('is_active')->default(true);
      $t->timestamps();
    }); */

    Schema::create('categories', function (Blueprint $t) {
      $t->id();
      $t->string('name');
      $t->string('slug')->unique();
      $t->timestamps();
    });

    Schema::create('tickets', function (Blueprint $t) {
      $t->id();
      $t->string('code')->unique();
      $t->foreignId('user_id')->constrained()->cascadeOnDelete();
      $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
      $t->string('subject');
      $t->text('description');
      $t->enum('priority', ['low','medium','high'])->default('medium');
      $t->enum('status', ['submitted','proposed','approved','rejected','in_progress','resolved','closed'])->default('submitted')->index();
      $t->timestamp('closed_at')->nullable();
      $t->ipAddress('created_by_ip')->nullable();
      $t->timestamps();
    });

    Schema::create('ticket_attachments', function (Blueprint $t) {
      $t->id();
      $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
      $t->string('path');
      $t->string('original_name');
      $t->string('mime',100);
      $t->unsignedBigInteger('size');
      $t->timestamps();
      $t->index(['ticket_id']);
    });

    Schema::create('dispositions', function (Blueprint $t) {
      $t->id();
      $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
      $t->foreignId('proposed_by_admin_id')->constrained('users')->cascadeOnDelete();
      $t->foreignId('decided_by_head_id')->nullable()->constrained('users')->nullOnDelete();
      $t->enum('status', ['proposed','approved','rejected'])->default('proposed')->index();
      $t->text('note')->nullable();
      $t->timestamp('decided_at')->nullable();
      $t->timestamps();
    });

    Schema::create('ticket_status_histories', function (Blueprint $t) {
      $t->id();
      $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
      $t->string('from_status', 32)->nullable();
      $t->string('to_status', 32);
      $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
      $t->text('note')->nullable();
      $t->timestamps();
    });

    Schema::create('ticket_daily_counters', function (Blueprint $t) {
      $t->date('ticket_date')->primary();
      $t->unsignedInteger('seq')->default(0);
      $t->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('ticket_daily_counters');
    Schema::dropIfExists('ticket_status_histories');
    Schema::dropIfExists('dispositions');
    Schema::dropIfExists('ticket_attachments');
    Schema::dropIfExists('tickets');
    Schema::dropIfExists('categories');
    Schema::dropIfExists('users');
  }
};
