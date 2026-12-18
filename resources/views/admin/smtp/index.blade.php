@extends('layouts.app')
@section('title', 'Edit SMTP')
@section('header_title', 'Pengaturan Email Server Admin')
@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-sm shadow-sm">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="bg-linear-to-r from-slate-800 to-slate-900 px-6 py-4 border-b border-slate-600">
        <h2 class="text-white font-bold text-lg flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            Pengaturan Kredensial SMTP
        </h2>
    </div>

    <form action="{{ route('smtp.update') }}" method="POST" class="p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Mail Host</label>
                <input type="text" name="mail_host" value="{{ $smtp->mail_host }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500" placeholder="smtp.domainanda.com">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Mail Port</label>
                <input type="text" name="mail_port" value="{{ $smtp->mail_port }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500" placeholder="465 atau 587">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">SMTP Username / Email</label>
                <input type="text" name="mail_username" value="{{ $smtp->mail_username }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500" placeholder="admin@lembaga.com">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">SMTP Password</label>
                <input type="password" name="mail_password" value="" autocomplete="new-password"
                    placeholder="Kosongkan jika tidak ingin mengubah password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500">
                <p class="text-xs text-gray-500 mt-1">Password lama tidak ditampilkan. Isi hanya jika ingin mengganti.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Encryption</label>
                <select name="mail_encryption" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 bg-white">
                    <option value="tls" {{ $smtp->mail_encryption == 'tls' ? 'selected' : '' }}>TLS (Port 587)</option>
                    <option value="ssl" {{ $smtp->mail_encryption == 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                    <option value="" {{ $smtp->mail_encryption == '' ? 'selected' : '' }}>None</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pengirim</label>
                <input type="text" name="mail_from_name" value="{{ $smtp->mail_from_name }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500" placeholder="Admin SPPD Pusat">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email Pengirim</label>
                <input type="email" name="mail_from_address" value="{{ $smtp->mail_from_address }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500" placeholder="noreply@domain.com">
                <p class="text-xs text-gray-500 mt-1">Biasanya sama dengan SMTP Username.</p>
            </div>

        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition  hover:-translate-y-1">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>
@endsection