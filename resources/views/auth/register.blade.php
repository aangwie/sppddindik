<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Lembaga - Aplikasi SPPD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F3F4F6] min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="bg-white w-full max-w-6xl rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <div class="hidden md:flex md:w-2/5 bg-gradient-to-br from-blue-600 to-indigo-800 p-12 text-white flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-full w-full"><path d="M0,0 L100,0 L100,100 L0,100 Z" fill="url(#grid-pattern)"/></svg>
                <defs>
                    <pattern id="grid-pattern" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5"/></pattern>
                </defs>
            </div>

            <div class="relative z-10">
                <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight mb-4">Aplikasi SPPD Lembaga</h1>
                <p class="text-blue-100 text-lg leading-relaxed">
                    Kelola administrasi surat perjalanan dinas dengan mudah, cepat, dan terintegrasi.
                </p>
            </div>
            <div class="relative z-10">
                <p class="text-sm text-blue-200 uppercase tracking-wider font-semibold">Langkah Awal Digitalisasi Lembaga</p>
            </div>
        </div>

        <div class="w-full md:w-3/5 p-6 sm:p-8 md:p-12 lg:p-16 bg-white relative">
            <div class="absolute top-6 right-6 md:hidden">
                <a href="{{ route('login') }}" class="text-sm text-blue-600 font-semibold hover:underline">Sudah punya akun?</a>
            </div>

            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">Registrasi Lembaga</h2>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700 font-bold">Gagal Mendaftar:</p>
                            <ul class="list-disc ml-4 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-8">
                @csrf

                <div>
                    <h3 class="text-lg font-semibold text-gray-700 pb-2 border-b border-gray-200 mb-6 flex items-center">
                        <span class="bg-blue-100 text-blue-800 h-6 w-6 flex items-center justify-center rounded-full text-xs mr-2 shrink-0">1</span>
                        Data Entitas Lembaga
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="col-span-1">
                            <label for="kode_lembaga" class="block text-sm font-medium text-gray-700 mb-1">Kode Lembaga <span class="text-red-500">*</span></label>
                            <input type="text" name="kode_lembaga" id="kode_lembaga" value="{{ old('kode_lembaga') }}" required maxlength="50"
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('kode_lembaga') border-red-500 ring-red-200 @enderror" placeholder="Contoh: LMB-001">
                            @error('kode_lembaga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            <p class="text-xs text-gray-400 mt-1">Digunakan sebagai kode unik dan dapat dipakai untuk login.</p>
                        </div>

                        <div class="col-span-1">
                            <label for="nama_lembaga" class="block text-sm font-medium text-gray-700 mb-1">Nama Lembaga <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lembaga" id="nama_lembaga" value="{{ old('nama_lembaga') }}" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('nama_lembaga') border-red-500 ring-red-200 @enderror" placeholder="Contoh: Dinas Pendidikan Kabupaten Pacitan">
                            @error('nama_lembaga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="alamat_lembaga" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat_lembaga" id="alamat_lembaga" rows="2" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('alamat_lembaga') border-red-500 ring-red-200 @enderror" placeholder="Jalan..."></textarea>
                            @error('alamat_lembaga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-700 pb-2 border-b border-gray-200 mb-6 flex items-center">
                        <span class="bg-indigo-100 text-indigo-800 h-6 w-6 flex items-center justify-center rounded-full text-xs mr-2 shrink-0">2</span>
                        Akun Administrator
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="col-span-1 md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap Admin <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') border-red-500 ring-red-200 @enderror" placeholder="Contoh: Budi Santoso, S.Pd">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email (Username Login) <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('email') border-red-500 ring-red-200 @enderror" placeholder="admin@lembaga.go.id">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('password') border-red-500 ring-red-200 @enderror" placeholder="Minimal 6 karakter">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-lg font-bold hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-4 focus:ring-blue-300 shadow-lg transform transition hover:-translate-y-0.5">
                        Daftarkan Lembaga Sekarang
                    </button>
                    <p class="text-center text-gray-500 mt-6">
                        Sudah terdaftar?
                        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
