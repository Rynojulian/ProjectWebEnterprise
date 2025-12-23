<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom yang dibutuhkan agar tidak error SQL "Column not found"
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Cek jika kolom 'status' belum ada, maka buat baru
            if (!Schema::hasColumn('submissions', 'status')) {
                $table->string('status')->default('pending')->after('title');
            }

            // Cek jika kolom 'max_similarity' belum ada, maka buat baru
            if (!Schema::hasColumn('submissions', 'max_similarity')) {
                $table->integer('max_similarity')->default(0)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus kolom jika migrasi di-rollback
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['status', 'max_similarity']);
        });
    }
};