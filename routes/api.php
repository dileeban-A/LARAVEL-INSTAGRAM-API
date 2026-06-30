<?php

use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StoryController;
use App\Http\Controllers\Api\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::get('/feed', FeedController::class);
Route::get('/stories', [StoryController::class, 'index']);
Route::get('/stories/{story}', [StoryController::class, 'show']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/suggestions', [SuggestionController::class, 'index']);
Route::get('/profile', [ProfileController::class, 'show']);
Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update']);
