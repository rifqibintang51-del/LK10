<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LK10 - Aplikasi Laravel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800">
    <nav class="bg-slate-800 text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-wide flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-indigo-400"></i> LK10
            </a>
            <div class="flex items-center gap-5 text-sm">
                <a href="{{ route('home') }}" class="hover:text-indigo-300 transition flex items-center gap-1">
                    <i class="fa-solid fa-house text-xs"></i> Home
                </a>
                <a href="{{ route('security-checklist') }}" class="hover:text-indigo-300 transition flex items-center gap-1">
                    <i class="fa-solid fa-shield-halved text-xs"></i> Security Checklist
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-300 transition flex items-center gap-1">
                        <i class="fa-solid fa-gauge-high text-xs"></i> Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-rose-500/80 hover:bg-rose-500 px-3 py-1.5 rounded-md transition text-xs font-medium">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                        </button>
                    </form>
                    <span class="text-slate-400 text-xs">Halo, {{ Auth::user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-300 transition flex items-center gap-1">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-indigo-500 hover:bg-indigo-600 px-3 py-1.5 rounded-md transition text-xs font-medium">
                        <i class="fa-solid fa-user-plus mr-1"></i> Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-md text-sm">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-rose-50 border border-rose-300 text-rose-700 px-4 py-3 rounded-md text-sm">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-800 text-slate-500 text-center py-4 mt-8 text-sm">
        <p>&copy; {{ date('Y') }} LK10 - Tugas Keamanan Aplikasi Web</p>
    </footer>
</body>
</html>
