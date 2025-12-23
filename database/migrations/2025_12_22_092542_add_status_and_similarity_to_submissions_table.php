<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Menambahkan kolom status setelah kolom title
            // Kolom ini yang tadi menyebabkan error "Unknown column status"
            if (!Schema::hasColumn('submissions', 'status')) {
                $table->string('status')->default('pending')->after('title');
            }

            // Menambahkan kolom skor similarity setelah kolom status
            if (!Schema::hasColumn('submissions', 'max_similarity')) {
                $table->integer('max_similarity')->default(0)->after('status');
            }
        });
    }

    /**
     * Batalkan migrasi (Rollback).
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['status', 'max_similarity']);
        });
    }
};