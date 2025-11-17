<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiPostPre extends Model
{
    use HasFactory;

    protected $fillable = [
        'fk_user_id',
        'fk_Elearning_id',
        'fk_materis_id',
        'type',
        'nilai_exercise',
        'pretest',
        'postest'
    ];

    public function elearning()
    {
        return $this->belongsTo(ELearning::class, 'fk_Elearning_id');
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'fk_materis_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'fk_user_id');
    }
}
