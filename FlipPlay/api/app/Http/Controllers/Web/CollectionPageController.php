<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\User;
use App\Services\CollectionService;
use Illuminate\Http\Request;

class CollectionPageController extends Controller
{
    protected $collectionService;

    public function __construct(CollectionService $collectionService)
    {
        $this->collectionService = $collectionService;
    }

    public function index(Request $request)
    {
        $selectedUser = null;
        if ($request->has('user')) {
            $selectedUser = User::with('media')->find($request->query('user'));
        }
        $users = User::all();
        return view('collection.index', compact('users', 'selectedUser'));
    }

    public function add(Request $request, Media $media)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user_id);
        
        if (!$this->collectionService->add($user, $media->id)) {
            return redirect()->back()->with('error', 'Media sudah ada di koleksi');
        }

        return redirect()->back()->with('success', 'Ditambahkan ke koleksi');
    }

    public function remove(Media $media, User $user)
    {
        if (!$this->collectionService->remove($user, $media)) {
            return redirect()->back()->with('error', 'Media tidak ada di koleksi');
        }

        return redirect()->back()->with('success', 'Media berhasil dihapus dari koleksi');
    }
}
