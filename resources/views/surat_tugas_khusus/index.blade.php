@extends('layouts.app')

@section('title', 'Surat Tugas Khusus')
@section('header_title', 'Surat Tugas Khusus')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-5 sm:px-8 py-6 text-white">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white/15 rounded-xl shrink-0">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Surat Tugas Khusus</h1>
                        <p class="text-blue-100 text-sm mt-1">Menu khusus untuk admin lembaga.</p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-10 text-center">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-gray-800">Halaman Masih Kosong</h2>
                <p class="text-sm text-gray-500 max-w-md mx-auto mt-2">
                    Menu Surat Tugas Khusus sudah siap digunakan. Konten dan fitur pada halaman ini akan ditambahkan kemudian.
                </p>
            </div>
        </div>
    </div>
@endsection
