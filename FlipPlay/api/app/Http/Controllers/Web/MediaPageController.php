<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\User;
use App\Http\Requests\Media\StoreMediaRequest;
use App\Http\Requests\Media\UpdateMediaRequest;
use Illuminate\Http\Request;

class MediaPageController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::search($request->query('search'))->paginate(10);
        return view('media.index', compact('media'));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(StoreMediaRequest $request)
    {
        Media::create($request->validated());
        return redirect()->route('media.index')->with('success', 'Media berhasil disimpan');
    }

    public function show(Media $media)
    {
        $media->load('users');
        $users = User::all();
        return view('media.show', compact('media', 'users'));
    }
}
