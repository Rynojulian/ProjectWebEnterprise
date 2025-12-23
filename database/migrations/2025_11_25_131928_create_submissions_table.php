<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('title');
            $table->string('file_path');   // path file upload
            $table->float('similarity')->default(0); // skor plagiasi %

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('submissions');
    }
};
