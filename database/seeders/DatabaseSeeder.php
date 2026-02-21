<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Vote;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin & Tester
        User::factory()->create([
            'name' => 'Admin Ganteng',
            'username' => 'admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $me = User::factory()->create([
            'name' => 'User Biasa',
            'username' => 'user',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // 2. Buat Kategori Spesifik
        $categories = ['Lucu', 'Berita', 'Game', 'Musik', 'Edukasi'];
        foreach ($categories as $cat) {
            Category::factory()->create([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat)
            ]);
        }

        // 3. Buat 10 User Random Lainnya
        $users = User::factory(10)->create();
        // Gabungkan user saya + user random
        $allUsers = $users->push($me);

        // 4. Setiap User Posting Sesuatu
        $allUsers->each(function ($user) {
            // User posting 3-5 post
            Post::factory(rand(3, 5))->create([
                'user_id' => $user->id,
                'category_id' => Category::inRandomOrder()->first()->id,
            ])->each(function ($post) {

                // 5. Generate Random Votes & Comments untuk setiap post

                // Ambil 5 user acak buat nge-vote post ini
                $voters = \App\Models\User::inRandomOrder()->limit(5)->get();
                foreach ($voters as $voter) {
                    Vote::create([
                        'user_id' => $voter->id,
                        'post_id' => $post->id
                    ]);
                }

                // Ambil 3 user acak buat komen
                $commenters = \App\Models\User::inRandomOrder()->limit(3)->get();
                foreach ($commenters as $commenter) {
                    Comment::factory()->create([
                        'user_id' => $commenter->id,
                        'post_id' => $post->id
                    ]);
                }
            });
        });

        echo "Seeder berhasil! \n";
        echo "Login Admin: admin@test.com / password \n";
        echo "Login User: user@test.com / password \n";
    }
}
