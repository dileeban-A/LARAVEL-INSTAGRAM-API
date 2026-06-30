<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'username',
        'image_url',
        'sort_order',
    ];
}
