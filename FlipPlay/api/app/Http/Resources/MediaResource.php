<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'creator' => $this->creator,
            'year' => $this->year,
            'studio' => $this->studio,
            'country' => $this->country,
            'genre' => $this->genre,
            'total_volumes' => $this->total_volumes,
            'duration_minutes' => $this->duration_minutes,
            'total_chapters' => $this->total_chapters,
            'thumbnail_path' => $this->thumbnail_path,
            'thumbnail_url' => $this->thumbnail_path
                ? Storage::disk('public')->url($this->thumbnail_path)
                : null,
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
