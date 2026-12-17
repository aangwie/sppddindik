@extends('layouts.app')

@section('title', 'Dashboard - SPPD')
@section('header_title', 'Dashboard')

@section('content')

    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl mb-8 relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-1/2 bg-white opacity-5 transform skew-x-12 translate-x-10 pointer-events-none transition group-hover:translate-x-5"></div>
        <div class="absolute -bottom-10 right-10 opacity-10 pointer-events-none">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        </div>

        <div class="relative z-10">
            <h3 class="text-3xl font-extrabold mb-2 tracking-tight">
                Halo, {{ Str::before(Auth::user()->name, ' ') }}! 👋
            </h3>
            
            @if(Auth::user()->role == 'admin_lembaga' && Auth::user()->lembaga)
                <div class="max-w-2xl mt-3">
                    <p class="text-blue-100 text-lg leading-relaxed">
                        Selamat datang di Panel Administrasi SPPD. Anda sedang mengelola data untuk instansi:
                    </p>
                    <div class="mt-2 inline-block bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg px-4 py-2">
                        <p class="font-bold text-white text-lg">{{ Auth::user()->lembaga->nama_lembaga }}</p>
                        <p class="text-xs text-blue-200 mt-1 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ Str::limit(Auth::user()->lembaga->alamat_lembaga, 80) }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-blue-100 max-w-xl text-lg mt-2">
                    Selamat datang di Panel Superadmin. Anda memiliki kontrol penuh atas Master Data, Data Lembaga, dan Pengguna Sistem.
                </p>
            @endif

            <div class="mt-8 flex gap-3">
                @if(Auth::user()->role == 'admin_lembaga')
                    <a href="{{ route('sppd.create') }}" class="px-5 py-2.5 bg-white text-blue-700 font-bold rounded-lg shadow-lg hover:bg-gray-50 hover:scale-105 transition transform text-sm flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Buat Surat Baru
                    </a>
                @else
                    <a href="{{ route('lembaga.index') }}" class="px-5 py-2.5 bg-white text-blue-700 font-bold rounded-lg shadow-lg hover:bg-gray-50 transition text-sm">
                        Kelola Lembaga
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-gradient-to-br from-blue-600 to-cyan-500 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h4 class="text-blue-100 text-xs font-bold uppercase tracking-wider">
                        {{ Auth::user()->role == 'superadmin' ? 'Total Lembaga' : 'Total Surat' }}
                    </h4>
                    <span class="text-3xl font-extrabold mt-2 block">{{ $jumlah_surat }}</span>
                </div>
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-600 to-pink-500 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h4 class="text-purple-100 text-xs font-bold uppercase tracking-wider">
                        {{ Auth::user()->role == 'superadmin' ? 'Total Pegawai' : 'Pegawai Terdaftar' }}
                    </h4>
                    <span class="text-3xl font-extrabold mt-2 block">{{ $jumlah_pegawai }}</span>
                </div>
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-yellow-400 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
             <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h4 class="text-orange-100 text-xs font-bold uppercase tracking-wider">
                        {{ Auth::user()->role == 'superadmin' ? 'Master Jabatan' : 'Jabatan Terisi' }}
                    </h4>
                    <span class="text-3xl font-extrabold mt-2 block"> {{ $jumlah_jabatan }} </span>
                </div>
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>
    </div>
@endsection