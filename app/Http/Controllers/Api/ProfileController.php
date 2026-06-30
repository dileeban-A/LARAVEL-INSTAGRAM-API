<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function show(): ProfileResource
    {
        return ProfileResource::make(
            Profile::query()->with('highlights')->firstOrFail()
        );
    }

    public function update(UpdateProfileRequest $request): ProfileResource
    {
        $profile = Profile::query()->with('highlights')->firstOrFail();

        $profile->update($request->profileAttributes());

        return ProfileResource::make($profile->refresh()->load('highlights'));
    }
}
