
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Role yang digunakan: admin dan operator.
     */
    public function up(): void
    {
        // Buat kolom role jika belum tersedia
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('operator');
            });
        }

        // Ubah role lama user menjadi operator
        DB::table('users')
            ->where('role', 'user')
            ->update(['role' => 'operator']);
    }

    public function down(): void
    {
        // Hapus kolom role ketika rollback
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
