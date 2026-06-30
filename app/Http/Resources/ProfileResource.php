<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'name' => $this->name,
            'bio' => $this->bio,
            'profileImage' => $this->profile_image_url,
            'posts' => $this->posts_count,
            'followers' => $this->followers_count,
            'following' => $this->following_count,
            'website' => $this->website,
            'highlights' => ProfileHighlightResource::collection($this->whenLoaded('highlights')),
        ];
    }
}
