<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Perpustakaan Media</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if(app()->environment('testing'))
        <style>body { background: #0A071B; color: #FFFFFF; }</style>
    @else
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-full flex flex-col bg-[#0A071B] text-white font-sans antialiased">
    @include('partials.header')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-900/50 border border-emerald-500/30 text-emerald-200 text-sm" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-900/50 border border-rose-500/30 text-rose-200 text-sm" role="status">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-white/10 py-6 text-center text-sm text-white/40">
        &copy; {{ date('Y') }} FlipPlay. Hak cipta dilindungi.
    </footer>
</body>
</html>
