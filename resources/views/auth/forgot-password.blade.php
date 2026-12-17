@extends('layouts.auth')

@section('title', 'Lupa Password - SPPD')
@section('body_class', 'bg-gray-100 dark:bg-slate-950 min-h-screen flex items-center justify-center p-4 pt-16')

@section('content')
    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-lg w-full max-w-md border border-transparent dark:border-slate-800 transition-colors duration-300">
        <div class="text-center mb-6">
            <div class="mx-auto mb-4 w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Reset Password</h2>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-2">Masukkan email yang terdaftar. Kami akan mengirimkan link untuk mengatur ulang kata sandi Anda.</p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 dark:bg-green-500/10 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 mb-4 text-sm rounded-r">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder:text-gray-400 dark:placeholder:text-slate-500 transition"
                    placeholder="admin@lembaga.go.id">
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition shadow-sm cursor-pointer">
                Kirim Link Reset
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">&larr; Kembali ke Login</a>
        </div>
    </div>
@endsection
