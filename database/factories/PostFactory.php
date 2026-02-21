<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['image', 'video']);

        // Placeholder image random ukuran 640x480
        $dummyImage = 'https://picsum.photos/seed/' . $this->faker->unique()->word . '/640/480';

        return [
            'user_id' => \App\Models\User::factory(), // Akan di-override di seeder
            'category_id' => \App\Models\Category::factory(),
            'title' => $this->faker->sentence(5),
            'slug' => $this->faker->slug(),
            'caption' => $this->faker->sentence(10),
            'type' => $type,
            'file_path' => $type === 'image' ? $dummyImage : 'https://www.w3schools.com/html/mov_bbb.mp4', // Dummy video pendek
            'thumbnail_path' => $dummyImage, // Pake gambar sama buat thumbnail video
            'status' => 'active',
            'view_count' => $this->faker->numberBetween(0, 1000),
        ];
    }
}
