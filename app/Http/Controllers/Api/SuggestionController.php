<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuggestionResource;
use App\Models\Suggestion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SuggestionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return SuggestionResource::collection(
            Suggestion::query()->orderBy('sort_order')->get()
        );
    }
}
