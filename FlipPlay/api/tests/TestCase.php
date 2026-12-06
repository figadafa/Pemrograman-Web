<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

abstract class TestCase extends BaseTestCase
{
    protected function makeUser(string $role = 'user'): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->save();

        return $user;
    }

    protected function bearer(User $user): array
    {
        return ['Authorization' => 'Bearer '.JWTAuth::fromUser($user)];
    }

    protected function loginAsUser(?User $user = null): string
    {
        $user ??= User::factory()->create(['role' => 'user']);
        return auth('api')->login($user);
    }

    protected function loginAsCreator(?User $user = null): string
    {
        $user ??= User::factory()->create(['role' => 'creator']);
        return auth('api')->login($user);
    }
}
