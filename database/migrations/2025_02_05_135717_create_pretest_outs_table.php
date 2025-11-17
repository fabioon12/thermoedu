<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pretest_outs', function (Blueprint $table) {
            $table->id();

            $table->text('pertanyaan');
            $table->string('gambar')->nullable();
            $table->string('jawaban_A')->nullable();
            $table->string('jawaban_B')->nullable();
            $table->string('jawaban_C')->nullable();
            $table->string('jawaban_D')->nullable();
            $table->string('jawaban_E')->nullable();
            $table->string('jawaban_benar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pretest_outs');
    }
};
