@extends('layouts.app')
@section('title', 'Pengaturan Password Admin')
@section('header_title', 'Update Pasword SuperAdmin')
@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-sm shadow-sm">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="bg-linear-to-r from-gray-800 to-gray-900 px-6 py-4 border-b border-gray-600">
        <h2 class="text-white font-bold text-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            Form Ganti Password
        </h2>
    </div>

    <form action="{{ route('superadmin.profile.update') }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Password Saat Ini</label>
            <input type="password" name="current_password" required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-gray-500 outline-none transition"
                placeholder="Masukkan password lama Anda">
            @error('current_password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <hr class="border-gray-100">

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
            <input type="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition"
                placeholder="Minimal 6 karakter">
            @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Ulangi Password Baru</label>
            <input type="password" name="password_confirmation" required
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition"
                placeholder="Ketik ulang password baru">
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="bg-gray-800 hover:bg-black text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition  hover:-translate-y-1">
                Simpan Password Baru
            </button>
        </div>
    </form>
</div>
@endsection