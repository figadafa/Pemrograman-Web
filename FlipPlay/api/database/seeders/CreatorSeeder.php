<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('CREATOR_EMAIL');
        $password = env('CREATOR_PASSWORD');

        if (!$email || !$password) {
            $this->command->warn('CREATOR_EMAIL atau CREATOR_PASSWORD tidak diset di .env. Creator tidak dibuat.');
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Creator Utama',
                'password' => Hash::make($password),
                'role' => 'creator',
            ]
        );
    }
}
