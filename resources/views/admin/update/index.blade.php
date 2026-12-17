@extends('layouts.app')
@section('title', 'Update SPPD')
@section('header_title', 'Update Pembaruan E-SPT & SPPD')
@section('content')
<div class="space-y-8">
    {{-- Row 1: GitHub Token & Update Button --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- GitHub Token Section --}}
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center gap-4 mb-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Token GitHub</h3>
                    <p class="text-sm text-gray-500">Simpan token untuk akses repository</p>
                </div>
            </div>

            <form action="{{ route('app.update.saveToken') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">GitHub Personal Access Token</label>
                    <input type="text" name="github_token" 
                        value="{{ $githubToken }}"
                        placeholder="github_pat_xxxxxxxxxxxxxxxxxx"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-mono text-sm">
                    @error('github_token')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Format: github_pat_xxxxxxxxxxxxxxxxxxxxx</p>
                </div>
                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 rounded-lg shadow-sm transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    Simpan Token
                </button>
            </form>
        </div>

        {{-- Update Application Section --}}
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center gap-4 mb-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Cek Pembaruan Aplikasi</h3>
                    <p class="text-sm text-gray-500">Pastikan server terhubung ke internet dan GitHub.</p>
                </div>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <p class="text-xs text-yellow-700">
                    <strong>Peringatan:</strong> Aplikasi akan masuk mode maintenance (offline) selama beberapa detik saat proses update berlangsung.
                </p>
            </div>

            <form action="{{ route('app.update.process') }}" method="POST" id="updateForm">
                @csrf
                <button type="button" onclick="confirmUpdate()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg shadow-lg transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    Update Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Row 2: Maintenance Tools --}}
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="flex items-center gap-4 mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-orange-100 text-orange-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold">Tools Maintenance</h3>
                <p class="text-sm text-gray-500">Kelola cache dan konfigurasi aplikasi</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Clear Config --}}
            <form action="{{ route('app.update.clearConfig') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus config cache?');">
                @csrf
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg shadow-sm transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Config
                </button>
            </form>

            {{-- Clear Cache --}}
            <form action="{{ route('app.update.clearCache') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus cache aplikasi?');">
                @csrf
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg shadow-sm transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Hapus Cache
                </button>
            </form>
            
            {{-- Run Migration --}}
            <form action="{{ route('app.update.runMigration') }}" method="POST" onsubmit="return confirm('Yakin ingin menjalankan migrasi database?');">
                @csrf
                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-lg shadow-sm transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                    </svg>
                    Run Migration
                </button>
            </form>

            {{-- Symlink Storage --}}
            <form action="{{ route('app.update.symlinkStorage') }}" method="POST" onsubmit="return confirm('Yakin ingin membuat symlink storage?');">
                @csrf
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-lg shadow-sm transition flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                    Symlink Storage
                </button>
            </form>
        </div>
    </div>

    {{-- Row 3: Terminal Output --}}
    <div class="bg-slate-900 rounded-xl shadow-lg p-6 text-slate-300 font-mono text-sm overflow-hidden flex flex-col min-h-[300px]">
        <div class="border-b border-slate-700 pb-2 mb-4 flex justify-between">
            <span>Terminal Log Output</span>
            <span class="flex gap-1">
                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                <span class="w-3 h-3 rounded-full bg-green-500"></span>
            </span>
        </div>

        <div class="flex-1 overflow-y-auto space-y-2">
            @if(session('logs'))
            @foreach(session('logs') as $log)
            <div class="border-b border-slate-800 pb-1 mb-1">
                <span class="text-green-400">$ system ></span>
                <span class="whitespace-pre-wrap">{{ $log }}</span>
            </div>
            @endforeach

            @if(session('update_status') == 'success')
            <div class="text-green-400 font-bold mt-4">>> OPERATION COMPLETED SUCCESSFULLY.</div>
            @else
            <div class="text-red-400 font-bold mt-4">>> OPERATION FAILED / ERROR ENCOUNTERED.</div>
            @endif
            @else
            <p class="opacity-50 italic">Menunggu perintah...</p>
            <p class="opacity-50">server@sppd:~$ _</p>
            @endif
        </div>
    </div>
</div>

<script>
    function confirmUpdate() {
        Swal.fire({
            title: 'Konfirmasi Update',
            text: 'Aplikasi akan masuk mode maintenance. Yakin ingin melakukan update sekarang?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Update Sekarang',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('updateForm').submit();
            }
        });
    }
</script>
@endsection
