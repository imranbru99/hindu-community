<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatsangNight extends Model
{
    protected $table = 'satsang_nights';

    protected $fillable = ['circle_name', 'text_name', 'host_name', 'next_on', 'seats', 'bhajan', 'topic'];

    protected $casts = ['next_on' => 'date', 'bhajan' => 'boolean'];
}
