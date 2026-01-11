<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\SocialMedia;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentDummySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $socialMedia = SocialMedia::first();

        if (!$user || !$socialMedia) {
            $this->command->error('User atau Social Media tidak ditemukan. Jalankan seeder lain terlebih dahulu.');
            return;
        }

        $comments = [
            ['comment' => 'Aplikasi ini sangat bagus dan keren sekali!', 'status' => 'positif'],
            ['comment' => 'Tampilan mantap, fitur lengkap, sangat membantu', 'status' => 'positif'],
            ['comment' => 'Suka banget dengan aplikasi ini, hebat!', 'status' => 'positif'],
            ['comment' => 'Aplikasi jelek, tidak bisa dipakai', 'status' => 'negatif'],
            ['comment' => 'Buruk sekali, banyak bug dan error', 'status' => 'negatif'],
            ['comment' => 'Tidak suka, pengalaman buruk', 'status' => 'negatif'],
            ['comment' => 'Biasa saja, tidak ada yang spesial', 'status' => 'netral'],
            ['comment' => 'Cukup lumayan untuk dipakai', 'status' => 'netral'],
            ['comment' => 'Standar saja, tidak buruk tapi tidak istimewa', 'status' => 'netral'],
            ['comment' => 'Wow keren banget aplikasinya, sangat membantu pekerjaan', 'status' => 'positif'],
        ];

        foreach ($comments as $commentData) {
            Comment::create([
                'user_id_232187' => $user->id_232187,
                'social_media_id_232187' => $socialMedia->id_232187,
                'comment_232187' => $commentData['comment'],
                'status_232187' => $commentData['status'],
                'created_at_232187' => now()->subDays(rand(0, 30)),
                'updated_at_232187' => now(),
            ]);
        }

        $this->command->info('✅ Berhasil menambahkan ' . count($comments) . ' komentar dummy');
    }
}
