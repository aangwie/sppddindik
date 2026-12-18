@extends('layouts.app')
@section('title', 'Pemeliharaan Aplikasi')
@section('header_title', 'Pemeliharaan Aplikasi')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="flex items-start gap-4">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 text-blue-600 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold">Pembaruan Aplikasi</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Fitur update otomatis melalui Git/shell dinonaktifkan demi keamanan. Lakukan pembaruan aplikasi
                    secara manual melalui SSH/terminal server atau pipeline deployment yang terkontrol.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="flex items-center gap-4 mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-orange-100 text-orange-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold">Tools Pemeliharaan</h3>
                <p class="text-sm text-gray-500">Semua aksi memerlukan konfirmasi password superadmin.</p>
            </div>
        </div>

        <form action="{{ route('app.update.maintenance') }}" method="POST" class="space-y-5" data-confirm="Jalankan aksi pemeliharaan yang dipilih?">
            @csrf
            <div>
                <label for="current_password" class="block text-sm font-bold text-gray-700 mb-2">Password Superadmin Saat Ini</label>
                <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 focus:outline-none transition @error('current_password') border-red-500 @enderror">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <button type="submit" name="action" value="clear-config" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg shadow-sm transition">
                    Hapus Config Cache
                </button>
                <button type="submit" name="action" value="clear-cache" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg shadow-sm transition">
                    Hapus Cache Aplikasi
                </button>
                <button type="submit" name="action" value="migrate" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-sm transition">
                    Jalankan Migrasi Database
                </button>
            </div>
        </form>
    </div>

    <div class="bg-slate-900 rounded-xl shadow-lg p-6 text-slate-300 font-mono text-sm overflow-hidden flex flex-col min-h-[240px]">
        <div class="border-b border-slate-700 pb-2 mb-4 flex justify-between">
            <span>Terminal Log Output</span>
            <span class="flex gap-1">
                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                <span class="w-3 h-3 rounded-full bg-green-500"></span>
            </span>
        </div>
        <div class="flex-1 overflow-y-auto space-y-2">
            @if(session('logs'))
                @foreach(session('logs') as $log)
                    <div class="border-b border-slate-800 pb-1 mb-1">
                        <span class="text-green-400">$ system &gt;</span>
                        <span class="whitespace-pre-wrap">{{ $log }}</span>
                    </div>
                @endforeach
                @if(session('update_status') == 'success')
                    <div class="text-green-400 font-bold mt-4">&gt;&gt; OPERATION COMPLETED SUCCESSFULLY.</div>
                @else
                    <div class="text-red-400 font-bold mt-4">&gt;&gt; OPERATION FAILED / ERROR ENCOUNTERED.</div>
                @endif
            @else
                <p class="opacity-50 italic">Menunggu perintah...</p>
                <p class="opacity-50">server@sppd:~$ _</p>
            @endif
        </div>
    </div>
</div>
@endsection
