<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\StoryResource;
use App\Http\Resources\SuggestionResource;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Story;
use App\Models\Suggestion;
use Illuminate\Http\JsonResponse;

class FeedController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'stories' => StoryResource::collection(
                Story::query()->orderBy('sort_order')->get()
            ),
            'posts' => PostResource::collection(
                Post::query()->orderBy('sort_order')->get()
            ),
            'suggestions' => SuggestionResource::collection(
                Suggestion::query()->orderBy('sort_order')->get()
            ),
            'profile' => ProfileResource::make(
                Profile::query()->with('highlights')->firstOrFail()
            ),
        ]);
    }
}
