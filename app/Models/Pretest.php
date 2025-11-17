<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Pretest extends Model
{
    // Pretest untuk ujian di dalam materi
    use HasFactory;
    protected $fillable = [
        'id',
        'fk_Elearning_id',
        'fk_materis_id',
        'pertanyaan',
        'jawaban_A',
        'jawaban_B',
        'jawaban_C',
        'jawaban_D',
        'jawaban_E',
        'jawaban_benar',
        'gambar'
    ];
}
