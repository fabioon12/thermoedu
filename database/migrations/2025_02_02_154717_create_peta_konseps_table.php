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
        Schema::create('peta_konseps', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('media');
            // $table->unsignedBigInteger('fk_Elearning_id');

            // $table->foreign('fk_Elearning_id')->on('e_learning')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peta_konseps');
    }
};
