<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreMediaRequest;
use App\Http\Requests\Media\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Services\ThumbnailService;
use Illuminate\Http\Request;

class CreatorMediaController extends Controller
{
    public function __construct(private ThumbnailService $thumbnails) {}

    public function index(Request $request)
    {
        return MediaResource::collection(
            Media::with('users')->search($request->query('search'))->paginate(10)
        );
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->safe()->except(['thumbnail']);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->thumbnails->store($request->file('thumbnail'));
        }

        return (new MediaResource(Media::create($data)))->response()->setStatusCode(201);
    }

    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    public function update(UpdateMediaRequest $request, Media $media)
    {
        $data = $request->safe()->except(['thumbnail']);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->thumbnails->replace(
                $media->thumbnail_path,
                $request->file('thumbnail')
            );
        }

        $media->update($data);
        return new MediaResource($media->fresh()->load('users'));
    }

    public function destroy(Media $media)
    {
        $this->thumbnails->delete($media->thumbnail_path);
        $media->delete();
        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
