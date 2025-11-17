<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('e_learning', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade');
            $table->string('mata_pelajaran')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->enum('jenjang', ['SMP', 'SMA']);
            $table->string('gambar_cover')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_learning');
    }
};
