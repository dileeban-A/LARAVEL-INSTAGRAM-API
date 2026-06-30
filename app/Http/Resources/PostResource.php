<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'username' => $this->username,
            'profileImage' => $this->profile_image_url,
            'postImage' => $this->post_image_url,
            'caption' => $this->caption,
            'likes' => $this->likes_count,
            'comments' => $this->comments_count,
            'time' => $this->posted_ago,
        ];
    }
}
