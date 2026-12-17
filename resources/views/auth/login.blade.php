@extends('layouts.auth')

@section('title', 'Login - Aplikasi SPPD')

@section('content')
    <div class="bg-white dark:bg-slate-900 w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row border border-gray-100 dark:border-slate-800 transition-colors duration-300">

        <div class="hidden md:flex md:w-1/2 bg-linear-to-br from-[#4d47e5] to-[#2861eb] dark:from-slate-900 dark:to-indigo-950 p-10 flex-col justify-between text-white relative overflow-hidden">

            <div class="absolute inset-0 opacity-20">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
                    <circle cx="90" cy="10" r="40" fill="white" fill-opacity="0.1" />
                </svg>
            </div>

            <div class="relative z-10 flex items-center gap-4">
                @if(isset($pemda) && $pemda->logo)
                <div class="bg-white/20 backdrop-blur-sm p-3 rounded-xl border border-white/30 shadow-lg">
                    <img src="{{ asset('storage/' . $pemda->logo) }}" alt="Logo Pemda" class="w-16 h-16 object-contain drop-shadow-md">
                </div>
                @else
                <div class="bg-white/20 backdrop-blur-sm p-3 rounded-xl border border-white/30 shadow-lg">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                @endif
                <div>
                    <h1 class="font-bold text-lg leading-tight tracking-wide">E-SPT & SPPD DIKDAS</h1>
                    <p class="text-xs text-indigo-100 uppercase tracking-widest">
                        {{ $pemda->nama_pemda ?? 'Sistem Informasi' }}
                    </p>
                </div>
            </div>

            <div class="relative z-10 mt-10">
                <h2 class="text-3xl font-bold mb-2 tracking-tight">Selamat Datang</h2>
                <p class="text-indigo-100 text-sm opacity-90 leading-relaxed">
                    Silakan masuk untuk mengelola Surat Perintah Perjalanan Dinas (SPPD) Lembaga Anda dengan mudah, cepat, dan terintegrasi.
                </p>
            </div>

            <div class="relative z-10 text-[10px] text-indigo-200 mt-6">
                &copy; {{ date('Y') }} Aplikasi SPPD Lembaga. Developed By Aang Wirawan.
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white dark:bg-slate-900 relative transition-colors duration-300">

            <div class="text-center md:text-left mb-8">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Masuk Akun</h3>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Masukkan email atau kode lembaga dan password untuk melanjutkan.</p>
            </div>

            @if (session('success'))
            <div class="mb-6 bg-green-50 dark:bg-green-500/10 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 rounded-r shadow-sm text-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
            @endif

            @error('login')
            <div class="mb-6 bg-red-50 dark:bg-red-500/10 border-l-4 border-red-500 text-red-700 dark:text-red-300 p-4 rounded-r shadow-sm flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm">{{ $message }}</span>
            </div>
            @enderror

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="login" class="block text-sm font-bold text-gray-700 dark:text-slate-200 mb-1 ml-1">Email atau Kode Lembaga</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-slate-500 group-focus-within:text-[#4d47e5] dark:group-focus-within:text-indigo-400 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>

                        <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus
                            class="pl-10 w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4d47e5]/20 focus:border-[#4d47e5] dark:focus:border-indigo-400 focus:bg-white dark:focus:bg-slate-800 transition-all placeholder:text-gray-400 dark:placeholder:text-slate-500 shadow-sm"
                            placeholder="Email atau Kode Lembaga">
                    </div>
                </div>

                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-bold text-gray-700 dark:text-slate-200">Kata Sandi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-slate-500 group-focus-within:text-[#4d47e5] dark:group-focus-within:text-indigo-400 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required
                            class="pl-10 pr-12 w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4d47e5]/20 focus:border-[#4d47e5] dark:focus:border-indigo-400 focus:bg-white dark:focus:bg-slate-800 transition-all placeholder:text-gray-400 dark:placeholder:text-slate-500 shadow-sm"
                            placeholder="••••••••">

                        <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 dark:text-slate-500 hover:text-[#4d47e5] dark:hover:text-indigo-400 focus:outline-none cursor-pointer transition-colors">
                            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 accent-[#4d47e5] border-gray-300 dark:border-slate-600 rounded-sm cursor-pointer">
                    <label for="remember" class="ml-2 block text-sm text-gray-600 dark:text-slate-300 cursor-pointer select-none">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-[#4d47e5]/30 text-sm font-bold text-white bg-linear-to-r from-[#4d47e5] to-[#2861eb] hover:from-[#3b36b8] hover:to-[#1e4bbf] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#4d47e5] dark:focus:ring-offset-slate-900 transition-all hover:-translate-y-0.5 cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center pt-6 border-t border-gray-100 dark:border-slate-800">
                <p class="text-sm text-gray-500 dark:text-slate-400">
                    Tidak Ingat Kata Sandi?
                    <a href="{{ route('password.request') }}" class="font-bold text-[#4d47e5] dark:text-indigo-400 hover:text-[#2861eb] dark:hover:text-indigo-300 transition-colors">Lupa Password</a>
                </p>
                <p class="text-sm text-gray-500 dark:text-slate-400">
                    Belum mendaftarkan lembaga?
                    <a href="{{ route('register') }}" class="font-bold text-[#4d47e5] dark:text-indigo-400 hover:text-[#2861eb] dark:hover:text-indigo-300 transition-colors">Daftar disini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
