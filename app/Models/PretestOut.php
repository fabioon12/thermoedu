<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PretestOut extends Model
{
    //Pretest diluar materu
    use HasFactory;
    protected $fillable = [
        'id',
        'pertanyaan',
        'jawaban_A',
        'jawaban_B',
        'jawaban_C',
        'jawaban_D',
        'jawaban_E',
        'jawaban_benar',
        'gambar',
    ];
}
