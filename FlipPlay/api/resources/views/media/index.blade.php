@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-white">Katalog</h1>
            <p class="text-white/60 text-sm mt-1">Jelajahi perpustakaan media digital FlipPlay.</p>
        </div>
        <form action="{{ route('media.index') }}" method="GET" class="flex items-center gap-3">
            <label for="search" class="sr-only">Cari media</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari judul media..." class="w-64 h-12 text-sm">
            <button type="submit" class="h-12 px-6 rounded-[24px] bg-[#19152E] border border-white/20 hover:bg-white/10 text-white font-medium text-sm transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('media.index') }}" class="h-12 px-4 flex items-center text-sm text-white/60 hover:text-white">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-[#19152E] rounded-[24px] border border-white/10 overflow-hidden">
        <div class="divide-y divide-white/10">
            @forelse($media as $item)
                <div class="p-6 flex items-center justify-between hover:bg-white/[0.02] transition-colors">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-xs px-2.5 py-1 rounded-full bg-white/10 text-white/80 font-medium">{{ $item->category }}</span>
                            <span class="text-sm text-white/60 tabular-nums">{{ $item->year }}</span>
                        </div>
                        <h2>
                            <a href="{{ route('media.show', $item->id) }}" class="text-[21px] font-semibold text-white hover:text-indigo-400 transition-colors">
                                {{ $item->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-white/60">Kreator: {{ $item->creator }}</p>
                    </div>
                    <div>
                        <a href="{{ route('media.show', $item->id) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium bg-white/5 hover:bg-white/10 text-white transition-colors">
                            Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center space-y-4">
                    <p class="text-white/60 text-base">Tidak ada media yang cocok. Ubah kata kunci.</p>
                    <a href="{{ route('media.index') }}" class="inline-block px-6 py-3 rounded-[24px] bg-[#4F46E5] text-white text-sm font-medium hover:bg-[#4338CA]">
                        Lihat semua katalog
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    @if($media->hasPages())
        <div class="mt-6">
            {{ $media->appends(['search' => request('search')])->links() }}
        </div>
    @endif
</div>
@endsection
