<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Collection\AddToCollectionRequest;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use App\Services\CollectionService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private CollectionService $collectionService) {}

    public function collection(Request $request, User $user)
    {
        $currentUser = $request->user('api');
        if ($currentUser->id !== $user->id) {
            return response()->json(['message' => 'Anda tidak dapat mengubah koleksi pengguna lain'], 403);
        }

        return new UserResource($currentUser->load('media'));
    }

    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $currentUser = $request->user('api');
        if ($currentUser->id !== $user->id) {
            return response()->json(['message' => 'Anda tidak dapat mengubah koleksi pengguna lain'], 403);
        }

        if (!$this->collectionService->add($currentUser, $request->validated()['media_id'])) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        return response()->json(['message' => 'Ditambahkan ke koleksi'], 201);
    }

    public function removeFromCollection(Request $request, User $user, Media $media)
    {
        $currentUser = $request->user('api');
        if ($currentUser->id !== $user->id) {
            return response()->json(['message' => 'Anda tidak dapat mengubah koleksi pengguna lain'], 403);
        }

        if (!$this->collectionService->remove($currentUser, $media)) {
            return response()->json(['message' => 'Media tidak ada di koleksi'], 404);
        }

        return response()->json(['message' => 'Dihapus dari koleksi']);
    }
}
