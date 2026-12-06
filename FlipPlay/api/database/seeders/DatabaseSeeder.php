<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CreatorSeeder::class);

        $userA = User::create(['name' => 'Pengguna A', 'email' => 'a@example.com', 'password' => Hash::make('password')]);
        $userB = User::create(['name' => 'Pengguna B', 'email' => 'b@example.com', 'password' => Hash::make('password')]);
        $userC = User::create(['name' => 'Pengguna C', 'email' => 'c@example.com', 'password' => Hash::make('password')]);

        $frieren = Media::create(['title' => 'Sousou no Frieren', 'category' => 'Anime', 'creator' => 'Kanehito Yamada', 'year' => 2023]);
        $moving = Media::create(['title' => 'Moving', 'category' => 'Drama', 'creator' => 'Kang Full', 'year' => 2023]);
        $bluebox = Media::create(['title' => 'Ao no Hako (Blue Box)', 'category' => 'Manga', 'creator' => 'Kouji Miura', 'year' => 2021]);
        $eightysix = Media::create(['title' => '86: Eighty-Six', 'category' => 'Light Novel', 'creator' => 'Asato Asato', 'year' => 2017]);
        $kusuriya = Media::create(['title' => 'Kusuriya no Hitorigoto', 'category' => 'Anime', 'creator' => 'Natsu Hyūga', 'year' => 2023]);
        $sakamoto = Media::create(['title' => 'Sakamoto Days', 'category' => 'Manga', 'creator' => 'Yuto Suzuki', 'year' => 2020]);

        $userA->media()->attach([$frieren->id, $moving->id, $bluebox->id, $eightysix->id, $kusuriya->id, $sakamoto->id]);
        $userB->media()->attach([$frieren->id, $bluebox->id, $kusuriya->id]);
    }
}
