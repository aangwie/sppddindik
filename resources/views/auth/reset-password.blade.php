@extends('layouts.auth')

@section('title', 'Buat Password Baru')
@section('body_class', 'bg-gray-100 dark:bg-slate-950 min-h-screen flex items-center justify-center p-4 pt-16')

@section('content')
    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-lg w-full max-w-md border-t-4 border-purple-600 dark:border-purple-500 transition-colors duration-300">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Password Baru</h2>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if (session('error'))
            <div class="bg-red-50 dark:bg-red-500/10 border-l-4 border-red-500 text-red-700 dark:text-red-300 p-4 mb-4 text-sm rounded-r">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 dark:border-slate-700 rounded-lg px-4 py-2 bg-gray-50 dark:bg-slate-800 text-gray-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent placeholder:text-gray-400 dark:placeholder:text-slate-500 transition"
                    placeholder="Masukkan email Anda kembali">
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Password Baru</label>
                <input type="password" name="password" required minlength="10" autocomplete="new-password"
                    class="w-full border border-gray-300 dark:border-slate-700 rounded-lg px-4 py-2 bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent placeholder:text-gray-400 dark:placeholder:text-slate-500 transition">
                @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password"
                    class="w-full border border-gray-300 dark:border-slate-700 rounded-lg px-4 py-2 bg-white dark:bg-slate-800 text-gray-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent placeholder:text-gray-400 dark:placeholder:text-slate-500 transition">
            </div>

            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-lg transition shadow-sm cursor-pointer">
                Ubah Password
            </button>
        </form>
    </div>
@endsection
