<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $fillable = [
        'username',
        'profile_image_url',
        'sort_order',
    ];
}
