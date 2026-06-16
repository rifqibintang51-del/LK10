@extends('layouts.app')

@section('title', 'Dashboard - LK10')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">
            <i class="fa-solid fa-gauge-high text-indigo-500 mr-2"></i>Dashboard
        </h1>
        <p class="text-slate-500 mb-6">Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Halaman ini hanya bisa diakses oleh user yang sudah login.</p>

        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="font-semibold text-blue-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-user-circle"></i> Profil User
                </h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-1 text-slate-500 w-32">ID</td>
                        <td class="py-1 font-medium">: {{ Auth::user()->id }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Nama</td>
                        <td class="py-1 font-medium">: {{ Auth::user()->name }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Email</td>
                        <td class="py-1 font-medium">: {{ Auth::user()->email }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500">Terdaftar</td>
                        <td class="py-1 font-medium">: {{ Auth::user()->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-6">
                <h3 class="font-semibold text-emerald-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-lock"></i> Status Keamanan
                </h3>
                <ul class="text-sm space-y-2 text-slate-700">
                    <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Login terautentikasi (session-based)</li>
                    <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Route dilindungi middleware <code class="bg-emerald-100 px-1 rounded text-xs">auth</code></li>
                    <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Password di-hash dengan bcrypt</li>
                    <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>Output di-escape oleh Blade</li>
                    <li><i class="fa-solid fa-check text-emerald-500 mr-2 text-xs"></i>CSRF token aktif</li>
                </ul>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-lg p-6 mb-8">
            <h3 class="font-semibold text-amber-800 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-plug"></i> Coba API Endpoint
            </h3>
            <p class="text-sm text-slate-600 mb-3">Klik tombol di bawah untuk mengambil data dari API JSON:</p>
            <button onclick="fetchUsers()" class="bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700 transition text-sm font-medium">
                <i class="fa-solid fa-terminal mr-1"></i> GET /api/users
            </button>
            <pre id="api-result" class="mt-3 bg-slate-900 text-emerald-400 p-4 rounded-md text-sm overflow-x-auto hidden font-mono"></pre>
        </div>

        <div class="bg-rose-50 border border-rose-200 rounded-lg p-6">
            <h3 class="font-semibold text-rose-800 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> Potensi Risiko Keamanan (Awareness)
            </h3>
            <div class="text-sm space-y-3">
                <div>
                    <strong class="text-rose-700">XSS (Cross-Site Scripting):</strong>
                    <p class="text-slate-600">Jika output tidak di-escape, attacker bisa menyisipkan JavaScript berbahaya.
                    Laravel Blade <code>{{ '{{' }}</code> <code>{{ '}}' }}</code> otomatis mencegah ini.
                    Jangan pernah gunakan <code>&#123;!! !!&#125;</code> untuk data dari user.</p>
                </div>
                <div>
                    <strong class="text-rose-700">SQL Injection:</strong>
                    <p class="text-slate-600">Jika input user langsung dimasukkan ke query SQL, attacker bisa memanipulasi database.
                    Eloquent ORM dan Query Builder Laravel menggunakan prepared statements untuk mencegah ini.</p>
                </div>
                <div>
                    <strong class="text-rose-700">CSRF (Cross-Site Request Forgery):</strong>
                    <p class="text-slate-600">Attacker bisa memaksa browser user mengirim request tanpa sepengetahuan user.
                    Token <code>&#64;csrf</code> di setiap form POST mencegah serangan ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function fetchUsers() {
        const resultEl = document.getElementById('api-result');
        resultEl.classList.remove('hidden');
        resultEl.textContent = 'Loading...';

        try {
            const response = await fetch('/api/users');
            const data = await response.json();
            resultEl.textContent = JSON.stringify(data, null, 2);
        } catch (error) {
            resultEl.textContent = 'Error: ' + error.message;
        }
    }
</script>
@endsection
