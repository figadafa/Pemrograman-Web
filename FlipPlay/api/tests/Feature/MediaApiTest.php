<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_media()
    {
        Media::factory()->count(15)->create();

        $response = $this->getJson('/api/media');

        $response->assertStatus(200)
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_index_can_filter_by_search()
    {
        Media::factory()->create(['title' => 'Target Media']);
        Media::factory()->create(['title' => 'Other Media']);

        $response = $this->getJson('/api/media?search=Target');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Target Media');
    }

    public function test_index_can_filter_by_category()
    {
        Media::factory()->create(['category' => 'Anime']);
        Media::factory()->create(['category' => 'Manga']);

        $this->getJson('/api/media?category=Manga')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'Manga');
    }

    public function test_index_without_category_returns_all_categories()
    {
        Media::factory()->create(['category' => 'Anime']);
        Media::factory()->create(['category' => 'Manga']);

        $this->getJson('/api/media?category=')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_index_rejects_unknown_category()
    {
        $this->getJson('/api/media?category=Film')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category']);
    }

    public function test_store_creates_new_media()
    {
        $data = [
            'title' => 'New Anime',
            'category' => 'Anime',
            'creator' => 'John Doe',
            'year' => 2024
        ];

        $response = $this->withHeaders($this->bearer($this->makeUser('creator')))
            ->postJson('/api/creator/media', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'New Anime');

        $this->assertDatabaseHas('media', ['title' => 'New Anime']);
    }

    public function test_store_fails_for_regular_user()
    {
        $data = [
            'title' => 'User Anime',
            'category' => 'Anime',
            'creator' => 'Jane Doe',
            'year' => 2024
        ];

        $response = $this->withHeaders($this->bearer($this->makeUser('user')))
            ->postJson('/api/creator/media', $data);

        $response->assertStatus(403);
    }

    public function test_store_fails_with_duplicate_title()
    {
        Media::create(['title' => 'Duplicate', 'category' => 'Anime', 'creator' => 'Test', 'year' => 2020]);

        $data = ['title' => 'Duplicate', 'category' => 'Anime', 'creator' => 'Test', 'year' => 2020];

        $response = $this->withHeaders($this->bearer($this->makeUser('creator')))
            ->postJson('/api/creator/media', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_show_returns_media_with_users()
    {
        $media = Media::factory()->create();
        $user = User::factory()->create();
        $media->users()->attach($user->id);

        $response = $this->getJson("/api/media/{$media->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.title', $media->title)
            ->assertJsonStructure(['data' => ['users']]);
    }

    public function test_update_media_successfully()
    {
        $media = Media::factory()->create(['title' => 'Old Title']);

        $response = $this->withHeaders($this->bearer($this->makeUser('creator')))
            ->putJson("/api/creator/media/{$media->id}", [
                'title' => 'New Title'
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'New Title');
    }

    public function test_update_with_same_title_success()
    {
        $media = Media::factory()->create(['title' => 'Same Title']);

        $response = $this->withHeaders($this->bearer($this->makeUser('creator')))
            ->putJson("/api/creator/media/{$media->id}", [
                'title' => 'Same Title',
                'category' => 'Drama'
            ]);

        $response->assertStatus(200);
    }

    public function test_destroy_media()
    {
        $media = Media::factory()->create();

        $response = $this->withHeaders($this->bearer($this->makeUser('creator')))
            ->deleteJson("/api/creator/media/{$media->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_add_to_collection()
    {
        $user = User::factory()->create();
        $media = Media::factory()->create();

        $response = $this->withHeaders($this->bearer($user))
            ->postJson("/api/users/{$user->id}/collection", [
                'media_id' => $media->id
            ]);

        $response->assertStatus(201);
        $this->assertTrue($user->media()->where('media_id', $media->id)->exists());
    }

    public function test_add_duplicate_to_collection_returns_409()
    {
        $user = User::factory()->create();
        $media = Media::factory()->create();
        $user->media()->attach($media->id);

        $response = $this->withHeaders($this->bearer($user))
            ->postJson("/api/users/{$user->id}/collection", [
                'media_id' => $media->id
            ]);

        $response->assertStatus(409);
    }

    public function test_remove_from_collection()
    {
        $user = User::factory()->create();
        $media = Media::factory()->create();
        $user->media()->attach($media->id);

        $response = $this->withHeaders($this->bearer($user))
            ->deleteJson("/api/users/{$user->id}/collection/{$media->id}");

        $response->assertStatus(200);
        $this->assertFalse($user->media()->where('media_id', $media->id)->exists());
    }
}
