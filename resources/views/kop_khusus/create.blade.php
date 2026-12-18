@extends('layouts.app')

@section('title', 'Tambah Kop Khusus')
@section('header_title', 'Tambah Kop Khusus')

@section('content')
    <div class="max-w-4xl mx-auto bg-white dark:bg-slate-900 rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="bg-linear-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-white font-bold text-lg">Tambah Kop Khusus Baru</h2>
            <p class="text-blue-100 text-xs mt-1">Isi logo, nama lembaga, dan alamat lembaga untuk kop surat.</p>
        </div>

        @include('kop_khusus._form', [
            'action' => route('kop_khusus.store'),
            'method' => 'POST',
            'kopKhusus' => null,
            'submitLabel' => 'Simpan Kop Khusus',
        ])
    </div>
@endsection
