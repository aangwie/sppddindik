@extends('layouts.app')
@section('title', 'Pengaturan Lembaga')
@section('header_title', 'Update Data Identitas & Kredensial Lembaga')
@section('content')

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex items-start">
            <svg class="h-5 w-5 text-green-500 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
            <div class="flex items-center mb-2">
                <svg class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-sm font-bold text-red-800">Terdapat Kesalahan Input</h3>
            </div>
            <ul class="list-disc pl-9 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lembaga.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-linear-to-r from-blue-600 to-indigo-600 px-5 sm:px-6 py-4 border-b border-blue-700">
                        <h3 class="text-white font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2 opacity-80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Data Identitas Lembaga
                        </h3>
                    </div>
                    <div class="p-5 sm:p-6 md:p-8 space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Lembaga (Kode Unik)</label>
                            <div class="relative">
                                <input type="text" value="{{ $lembaga->kode_lembaga }}" disabled
                                    class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-3 text-gray-500 font-mono cursor-not-allowed focus:outline-none">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1 ml-1">Kode Lembaga tidak dapat diubah secara mandiri.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lembaga</label>
                            <input type="text" name="nama_lembaga" value="{{ old('nama_lembaga', $lembaga->nama_lembaga) }}" required
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent px-4 py-3 border transition text-gray-800 placeholder:text-gray-400" placeholder="Contoh: Dinas Pendidikan Kabupaten Pacitan">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi Lembaga</label>
                            <input type="text" name="lokasi_lembaga" value="{{ old('lokasi_lembaga', $lembaga->lokasi_lembaga) }}"
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent px-4 py-3 border transition text-gray-800 placeholder:text-gray-400" placeholder="Kabupaten Pacitan">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat_lembaga" rows="4" required
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent px-4 py-3 border transition text-gray-800 placeholder:text-gray-400">{{ old('alamat_lembaga', $lembaga->alamat_lembaga) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden lg:sticky lg:top-6">
                    <div class="bg-linear-to-r from-purple-600 to-pink-600 px-5 sm:px-6 py-4 border-b border-purple-700">
                        <h3 class="text-white font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2 opacity-80 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            Akses & Keamanan
                        </h3>
                    </div>
                    <div class="p-5 sm:p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Email Login</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="pl-10 w-full border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 px-4 py-2 border text-sm">
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-2"></div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" autocomplete="current-password"
                                class="w-full border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 px-4 py-2 border text-sm @error('current_password') border-red-500 @enderror"
                                placeholder="Wajib jika mengubah email atau password">
                            @error('current_password') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Ganti Password</label>
                            <input type="password" name="password"
                                class="w-full border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 px-4 py-2 border text-sm mb-2" placeholder="Password Baru (Opsional, min. 10 karakter)" minlength="10" autocomplete="new-password">
                            <input type="password" name="password_confirmation"
                                class="w-full border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 px-4 py-2 border text-sm" placeholder="Ulangi Password Baru">
                            <p class="text-[10px] text-gray-400 mt-2">Biarkan kosong jika tidak ingin mengganti password.</p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full py-3 px-4 bg-linear-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:from-purple-700 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

@endsection
