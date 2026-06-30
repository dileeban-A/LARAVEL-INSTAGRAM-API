<?php

namespace App\Http\Requests;

use App\Models\Profile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $profileId = Profile::query()->value('id');

        return [
            'username' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('profiles', 'username')->ignore($profileId),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:500'],
            'profileImage' => ['sometimes', 'required', 'url', 'max:2048'],
            'posts' => ['sometimes', 'integer', 'min:0'],
            'followers' => ['sometimes', 'integer', 'min:0'],
            'following' => ['sometimes', 'integer', 'min:0'],
            'website' => ['sometimes', 'nullable', 'url', 'max:2048'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function profileAttributes(): array
    {
        $validated = $this->validated();

        $map = [
            'profileImage' => 'profile_image_url',
            'posts' => 'posts_count',
            'followers' => 'followers_count',
            'following' => 'following_count',
        ];

        foreach ($map as $inputKey => $column) {
            if (array_key_exists($inputKey, $validated)) {
                $validated[$column] = $validated[$inputKey];
                unset($validated[$inputKey]);
            }
        }

        return $validated;
    }
}
