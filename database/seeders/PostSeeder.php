<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run()
    {
        Post::create([
            'title' => 'Belajar Laravel',
            'content' => 'Hari ini kita belajar dasar-dasar Laravel di CodeCorner!',
            'author' => 'Andi',
            'likes' => 3,
        ]);

        Post::create([
            'title' => 'Tips JavaScript',
            'content' => 'Gunakan console.log untuk debug, dan jangan lupa pakai let/const daripada var.',
            'author' => 'Budi',
            'likes' => 5,
        ]);

        Post::create([
            'title' => 'Ngoding Bareng',
            'content' => 'Besok ada sesi ngoding bareng di lab RPL. Yuk ikutan! #event #ngoding',
            'author' => 'Citra',
            'likes' => 2,
        ]);

        Post::create([
            'title' => 'Kenalan dengan Git',
            'content' => 'Git adalah version control system yang sangat penting untuk developer. #git #opensource',
            'author' => 'Dewi',
            'likes' => 4,
        ]);
    }
}
