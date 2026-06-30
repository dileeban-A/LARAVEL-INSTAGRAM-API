<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return StoryResource::collection(
            Story::query()->orderBy('sort_order')->get()
        );
    }

    public function show(Story $story): StoryResource
    {
        return StoryResource::make($story);
    }
}
