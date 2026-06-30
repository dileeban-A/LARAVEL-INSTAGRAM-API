<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'username',
        'profile_image_url',
        'post_image_url',
        'caption',
        'likes_count',
        'comments_count',
        'posted_ago',
        'sort_order',
    ];
}
