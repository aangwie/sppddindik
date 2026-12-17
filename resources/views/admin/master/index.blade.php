@extends('layouts.app')
@section('title', 'Pengaturan Pangkat & Golongan')
@section('header_title', 'Pengaturan Master Referensi')
@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-sm shadow-sm">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        {{-- Master Jabatan --}}
        <div class="bg-white rounded-xl shadow-lg border border-blue-100 overflow-hidden">
            <div class="bg-blue-600 px-5 py-4 flex justify-between items-center gap-2">
                <h2 class="text-white font-bold text-lg flex items-center min-w-0">
                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="truncate">Master Jabatan</span>
                </h2>
                <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-sm shrink-0">{{ count($jabatans) }} Data</span>
            </div>

            <div class="p-5">
                <form action="{{ route('master.jabatan.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2 mb-5">
                    @csrf
                    <input type="text" name="nama_jabatan" required placeholder="Contoh: guru kelas"
                        class="flex-1 min-w-0 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition text-sm shrink-0">
                        + Simpan
                    </button>
                </form>

                <div class="overflow-y-auto max-h-[400px] pr-2">
                    <ul class="space-y-2">
                        @forelse($jabatans as $jabatan)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 group hover:bg-blue-50 transition gap-2">
                                <span class="font-medium text-gray-700 break-words min-w-0">{{ $jabatan->nama_jabatan }}</span>
                                <div class="flex items-center gap-1 opacity-60 group-hover:opacity-100 transition shrink-0">
                                    <a href="{{ route('master.jabatan.edit', $jabatan->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('master.jabatan.destroy', $jabatan->id) }}" method="POST" onsubmit="return confirm('Hapus jabatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-1" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-gray-400 py-4">Belum ada data jabatan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Master Pangkat --}}
        <div class="bg-white rounded-xl shadow-lg border border-purple-100 overflow-hidden">
            <div class="bg-purple-600 px-5 py-4 flex justify-between items-center gap-2">
                <h2 class="text-white font-bold text-lg flex items-center min-w-0">
                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span class="truncate">Master Pangkat</span>
                </h2>
                <span class="bg-purple-500 text-white text-xs px-2 py-1 rounded-sm shrink-0">{{ count($pangkats) }} Data</span>
            </div>

            <div class="p-5">
                <form action="{{ route('master.pangkat.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2 mb-5">
                    @csrf
                    <input type="text" name="nama_pangkat" required placeholder="Contoh: Pembina"
                        class="flex-1 min-w-0 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:outline-none text-sm">
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition text-sm shrink-0">
                        + Simpan
                    </button>
                </form>

                <div class="overflow-y-auto max-h-[400px] pr-2">
                    <ul class="space-y-2">
                        @forelse($pangkats as $pangkat)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 group hover:bg-purple-50 transition gap-2">
                                <span class="font-medium text-gray-700 break-words min-w-0">{{ $pangkat->nama_pangkat }}</span>
                                <div class="flex items-center gap-1 opacity-60 group-hover:opacity-100 transition shrink-0">
                                    <a href="{{ route('master.pangkat.edit', $pangkat->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('master.pangkat.destroy', $pangkat->id) }}" method="POST" onsubmit="return confirm('Hapus pangkat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-1" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-gray-400 py-4">Belum ada data pangkat.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Master Golongan --}}
        <div class="bg-white rounded-xl shadow-lg border border-teal-100 overflow-hidden">
            <div class="bg-teal-600 px-5 py-4 flex justify-between items-center gap-2">
                <h2 class="text-white font-bold text-lg flex items-center min-w-0">
                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                    <span class="truncate">Master Golongan</span>
                </h2>
                <span class="bg-teal-500 text-white text-xs px-2 py-1 rounded-sm shrink-0">{{ count($golongans) }} Data</span>
            </div>

            <div class="p-5">
                <form action="{{ route('master.golongan.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2 mb-5">
                    @csrf
                    <input type="text" name="nama_golongan" required placeholder="Contoh: IV/a"
                        class="flex-1 min-w-0 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none text-sm">
                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium transition text-sm shrink-0">
                        + Simpan
                    </button>
                </form>

                <div class="overflow-y-auto max-h-[400px] pr-2">
                    <ul class="space-y-2">
                        @forelse($golongans as $golongan)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 group hover:bg-teal-50 transition gap-2">
                                <span class="font-medium text-gray-700 break-words min-w-0">{{ $golongan->nama_golongan }}</span>
                                <div class="flex items-center gap-1 opacity-60 group-hover:opacity-100 transition shrink-0">
                                    <a href="{{ route('master.golongan.edit', $golongan->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('master.golongan.destroy', $golongan->id) }}" method="POST" onsubmit="return confirm('Hapus golongan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-1" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-gray-400 py-4">Belum ada data golongan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
