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
        Schema::create('pretests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_Elearning_id');
            $table->unsignedBigInteger('fk_materis_id');
            $table->string('gambar')->nullable();
            $table->text('pertanyaan');
            $table->string('jawaban_A')->nullable();
            $table->string('jawaban_B')->nullable();
            $table->string('jawaban_C')->nullable();
            $table->string('jawaban_D')->nullable();
            $table->string('jawaban_E')->nullable();
            $table->string('jawaban_benar')->nullable();
            $table->timestamps();

            $table->foreign('fk_Elearning_id')->on('e_learning')->references('id')->onDelete('cascade');
            $table->foreign('fk_materis_id')->on('materis')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pretests');
    }
};
