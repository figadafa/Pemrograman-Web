<header class="border-b border-white/10 bg-[#19152E]/50 backdrop-blur sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <div class="flex items-center space-x-12">
            <a href="{{ route('media.index') }}" class="text-2xl font-bold tracking-tight text-white hover:text-indigo-400 transition-colors">
                FlipPlay
            </a>
            <nav class="flex space-x-2">
                <a href="{{ route('media.index') }}" 
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('web.media.index') || request()->routeIs('web.media.show') ? 'bg-[#3D3762] text-white' : 'text-white/70 hover:text-white hover:bg-white/5' }}"
                   @if(request()->routeIs('web.media.index')) aria-current="page" @endif>
                    Katalog
                </a>
                <a href="{{ route('collection.index') }}" 
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('web.collection.index') ? 'bg-[#3D3762] text-white' : 'text-white/70 hover:text-white hover:bg-white/5' }}"
                   @if(request()->routeIs('web.collection.index')) aria-current="page" @endif>
                    Koleksi
                </a>
            </nav>
        </div>
        <div>
            <a href="{{ route('media.create') }}" class="inline-flex items-center justify-center h-12 px-6 rounded-[24px] bg-[#4F46E5] hover:bg-[#4338CA] text-white font-medium text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:ring-offset-2 focus:ring-offset-[#0A071B]">
                Tambah media
            </a>
        </div>
    </div>
</header>
