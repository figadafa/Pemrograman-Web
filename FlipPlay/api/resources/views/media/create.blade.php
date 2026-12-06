@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <div>
        <h1 class="text-4xl font-bold tracking-tight text-white">Tambah media</h1>
        <p class="text-white/60 text-sm mt-1">Tambahkan karya baru ke dalam katalog FlipPlay.</p>
    </div>

    <form action="{{ route('media.store') }}" method="POST" class="bg-[#19152E] rounded-[24px] border border-white/10 p-8 space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="title" class="block text-sm font-medium text-white">Judul media <span class="text-rose-400">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full h-12 @error('title') border-rose-500 @enderror" aria-invalid="@error('title') true @else false @enderror" aria-describedby="title-error">
            @error('title')
                <p id="title-error" class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="category" class="block text-sm font-medium text-white">Kategori <span class="text-rose-400">*</span></label>
                <select id="category" name="category" required class="w-full h-12 @error('category') border-rose-500 @enderror" aria-describedby="category-error">
                    <option value="">Pilih kategori</option>
                    <option value="Anime" @selected(old('category') == 'Anime')>Anime</option>
                    <option value="Drama" @selected(old('category') == 'Drama')>Drama</option>
                    <option value="Manga" @selected(old('category') == 'Manga')>Manga</option>
                    <option value="Light Novel" @selected(old('category') == 'Light Novel')>Light Novel</option>
                </select>
                @error('category')
                    <p id="category-error" class="text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="year" class="block text-sm font-medium text-white">Tahun <span class="text-rose-400">*</span></label>
                <input type="number" id="year" name="year" value="{{ old('year') }}" min="1900" max="2100" required class="w-full h-12 @error('year') border-rose-500 @enderror" aria-describedby="year-error">
                @error('year')
                    <p id="year-error" class="text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label for="creator" class="block text-sm font-medium text-white">Kreator <span class="text-rose-400">*</span></label>
            <input type="text" id="creator" name="creator" value="{{ old('creator') }}" required class="w-full h-12 @error('creator') border-rose-500 @enderror" aria-describedby="creator-error">
            @error('creator')
                <p id="creator-error" class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="studio" class="block text-sm font-medium text-white">Studio</label>
                <input type="text" id="studio" name="studio" value="{{ old('studio') }}" class="w-full h-12">
            </div>
            <div class="space-y-2">
                <label for="country" class="block text-sm font-medium text-white">Negara</label>
                <input type="text" id="country" name="country" value="{{ old('country') }}" class="w-full h-12">
            </div>
        </div>

        <div class="space-y-2">
            <label for="genre" class="block text-sm font-medium text-white">Genre</label>
            <input type="text" id="genre" name="genre" value="{{ old('genre') }}" class="w-full h-12" placeholder="Contoh: Fantasy, Action">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label for="total_volumes" class="block text-sm font-medium text-white">Total Volume</label>
                <input type="number" id="total_volumes" name="total_volumes" value="{{ old('total_volumes') }}" min="0" class="w-full h-12">
            </div>
            <div class="space-y-2">
                <label for="duration_minutes" class="block text-sm font-medium text-white">Durasi (Menit)</label>
                <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes') }}" min="0" class="w-full h-12">
            </div>
            <div class="space-y-2">
                <label for="total_chapters" class="block text-sm font-medium text-white">Total Bab</label>
                <input type="number" id="total_chapters" name="total_chapters" value="{{ old('total_chapters') }}" min="0" class="w-full h-12">
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end space-x-4">
            <a href="{{ route('media.index') }}" class="px-6 py-3 rounded-[24px] border border-white/20 text-white font-medium text-sm hover:bg-white/5 transition-colors">
                Batal
            </a>
            <button type="submit" class="h-12 px-8 rounded-[24px] bg-[#4F46E5] hover:bg-[#4338CA] text-white font-medium text-sm transition-colors">
                Simpan media
            </button>
        </div>
    </form>
</div>
@endsection
