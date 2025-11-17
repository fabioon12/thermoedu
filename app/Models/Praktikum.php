<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Praktikum extends Model
{
    protected $table = 'praktikums';

    protected $fillable = [
        'nama_praktikum',
        'file',
        'link',
    ];
}
