<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
{
    $request->validate([
        'category' => 'nullable|in:Anime,Drama,Manga,Light Novel',
    ]);

    $media = Media::with('users')
        ->search($request->query('search'))
        ->category($request->query('category'))
        ->paginate(10);

    return MediaResource::collection($media);
}

    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }
}
