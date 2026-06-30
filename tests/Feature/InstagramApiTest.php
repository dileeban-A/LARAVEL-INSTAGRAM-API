<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstagramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_stories_endpoint_returns_frontend_contract(): void
    {
        $this->seed();

        $this->getJson('/api/stories')
            ->assertOk()
            ->assertJsonPath('0.username', 'prince_dileeb')
            ->assertJsonPath('0.image', 'https://i.pravatar.cc/150?img=1')
            ->assertJsonCount(4);
    }

    public function test_posts_endpoint_returns_frontend_contract(): void
    {
        $this->seed();

        $this->getJson('/api/posts')
            ->assertOk()
            ->assertJsonPath('1.username', 'lee')
            ->assertJsonPath('1.profileImage', 'https://i.pravatar.cc/150?img=2')
            ->assertJsonPath('1.postImage', 'https://picsum.photos/id/1025/600/600')
            ->assertJsonPath('1.likes', 986)
            ->assertJsonPath('1.comments', 31)
            ->assertJsonPath('1.time', '5h')
            ->assertJsonCount(4);
    }

    public function test_profile_endpoint_returns_highlights(): void
    {
        $this->seed();

        $this->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('username', 'Prince_Dileeban')
            ->assertJsonPath('profileImage', 'https://i.pravatar.cc/300?img=1')
            ->assertJsonPath('highlights.0.title', 'Travel')
            ->assertJsonCount(3, 'highlights');
    }

    public function test_story_detail_endpoint_returns_one_story(): void
    {
        $this->seed();

        $this->getJson('/api/stories/3')
            ->assertOk()
            ->assertJsonPath('id', '3')
            ->assertJsonPath('username', 'philip')
            ->assertJsonPath('image', 'https://i.pravatar.cc/150?img=3');
    }

    public function test_profile_can_be_updated_with_frontend_contract(): void
    {
        $this->seed();

        $this->putJson('/api/profile', [
            'username' => 'Prince_Dileeban',
            'name' => 'Prince Lee',
            'bio' => 'React + Laravel API Developer',
            'profileImage' => 'https://i.pravatar.cc/300?img=8',
            'posts' => 25,
            'followers' => 1300,
            'following' => 181,
            'website' => 'https://github.com/princelee',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Prince Lee')
            ->assertJsonPath('bio', 'React + Laravel API Developer')
            ->assertJsonPath('profileImage', 'https://i.pravatar.cc/300?img=8')
            ->assertJsonPath('posts', 25)
            ->assertJsonPath('followers', 1300)
            ->assertJsonPath('following', 181)
            ->assertJsonCount(3, 'highlights');
    }

    public function test_feed_endpoint_returns_combined_home_payload(): void
    {
        $this->seed();

        $this->getJson('/api/feed')
            ->assertOk()
            ->assertJsonCount(4, 'stories')
            ->assertJsonCount(4, 'posts')
            ->assertJsonCount(4, 'suggestions')
            ->assertJsonPath('profile.username', 'Prince_Dileeban');
    }
}
