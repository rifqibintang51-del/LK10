@extends('layouts.app')

@section('title', 'Home - LK10')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-14">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-slate-800 mb-3">Selamat Datang di LK10</h1>
        <p class="text-lg text-slate-500 mb-10">Aplikasi Web Sederhana dengan Autentikasi & Keamanan Dasar</p>

        <div class="grid md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4 mx-auto">
                    <i class="fa-solid fa-lock text-indigo-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-semibold text-slate-800 mb-2">Autentikasi Login</h2>
                <p class="text-slate-500 text-sm">Register, Login, dan Logout dengan proteksi password hashing (bcrypt).</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mb-4 mx-auto">
                    <i class="fa-solid fa-shield-halved text-emerald-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-semibold text-slate-800 mb-2">Route Protection</h2>
                <p class="text-slate-500 text-sm">Halaman Dashboard hanya bisa diakses oleh user yang sudah login (middleware auth).</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-4 mx-auto">
                    <i class="fa-solid fa-plug text-amber-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-semibold text-slate-800 mb-2">API Endpoint</h2>
                <p class="text-slate-500 text-sm">
                    Endpoint JSON tersedia di
                    <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs font-mono">/api/users</code>
                </p>
            </div>
        </div>

        <div class="mt-10">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                    Ke Dashboard <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium mr-2">
                    <i class="fa-solid fa-right-to-bracket text-xs"></i> Login
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-2.5 rounded-lg hover:bg-emerald-700 transition text-sm font-medium">
                    <i class="fa-solid fa-user-plus text-xs"></i> Register
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
