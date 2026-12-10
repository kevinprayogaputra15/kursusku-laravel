<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** UAS 16 - Audit Log aktivitas Admin/Staff (CREATE, UPDATE, DELETE). */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Nullable + nullOnDelete: log tetap ada walaupun akun staf dihapus.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 10);            // CREATE | UPDATE | DELETE
            $table->string('module', 50);            // Course | Participant | Enrollment
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('description', 255);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['action', 'module']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
