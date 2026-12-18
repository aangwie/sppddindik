@extends('layouts.app')

@section('title', 'Surat Tugas Khusus')
@section('header_title', 'Daftar Surat Tugas Khusus')

@section('content')
    <div x-data="{ openYearModal: false }">

        <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-gray-800">Arsip Surat Tugas Khusus</h1>
                <p class="text-xs text-gray-500 mt-1">Kelola surat tugas khusus dengan KOP surat khusus yang dipilih.</p>
            </div>

            <button type="button" @click="openYearModal = true"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm flex items-center transition hover:-translate-y-0.5 text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Buat Surat Baru
            </button>
        </div>

        <!-- Modal Pilih Tahun Anggaran & KOP Khusus -->
        <div x-show="openYearModal"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">

            <div @click.away="openYearModal = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-gray-100">

                <div class="bg-linear-to-r from-blue-600 to-indigo-700 px-5 sm:px-6 py-5 text-white">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white/10 rounded-xl shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold">Pilih Tahun Anggaran & KOP</h3>
                                <p class="text-xs text-blue-100">Tentukan tahun anggaran dan KOP surat khusus</p>
                            </div>
                        </div>
                        <button type="button" @click="openYearModal = false" class="text-blue-200 hover:text-white transition shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <form action="{{ route('surat_tugas_khusus.create') }}" method="GET" class="p-5 sm:p-6">
                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Anggaran Surat</label>
                        <select name="tahun_anggaran" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 font-semibold text-gray-800 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                            @foreach($tahunList as $thn)
                                <option value="{{ $thn }}" {{ $thn == date('Y') ? 'selected' : '' }}>
                                    Tahun Anggaran {{ $thn }} {{ $thn == date('Y') ? '(Tahun Berjalan)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">KOP Surat Khusus</label>
                        @if($kopKhususes->isEmpty())
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-800">
                                <p class="font-semibold">Belum ada KOP khusus.</p>
                                <p class="mt-1">Silakan buat KOP khusus terlebih dahulu sebelum membuat surat tugas khusus.</p>
                                <a href="{{ route('kop_khusus.create') }}" class="inline-block mt-2 text-blue-600 hover:underline font-semibold">+ Tambah KOP Khusus</a>
                            </div>
                        @else
                            <select name="kop_khusus_id" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-gray-800 bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                                <option value="" disabled selected>-- Pilih KOP Surat --</option>
                                @foreach($kopKhususes as $kop)
                                    <option value="{{ $kop->id }}">
                                        {{ $kop->nama_lembaga }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                KOP yang dipilih akan digunakan pada bagian kop saat surat dicetak.
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="openYearModal = false"
                            class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 font-semibold text-sm transition">
                            Batal
                        </button>
                        <button type="submit" @if($kopKhususes->isEmpty()) disabled @endif
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-1.5">
                            <span>Lanjutkan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-sm shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-sm shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-700">Daftar Surat Tugas Khusus</h3>
            </div>
            <div class="p-2 sm:p-4">
                <table class="datatable w-full text-left text-sm text-gray-600" data-no-sort="4">
                    <thead class="bg-gray-100 text-xs uppercase font-bold text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Nomor Surat</th>
                            <th class="px-4 py-3">Pegawai Ditugaskan</th>
                            <th class="px-4 py-3">Tujuan</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-center w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($suratTugasKhususes as $surat)
                            <tr class="bg-white hover:bg-gray-50 transition">
                                <td class="px-4 py-4 font-bold text-gray-800 align-top">
                                    <div>{{ $surat->nomor_surat }}</div>
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-sm text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            TA {{ $surat->tahun_anggaran ?? \Carbon\Carbon::parse($surat->tanggal_surat)->year }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-sm text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                            {{ $surat->kopKhusus->nama_lembaga ?? 'KOP Khusus' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="flex flex-col gap-2">
                                        @forelse($surat->pegawais as $pgw)
                                            <div class="pb-1">
                                                <div class="text-gray-900 font-medium">{{ $pgw->nama_pegawai }}</div>
                                                <div class="text-xs text-gray-500">NIP: {{ $pgw->nip ?? '-' }}</div>
                                            </div>
                                        @empty
                                            <span class="text-red-400 italic text-xs">Data tidak ditemukan</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-top">
                                    <div class="text-gray-900 font-medium">{{ $surat->tempat_tujuan }}</div>
                                    <div class="text-xs text-gray-500 mt-1 max-w-xs">
                                        {{ Str::limit($surat->maksud_tujuan, 50) }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-blue-100">
                                        {{ \Carbon\Carbon::parse($surat->tanggal_berangkat)->format('d M') }} -
                                        {{ \Carbon\Carbon::parse($surat->tanggal_kembali)->format('d M Y') }}
                                    </span>
                                    <div class="text-[10px] text-gray-400 mt-1 text-center">
                                        {{ $surat->lama_hari }} Hari
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-center align-top">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">
                                        <a href="{{ route('surat_tugas_khusus.print', $surat->id) }}" target="_blank"
                                            class="bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 shadow-sm transition"
                                            title="Cetak PDF">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                            </svg>
                                        </a>

                                        <a href="{{ route('surat_tugas_khusus.edit', $surat->id) }}"
                                            class="bg-yellow-500 text-white p-2 rounded-lg hover:bg-yellow-600 shadow-sm transition"
                                            title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>

                                        <form action="{{ route('surat_tugas_khusus.destroy', $surat->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini? Data tidak bisa dikembalikan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-600 text-white p-2 rounded-lg hover:bg-red-700 shadow-sm transition"
                                                title="Hapus Permanen">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-sm font-medium">Belum ada surat tugas khusus.</p>
                                        <button type="button" @click="openYearModal = true"
                                            class="mt-2 text-blue-600 hover:underline text-xs">Buat surat pertama Anda</button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
