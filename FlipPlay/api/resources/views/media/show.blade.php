@extends('layouts.app')

@section('content')
<div class="space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-start">
        <!-- Artwork Section -->
        <div class="relative group">
            <!-- Glow Indigo -->
            <div class="absolute -inset-1 bg-indigo-500 rounded-[24px] blur-2xl opacity-20 group-hover:opacity-30 transition-opacity"></div>
            <div class="relative aspect-[3/4] bg-[#19152E] rounded-[24px] border border-white/10 flex flex-col items-center justify-center p-8 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <span class="text-white/40 text-sm font-medium">Belum ada sampul</span>
            </div>
        </div>

        <!-- Info Section -->
        <div class="md:col-span-2 space-y-8">
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <span class="text-xs px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-400 font-medium border border-indigo-500/20">{{ $media->category }}</span>
                    <span class="text-sm text-white/60 tabular-nums">{{ $media->year }}</span>
                </div>
                <h1 class="text-5xl font-bold tracking-tight text-white">{{ $media->title }}</h1>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-6">
                <dl class="space-y-6">
                    <div>
                        <dt class="text-xs font-medium text-white/40 uppercase tracking-wider">Kreator</dt>
                        <dd class="mt-1 text-lg text-white font-medium">{{ $media->creator }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-white/40 uppercase tracking-wider">Studio / Penerbit</dt>
                        <dd class="mt-1 text-lg text-white font-medium">{{ $media->studio ?? 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-white/40 uppercase tracking-wider">Negara Asal</dt>
                        <dd class="mt-1 text-lg text-white font-medium">{{ $media->country ?? 'Belum diisi' }}</dd>
                    </div>
                </dl>
                <dl class="space-y-6">
                    <div>
                        <dt class="text-xs font-medium text-white/40 uppercase tracking-wider">Genre</dt>
                        <dd class="mt-1 text-lg text-white font-medium">{{ $media->genre ?? 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-white/40 uppercase tracking-wider">Statistik</dt>
                        <dd class="mt-1 text-white/80 text-sm space-y-1">
                            @if($media->total_volumes) <p>{{ $media->total_volumes }} Volume</p> @endif
                            @if($media->total_chapters) <p>{{ $media->total_chapters }} Bab</p> @endif
                            @if($media->duration_minutes) <p>{{ $media->duration_minutes }} Menit</p> @endif
                            @if(!$media->total_volumes && !$media->total_chapters && !$media->duration_minutes)
                                <p class="text-white/40 italic">Belum diisi</p>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="pt-8 border-t border-white/10 space-y-6">
                <h2 class="text-2xl font-bold text-white">Koleksi</h2>
                
                <div class="bg-[#19152E] p-6 rounded-[24px] border border-white/10 space-y-6">
                    <form action="{{ route('collection.add', $media->id) }}" method="POST" class="flex flex-col sm:flex-row items-end gap-4">
                        @csrf
                        <div class="flex-1 w-full space-y-2">
                            <label for="user_id" class="block text-xs font-medium text-white/40 uppercase">Pilih pengguna</label>
                            <select name="user_id" id="user_id" class="w-full h-12" required>
                                <option value="">Pilih...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="h-12 px-8 rounded-[24px] bg-[#4F46E5] hover:bg-[#4338CA] text-white font-medium text-sm transition-colors whitespace-nowrap">
                            Tambah ke koleksi
                        </button>
                    </form>

                    <div class="space-y-4">
                        <h3 class="text-sm font-medium text-white/60">Dimiliki oleh:</h3>
                        <div class="flex flex-wrap gap-2">
                            @forelse($media->users as $u)
                                <div class="flex items-center space-x-2 bg-white/5 border border-white/10 rounded-full pl-3 pr-2 py-1">
                                    <span class="text-xs font-medium text-white/80">{{ $u->name }}</span>
                                    <form action="{{ route('collection.remove', [$media->id, $u->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-white/20 hover:text-rose-400 transition-colors" title="Hapus dari koleksi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <p class="text-sm text-white/40 italic">Belum ada pengguna yang memiliki ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
