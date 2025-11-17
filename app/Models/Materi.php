<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'media',
        'gambar_materi',
        'fk_Elearning_id',
        'urutan'
    ];

    public function pretests()
    {
        return $this->hasMany(Pretest::class, 'fk_materis_id');
    }

    

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($elearning) {
            $elearning->pretest()->delete();
        });
    }
}
