<?php

namespace App\Services;

use App\Models\Media;
use App\Models\User;

class CollectionService
{
    /**
     * Add media to user's collection.
     * Returns true if successfully attached, false if already attached.
     */
    public function add(User $user, int $mediaId): bool
    {
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return false;
        }

        $user->media()->attach($mediaId);
        return true;
    }

    /**
     * Remove media from user's collection.
     * Returns true if successfully detached, false if not found.
     */
    public function remove(User $user, Media $media): bool
    {
        if (!$user->media()->where('media_id', $media->id)->exists()) {
            return false;
        }

        $user->media()->detach($media->id);
        return true;
    }
}
