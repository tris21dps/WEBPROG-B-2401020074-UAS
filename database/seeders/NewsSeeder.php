<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        News::insert([
            [
                'slug' => 'ai-dalam-pendidikan',
                'title' => 'Pemanfaatan AI dalam Dunia Pendidikan',
                'category' => 'teknologi',
                'author' => 'Andi Pratama',
                'date' => '2025-10-25',
                'image' => 'ai.jpg',
                'content' => 'Kecerdasan buatan (AI) mulai digunakan...'
            ],
            [
                'slug' => 'timnas-menang-piala',
                'title' => 'Timnas Indonesia Menang di Piala Asia',
                'category' => 'olahraga',
                'author' => 'Rina Dewi',
                'date' => '2025-11-01',
                'image' => 'timnas.jpeg',
                'content' => 'Timnas Indonesia berhasil meraih kemenangan...'
            ],
            [
                'slug' => 'film-baru-hits',
                'title' => 'Film Baru “Langit Senja” Jadi Perbincangan',
                'category' => 'hiburan',
                'author' => 'Sinta Lestari',
                'date' => '2025-11-02',
                'image' => 'film.webp',
                'content' => 'Film “Langit Senja” berhasil menarik perhatian...'
            ]
        ]);
    }
}
