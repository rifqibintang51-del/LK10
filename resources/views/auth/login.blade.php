@extends('layouts.app')

@section('title', 'Login - LK10')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-right-to-bracket text-indigo-600 text-xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Login</h2>
            <p class="text-sm text-slate-500 mt-1">Masuk ke akun Anda</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-700 px-4 py-3 rounded-md mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-slate-300 rounded-md pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="nama@email.com"
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-key text-sm"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full border border-slate-300 rounded-md pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Masukkan password"
                    >
                </div>
            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" id="remember" name="remember" class="mr-2 rounded border-slate-300 text-indigo-600">
                <label for="remember" class="text-sm text-slate-600">Ingat saya</label>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-md hover:bg-indigo-700 transition font-medium text-sm">
                <i class="fa-solid fa-arrow-right-to-bracket mr-1"></i> Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-600 hover:underline font-medium">Register di sini</a>
        </p>
    </div>
</div>
@endsection
