<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    protected $table = 'discussions';

    protected $fillable = [
        'user_id',
        'reflection_id',
        'chat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reflection()
    {
        return $this->belongsTo(Refleksi::class, 'reflection_id');
    }
}
