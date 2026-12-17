@extends('layouts.app')
@section('title', 'Data Pegawai')
@section('header_title', 'Data Pegawai')
@section('content')

    <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-gray-800">Manajemen Pegawai</h2>
            <p class="text-xs text-gray-500">Kelola data guru dan staf tata usaha</p>
        </div>

        <a href="{{ route('pegawai.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-md flex items-center justify-center  hover:-translate-y-0.5">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pegawai
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-sm shadow-sm flex items-center">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-sm font-bold text-gray-700">Daftar Pegawai</h3>
            <div class="text-xs text-gray-500">
                Total: <strong>{{ $pegawais->count() }}</strong> Pegawai
            </div>
        </div>

        <div class="p-2 sm:p-4">
            <table class="datatable w-full text-left text-sm text-gray-600" data-no-sort="0,6">
                <thead class="bg-gray-50 text-xs uppercase font-bold text-gray-700">
                    <tr>
                        <th class="px-4 py-3 w-12 text-center">No</th>
                        <th class="px-4 py-3">Nama Pegawai</th>
                        <th class="px-4 py-3">NIP</th>
                        <th class="px-4 py-3">Jabatan</th>
                        <th class="px-4 py-3">Pangkat</th>
                        <th class="px-4 py-3">Golongan</th>
                        <th class="px-4 py-3 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pegawais as $index => $pegawai)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-4 text-center text-gray-400">{{ $index + 1 }}</td>

                            <td class="px-4 py-4">
                                <div class="font-bold text-gray-900">{{ $pegawai->nama_pegawai }}</div>
                            </td>

                            <td class="px-4 py-4 font-mono text-gray-500">{{ $pegawai->nip ?? '-' }}</td>

                            <td class="px-4 py-4">
                                @if($pegawai->jabatan)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $pegawai->jabatan->nama_jabatan }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">-</span>
                                @endif
                                @if($pegawai->jabatan_kepegawaian)
                                    <div class="text-xs text-gray-500 mt-1">{{ $pegawai->jabatan_kepegawaian }}</div>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if($pegawai->pangkat)
                                    <span class="text-xs font-semibold text-purple-700 bg-purple-100 px-2 py-1 rounded-sm">
                                        {{ $pegawai->pangkat->nama_pangkat }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if($pegawai->golongan)
                                    <span class="text-xs font-semibold text-teal-700 bg-teal-100 px-2 py-1 rounded-sm">
                                        {{ $pegawai->golongan->nama_golongan }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="p-2 text-yellow-600 hover:text-yellow-800 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('pegawai.destroy', $pegawai->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pegawai ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus">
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
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400 bg-gray-50">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="bg-gray-100 p-3 rounded-full mb-3">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">Belum ada data pegawai.</p>
                                    <p class="text-xs mt-1">Silakan tambah data pegawai baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
