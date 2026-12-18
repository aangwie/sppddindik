@extends('layouts.app')

@section('title', 'Kop Khusus')
@section('header_title', 'Kop Khusus')

@section('content')
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Manajemen Kop Khusus</h2>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Kelola logo, nama lembaga, dan alamat untuk kop surat khusus.</p>
        </div>

        <a href="{{ route('kop_khusus.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-md flex items-center justify-center hover:-translate-y-0.5">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Kop Khusus
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-sm shadow-sm flex items-center dark:bg-green-900/20 dark:text-green-300">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-gray-100 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-sm font-bold text-gray-700 dark:text-slate-200">Daftar Kop Khusus</h3>
            <div class="text-xs text-gray-500 dark:text-slate-400">
                Total: <strong>{{ $kopKhususes->count() }}</strong> Kop
            </div>
        </div>

        <div class="p-2 sm:p-4">
            <table class="datatable w-full text-left text-sm text-gray-600 dark:text-slate-300" data-no-sort="0,4" data-order-col="2" data-order-dir="asc">
                <thead class="bg-gray-50 dark:bg-slate-800 text-xs uppercase font-bold text-gray-700 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">No</th>
                        <th class="px-4 py-3 w-28">Logo</th>
                        <th class="px-4 py-3">Nama Lembaga</th>
                        <th class="px-4 py-3">Alamat Lembaga</th>
                        <th class="px-4 py-3 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @forelse($kopKhususes as $index => $kopKhusus)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition duration-150">
                            <td class="px-4 py-4 text-center text-gray-400">{{ $index + 1 }}</td>
                            <td class="px-4 py-4">
                                @if($kopKhusus->logo)
                                    <img src="{{ asset('storage/' . $kopKhusus->logo) }}" alt="Logo {{ $kopKhusus->nama_lembaga }}"
                                        class="h-14 w-20 object-contain rounded-lg border border-gray-200 dark:border-slate-600 bg-white p-1">
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500 dark:bg-slate-800 dark:text-slate-400">Tanpa Logo</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-gray-900 dark:text-white">{{ $kopKhusus->nama_lembaga }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm text-gray-600 dark:text-slate-300 max-w-xl whitespace-pre-line">{{ $kopKhusus->alamat_lembaga }}</div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('kop_khusus.edit', $kopKhusus->id) }}"
                                        class="p-2 text-yellow-600 hover:text-yellow-800 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('kop_khusus.destroy', $kopKhusus->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kop khusus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 bg-gray-50 dark:bg-slate-900">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="bg-gray-100 dark:bg-slate-800 p-3 rounded-full mb-3">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">Belum ada data kop khusus.</p>
                                    <p class="text-xs mt-1">Silakan tambah kop khusus baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
