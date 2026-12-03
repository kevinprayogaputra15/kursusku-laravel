<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Foto Participant (path relatif di disk "public"), boleh kosong. */
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};
