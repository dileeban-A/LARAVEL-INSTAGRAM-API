<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    protected $fillable = [
        'username',
        'name',
        'bio',
        'profile_image_url',
        'posts_count',
        'followers_count',
        'following_count',
        'website',
    ];

    public function highlights(): HasMany
    {
        return $this->hasMany(ProfileHighlight::class)->orderBy('sort_order');
    }
}
