<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('submission_compares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->onDelete('cascade');
            $table->string('filename');
            $table->float('similarity');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('submission_compares');
    }
};
