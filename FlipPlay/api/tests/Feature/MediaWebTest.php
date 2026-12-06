<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_index_page_loads()
    {
        $response = $this->get(route('media.index'));
        $response->assertStatus(200);
    }

    public function test_media_create_page_loads()
    {
        $response = $this->get(route('media.create'));
        $response->assertStatus(200);
    }

    public function test_media_store_redirects_on_success()
    {
        $data = [
            'title' => 'Web Anime',
            'category' => 'Anime',
            'creator' => 'Creator',
            'year' => 2023
        ];

        $response = $this->post(route('media.store'), $data);
        $response->assertRedirect(route('media.index'));
        $this->assertDatabaseHas('media', ['title' => 'Web Anime']);
    }

    public function test_media_show_page_loads()
    {
        $media = Media::factory()->create();
        $response = $this->get(route('media.show', $media->id));
        $response->assertStatus(200);
    }

    public function test_collection_index_page_loads()
    {
        $response = $this->get(route('collection.index'));
        $response->assertStatus(200);
    }

    public function test_collection_add_and_remove_via_web()
    {
        $user = User::factory()->create();
        $media = Media::factory()->create();

        // Add
        $response = $this->post(route('collection.add', $media->id), [
            'user_id' => $user->id
        ]);
        $response->assertRedirect();
        $this->assertTrue($user->media()->where('media_id', $media->id)->exists());

        // Remove
        $response = $this->delete(route('collection.remove', [$media->id, $user->id]));
        $response->assertRedirect();
        $this->assertFalse($user->media()->where('media_id', $media->id)->exists());
    }
}
