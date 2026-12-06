@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-white">Koleksi</h1>
            <p class="text-white/60 text-sm mt-1">Daftar media yang dimiliki pengguna.</p>
        </div>
        <form action="{{ route('collection.index') }}" method="GET" class="flex items-center gap-3">
            <label for="user" class="sr-only">Pilih Pengguna</label>
            <select name="user" id="user" class="w-64 h-12 text-sm" onchange="this.form.submit()">
                <option value="">Pilih pengguna...</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(request('user') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($selectedUser)
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-white">Koleksi {{ $selectedUser->name }}</h2>
                <span class="text-sm text-white/60">{{ $selectedUser->media->count() }} media</span>
            </div>

            <div class="bg-[#19152E] rounded-[24px] border border-white/10 overflow-hidden">
                <div class="divide-y divide-white/10">
                    @forelse($selectedUser->media as $item)
                        <div class="p-6 flex items-center justify-between hover:bg-white/[0.02] transition-colors">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-3">
                                    <span class="text-xs px-2.5 py-1 rounded-full bg-white/10 text-white/80 font-medium">{{ $item->category }}</span>
                                    <span class="text-sm text-white/60 tabular-nums">{{ $item->year }}</span>
                                </div>
                                <h3 class="text-[21px] font-semibold text-white">
                                    <a href="{{ route('media.show', $item->id) }}" class="hover:text-indigo-400 transition-colors">{{ $item->title }}</a>
                                </h3>
                                <p class="text-sm text-white/60">{{ $item->creator }}</p>
                            </div>
                            <div>
                                <form action="{{ route('collection.remove', [$item->id, $selectedUser->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-rose-400 hover:text-rose-300 transition-colors">
                                        Hapus dari koleksi
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center space-y-4">
                            <p class="text-white/60 text-base">Belum ada media di koleksi {{ $selectedUser->name }}.</p>
                            <a href="{{ route('media.index') }}" class="inline-block px-6 py-3 rounded-[24px] bg-[#4F46E5] text-white text-sm font-medium hover:bg-[#4338CA]">
                                Jelajahi katalog
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="bg-[#19152E] rounded-[24px] border border-white/10 p-12 text-center">
            <p class="text-white/60">Pilih pengguna untuk melihat koleksi mereka.</p>
        </div>
    @endif
</div>
@endsection
