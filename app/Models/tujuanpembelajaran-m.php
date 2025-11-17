<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class tujuanpembelajaran extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'tautan',
        'fk_Elearning_id',
    ];
}
