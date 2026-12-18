@extends('layouts.app')

@section('title', 'Edit Kop Khusus')
@section('header_title', 'Edit Kop Khusus')

@section('content')
    <div class="max-w-4xl mx-auto bg-white dark:bg-slate-900 rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="bg-linear-to-r from-orange-500 to-orange-600 px-6 py-4">
            <h2 class="text-white font-bold text-lg">Edit Kop Khusus</h2>
            <p class="text-orange-100 text-xs mt-1">Perbarui logo, nama lembaga, atau alamat lembaga.</p>
        </div>

        @include('kop_khusus._form', [
            'action' => route('kop_khusus.update', $kopKhusus->id),
            'method' => 'PUT',
            'kopKhusus' => $kopKhusus,
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
