<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Profile;
use App\Models\Story;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password'],
        );

        $stories = [
            ['username' => 'prince_dileeb', 'image_url' => 'https://i.pravatar.cc/150?img=1'],
            ['username' => 'lee', 'image_url' => 'https://i.pravatar.cc/150?img=2'],
            ['username' => 'philip', 'image_url' => 'https://i.pravatar.cc/150?img=3'],
            ['username' => 'vasanth', 'image_url' => 'https://i.pravatar.cc/150?img=4'],
        ];

        foreach ($stories as $index => $story) {
            Story::updateOrCreate(
                ['username' => $story['username']],
                $story + ['sort_order' => $index + 1],
            );
        }

        $posts = [
            [
                'username' => 'prince_dileeb',
                'profile_image_url' => 'https://i.pravatar.cc/150?img=1',
                'post_image_url' => 'https://picsum.photos/id/1011/600/600',
                'caption' => 'Learning React every day 🚀',
                'likes_count' => 1523,
                'comments_count' => 48,
                'posted_ago' => '2h',
            ],
            [
                'username' => 'lee',
                'profile_image_url' => 'https://i.pravatar.cc/150?img=2',
                'post_image_url' => 'https://picsum.photos/id/1025/600/600',
                'caption' => 'Weekend vibes 😎',
                'likes_count' => 986,
                'comments_count' => 31,
                'posted_ago' => '5h',
            ],
            [
                'username' => 'philip',
                'profile_image_url' => 'https://i.pravatar.cc/150?img=3',
                'post_image_url' => 'https://picsum.photos/id/1035/600/600',
                'caption' => 'Nature is beautiful 🌴',
                'likes_count' => 2435,
                'comments_count' => 96,
                'posted_ago' => '8h',
            ],
            [
                'username' => 'vasanth',
                'profile_image_url' => 'https://i.pravatar.cc/150?img=4',
                'post_image_url' => 'https://picsum.photos/id/1040/600/600',
                'caption' => 'Coffee + Code ☕💻',
                'likes_count' => 1250,
                'comments_count' => 22,
                'posted_ago' => '12h',
            ],
        ];

        foreach ($posts as $index => $post) {
            Post::updateOrCreate(
                ['username' => $post['username'], 'post_image_url' => $post['post_image_url']],
                $post + ['sort_order' => $index + 1],
            );
        }

        $suggestions = [
            ['username' => 'kumar', 'profile_image_url' => 'https://i.pravatar.cc/150?img=5'],
            ['username' => 'guna', 'profile_image_url' => 'https://i.pravatar.cc/150?img=6'],
            ['username' => 'hari', 'profile_image_url' => 'https://i.pravatar.cc/150?img=7'],
            ['username' => 'vignesh', 'profile_image_url' => 'https://i.pravatar.cc/150?img=4'],
        ];

        foreach ($suggestions as $index => $suggestion) {
            Suggestion::updateOrCreate(
                ['username' => $suggestion['username']],
                $suggestion + ['sort_order' => $index + 1],
            );
        }

        $profile = Profile::updateOrCreate(
            ['username' => 'Prince_Dileeban'],
            [
                'name' => 'Dileeban',
                'bio' => 'React + Laravel Developer 🚀',
                'profile_image_url' => 'https://i.pravatar.cc/300?img=1',
                'posts_count' => 24,
                'followers_count' => 1250,
                'following_count' => 180,
                'website' => 'https://github.com/princelee',
            ],
        );

        $highlights = [
            ['title' => 'Travel', 'image_url' => 'https://picsum.photos/100?random=11'],
            ['title' => 'Work', 'image_url' => 'https://picsum.photos/100?random=12'],
            ['title' => 'Friends', 'image_url' => 'https://picsum.photos/100?random=13'],
        ];

        foreach ($highlights as $index => $highlight) {
            $profile->highlights()->updateOrCreate(
                ['title' => $highlight['title']],
                $highlight + ['sort_order' => $index + 1],
            );
        }
    }
}
