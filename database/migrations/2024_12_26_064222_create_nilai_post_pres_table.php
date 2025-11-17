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
        Schema::create('nilai_post_pres', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_user_id');
            $table->unsignedBigInteger('fk_Elearning_id')->nullable();
            $table->unsignedBigInteger('fk_materis_id')->nullable();
            $table->string('nilai_exercise')->nullable();
            $table->string('type');
            // $table->string('postest')->nullable();
            $table->timestamps();

            $table->foreign('fk_user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('fk_Elearning_id')->on('e_learning')->references('id')->onDelete('cascade');
            $table->foreign('fk_materis_id')->on('materis')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_post_pres');
    }
};
