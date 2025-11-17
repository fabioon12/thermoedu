<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refleksi extends Model
{
    protected $table = 'reflections';

    protected $fillable = [
        'file',
        'link',
        'title',
    ];

    public function discussions()
    {
        return $this->hasMany(Discussion::class, 'reflection_id');
    }
}
