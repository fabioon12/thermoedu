<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ELearning extends Model
{
    use HasFactory;
    protected $table = 'e_learning';

    protected $fillable = [
        'mata_pelajaran',
        'tautan',
        'jenjang',
        'gambar_cover'
    ];

    public function nilaiPostPre()
    {
        return $this->hasMany(NilaiPostPre::class, 'fk_Elearning_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'fk_Elearning_id');
    }

    public function capaian()
    {
        return $this->hasMany(Capaian::class, 'fk_Elearning_id');
    }

    public function pretest()
    {
        return $this->hasMany(Pretest::class, 'fk_Elearning_id');
    }

    public function petaKonsep()
    {
        return $this->hasOne(PetaKonsep::class, 'fk_ElearningId');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($elearning) {
            $elearning->nilaiPostPre()->delete();
            $elearning->materi()->delete();
            $elearning->capaian()->delete();
            $elearning->pretest()->delete();
        });
    }
}
