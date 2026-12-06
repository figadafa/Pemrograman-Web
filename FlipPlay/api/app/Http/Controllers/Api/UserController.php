<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Media;
use App\Http\Resources\UserResource;
use App\Http\Requests\Collection\AddToCollectionRequest;
use App\Services\CollectionService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $collectionService;

    public function __construct(CollectionService $collectionService)
    {
        $this->collectionService = $collectionService;
    }

    public function collection(User $user)
    {
        $user->load('media');
        return new UserResource($user);
    }

    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated()['media_id'];

        if (!$this->collectionService->add($user, $mediaId)) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi'], 201);
    }

    public function removeFromCollection(User $user, Media $media)
    {
        if (!$this->collectionService->remove($user, $media)) {
            return response()->json(['message' => 'Media tidak ada di koleksi'], 404);
        }

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi'], 200);
    }
}
