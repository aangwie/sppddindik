<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi SPPD')</title>

    <script nonce="{{ $cspNonce ?? '' }}">
        // Terapkan tema sebelum halaman dirender untuk menghindari flash
        (function () {
            try {
                if (localStorage.getItem('theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5" integrity="sha384-7t++RelBZUKYuVklRj4VH35EUtPrDekGESbbngrE48HnxerJNvab7Fb1W+QhFvNa" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));
        @layer base {
            *, ::before, ::after { border-color: var(--color-gray-200); }
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.6/dist/cdn.min.js" integrity="sha384-xIMl+lkjsDN8G/RIDBscY4bn6EwDgUiYfxXAt02gtaARqjJCvekwd9j1fMnY6n5x" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.28" integrity="sha384-dBkkHCj71/ardnpAAutGl7bDkHoiAWtqr0+/eMoN90imydFo7Nb/eNmD/X6GvBzL" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.tailwindcss.css" integrity="sha384-MuwrONsO+KOL4o7d/k+Nr5XEL5QWIvCms0gVtuGT3FhJUyWyZX6j1fc8qZYIlMTy" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.dataTables.css" integrity="sha384-inDoREwjvy5La3vgUWcIczhlGcfXAt1V1DsIU/yHRTbfL3W/HfMnReyF4xwS7S+x" crossorigin="anonymous">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js" integrity="sha384-psSvVXCvq5rKxaGCE/6++WaL+UPL386fLbcVoODJQQOf/3XrJWK16KQTO/kkFXGm" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.tailwindcss.js" integrity="sha384-V6wr6XDa6aP8S0UYafArTii37evyZeiz+RsBoqfn2Ix1xZ5NGXsuZk3Tc4HBYZ4F" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js" integrity="sha384-zAVoatBLtEAzOhdX4Xkli8AOOsRiPj+iFEsCh/BBYnKNHJCM/G8PNGupst4xx3Ft" crossorigin="anonymous" nonce="{{ $cspNonce ?? '' }}"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        .dt-container { width: 100%; font-size: 0.875rem; }
        .dt-container .dt-layout-row { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: space-between; padding: 0.75rem; }
        .dt-container .dt-layout-row > * { min-width: 0; }
        .dt-container select,
        .dt-container input {
            background-color: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.5rem !important;
            padding: 0.4rem 0.65rem !important;
        }
        .dt-container select:focus,
        .dt-container input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 1px #3b82f6 !important;
            outline: none !important;
        }
        .dt-paging-button {
            background-color: #ffffff !important;
            color: #374151 !important;
            border-color: #d1d5db !important;
        }
        .dt-paging-button:hover:not(.current):not(.disabled):not([disabled]) { background-color: #f3f4f6 !important; }
        .dt-paging-button.current {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            border-color: #3b82f6 !important;
            z-index: 10 !important;
        }
        .dt-paging-button.disabled, .dt-paging-button[disabled] {
            background-color: #f9fafb !important;
            color: #9ca3af !important;
        }
        table.dataTable thead th,
        table.dataTable tbody td { color: inherit !important; }
        table.dataTable tbody tr > * {
            background-color: #ffffff !important;
            box-shadow: none !important;
        }
        table.dataTable tbody tr:hover > * { background-color: #f9fafb !important; }
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before {
            background-color: #3b82f6;
        }
        @media (max-width: 640px) {
            .dt-container .dt-layout-row { justify-content: flex-start; }
            .dt-container .dt-length,
            .dt-container .dt-search { width: 100%; }
            .dt-container .dt-search input { width: 100%; }
        }

        /* ===== Mode Gelap ===== */
        html.dark { color-scheme: dark; background-color: #020617; }

        .dark .bg-white { background-color: #1e293b !important; }
        .dark .bg-gray-50 { background-color: #0f172a !important; }
        .dark .bg-gray-100 { background-color: #334155 !important; }
        .dark .bg-gray-200 { background-color: #475569 !important; }

        .dark .text-gray-900,
        .dark .text-black { color: #f8fafc !important; }
        .dark .text-gray-800 { color: #f1f5f9 !important; }
        .dark .text-gray-700 { color: #e2e8f0 !important; }
        .dark .text-gray-600 { color: #cbd5e1 !important; }
        .dark .text-gray-500,
        .dark .text-gray-400 { color: #94a3b8 !important; }

        .dark .border-gray-100,
        .dark .border-gray-200 { border-color: #334155 !important; }
        .dark .border-gray-300 { border-color: #475569 !important; }
        .dark .border-white { border-color: #334155 !important; }
        .dark .divide-gray-100 > :not([hidden]) ~ :not([hidden]),
        .dark .divide-gray-200 > :not([hidden]) ~ :not([hidden]) { border-color: #334155 !important; }

        .dark .hover\:bg-gray-50:hover,
        .dark .hover\:bg-gray-100:hover { background-color: #334155 !important; }
        .dark .hover\:bg-gray-200:hover { background-color: #475569 !important; }
        .dark .hover\:text-gray-700:hover { color: #e2e8f0 !important; }

        .dark .bg-blue-50 { background-color: rgba(37, 99, 235, .15) !important; }
        .dark .bg-blue-100 { background-color: rgba(37, 99, 235, .25) !important; }
        .dark .bg-green-50 { background-color: rgba(22, 163, 74, .15) !important; }
        .dark .bg-green-100 { background-color: rgba(22, 163, 74, .25) !important; }
        .dark .bg-red-50 { background-color: rgba(220, 38, 38, .15) !important; }
        .dark .bg-red-100 { background-color: rgba(220, 38, 38, .25) !important; }
        .dark .bg-yellow-50 { background-color: rgba(202, 138, 4, .15) !important; }
        .dark .bg-orange-50 { background-color: rgba(234, 88, 12, .15) !important; }

        .dark .text-blue-600 { color: #60a5fa !important; }
        .dark .text-blue-700 { color: #93c5fd !important; }
        .dark .text-blue-800 { color: #bfdbfe !important; }
        .dark .border-blue-100,
        .dark .border-blue-200 { border-color: rgba(59, 130, 246, .4) !important; }

        .dark input::placeholder,
        .dark textarea::placeholder { color: #64748b !important; }

        .dark input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .dark select,
        .dark textarea {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }

        /* DataTables */
        .dark .dt-container select,
        .dark .dt-container input {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }
        .dark .dt-paging-button {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }
        .dark .dt-paging-button:hover:not(.current):not(.disabled):not([disabled]) { background-color: #334155 !important; }
        .dark .dt-paging-button.disabled,
        .dark .dt-paging-button[disabled] {
            background-color: #0f172a !important;
            color: #64748b !important;
        }
        .dark table.dataTable tbody tr > * { background-color: #1e293b !important; }
        .dark table.dataTable tbody tr:hover > * { background-color: #334155 !important; }

        /* Select2 */
        .dark .select2-container--default .select2-selection--multiple {
            background-color: #0f172a !important;
            border-color: #475569 !important;
        }
        .dark .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: rgba(37, 99, 235, .25) !important;
            border-color: #1d4ed8 !important;
            color: #bfdbfe !important;
        }
        .dark .select2-dropdown {
            background-color: #1e293b !important;
            border-color: #475569 !important;
            color: #e2e8f0 !important;
        }
        .dark .select2-search__field {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
        }

        /* Sidebar yang diciutkan (desktop) */
        @media (min-width: 1024px) {
            .sidebar-collapsed .sidebar-brand,
            .sidebar-collapsed .sidebar-section,
            .sidebar-collapsed .sidebar-label,
            .sidebar-collapsed .sidebar-logout-text { display: none !important; }
            .sidebar-collapsed .sidebar-link { justify-content: center; padding-left: .5rem; padding-right: .5rem; }
            .sidebar-collapsed .sidebar-icon { margin-right: 0 !important; }
            .sidebar-collapsed .sidebar-logout { justify-content: center; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased overflow-x-hidden dark:bg-slate-950 dark:text-slate-100"
      x-data="{
          sidebarOpen: false,
          sidebarCollapsed: (() => { try { return localStorage.getItem('sidebarCollapsed') === 'true'; } catch (e) { return false; } })(),
          darkMode: document.documentElement.classList.contains('dark'),
          toggleSidebar() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              try { localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed); } catch (e) {}
          },
          toggleDarkMode() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              try { localStorage.setItem('theme', this.darkMode ? 'dark' : 'light'); } catch (e) {}
          }
      }">

    <div class="flex h-screen overflow-hidden">

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
             x-cloak class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <aside :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   sidebarCollapsed ? 'lg:w-20 sidebar-collapsed' : 'lg:w-64'
               ]"
               class="fixed inset-y-0 left-0 z-30 w-64 bg-white text-gray-700 border-r border-gray-200 transition-all duration-300 ease-in-out lg:static lg:translate-x-0 shadow-xl flex flex-col shrink-0 dark:bg-slate-900 dark:text-white dark:border-slate-800">

            <div class="flex items-center justify-center h-20 border-b border-gray-200 bg-gray-50 px-3 gap-2 dark:border-slate-700 dark:bg-slate-900/50">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 min-w-0">
                    <span class="h-9 w-9 shrink-0 rounded-xl bg-linear-to-tr from-blue-500 to-cyan-400 flex items-center justify-center text-white font-extrabold shadow-sm">E</span>
                    <h1 class="sidebar-brand text-xl sm:text-2xl font-bold bg-clip-text text-transparent bg-linear-to-r from-blue-600 to-cyan-500 dark:from-blue-400 dark:to-cyan-300 text-center truncate">
                        E-SPT & SPPD
                    </h1>
                </a>
                <button type="button" @click="sidebarOpen = false" class="ml-auto lg:hidden text-gray-500 hover:text-gray-900 dark:text-slate-400 dark:hover:text-white transition shrink-0" aria-label="Tutup menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto scrollbar-hide">

                <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-2">Utama</p>
                <a href="{{ route('dashboard') }}" title="Dashboard" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="sidebar-label whitespace-nowrap">Dashboard</span>
                </a>

                @if(Auth::user()->role == 'superadmin')
                    <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-6">Master Data</p>

                    <a href="{{ route('lembaga.index') }}" title="Data Lembaga" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('lembaga.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Data Lembaga</span>
                    </a>

                    <a href="{{ route('master.index') }}" title="Master Referensi" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('master.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Master Referensi</span>
                    </a>

                    <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-6">Pengaturan Sistem</p>

                    <a href="{{ route('pemda.index') }}" title="Profil Pemda (Kop)" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('pemda.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Profil Pemda (Kop)</span>
                    </a>

                    <a href="{{ route('smtp.index') }}" title="Setting Email (SMTP)" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('smtp.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Setting Email (SMTP)</span>
                    </a>

                    <a href="{{ route('app.update.index') }}" title="Update Aplikasi (Git)" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('app.update.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Update Aplikasi (Git)</span>
                    </a>

                    <a href="{{ route('superadmin.profile') }}" title="Ganti Password" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('superadmin.profile') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Ganti Password</span>
                    </a>

                    <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-6">Pengaturan Lembaga</p>

                    <a href="{{ route('dasar_hukum.index') }}" title="Dasar Hukum Lembaga" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dasar_hukum.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Dasar Hukum Lembaga</span>
                    </a>
                @endif

                @if(Auth::user()->role == 'admin_lembaga')
                    <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-6">Administrasi</p>

                    <a href="{{ route('sppd.index') }}" title="Buat SPT & SPPD" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('sppd.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Buat SPT & SPPD</span>
                    </a>

                    <a href="{{ route('surat_tugas_khusus.index') }}" title="Surat Tugas Khusus" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('surat_tugas_khusus.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Surat Tugas Khusus</span>
                    </a>

                    <a href="{{ route('kode_surat.index') }}" title="Kode Surat" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('kode_surat.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Kode Surat</span>
                    </a>

                    <a href="{{ route('dasar_hukum.index') }}" title="Dasar SPT" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dasar_hukum.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Dasar SPT</span>
                    </a>

                    <p class="sidebar-section px-4 text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-2 mt-6">Kepegawaian</p>

                    <a href="{{ route('pegawai.index') }}" title="Data Pegawai" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('pegawai.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Data Pegawai</span>
                    </a>

                    <a href="{{ route('kop_khusus.index') }}" title="Kop Khusus" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('kop_khusus.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Kop Khusus</span>
                    </a>

                    <a href="{{ route('lembaga.profile') }}" title="Profil Lembaga" @click="sidebarOpen = false" class="sidebar-link flex items-center px-4 py-3 rounded-xl transition-all {{ request()->routeIs('lembaga.profile') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        <svg class="sidebar-icon w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="sidebar-label whitespace-nowrap">Profil Lembaga</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-gray-200 bg-gray-50 dark:border-slate-700 dark:bg-slate-900/30">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar Aplikasi" class="sidebar-logout w-full flex items-center justify-center py-2 px-4 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition border border-red-200 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 dark:border-red-900/30">
                        <svg class="sidebar-icon w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="sidebar-logout-text">Keluar Aplikasi</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative min-w-0">

            <header class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3 sm:py-4 bg-white border-b border-gray-100 shadow-sm z-10 shrink-0 dark:bg-slate-900 dark:border-slate-800">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-blue-600 dark:text-slate-300 dark:hover:text-white focus:outline-none lg:hidden shrink-0" aria-label="Buka menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <button @click="toggleSidebar()" :title="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                            class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-blue-600 transition dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white shrink-0"
                            :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!sidebarCollapsed" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                            <path x-show="sidebarCollapsed" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h2 class="text-base sm:text-xl font-bold text-gray-800 tracking-tight truncate dark:text-white">
                            @yield('header_title', 'Dashboard')
                        </h2>

                        @if(Auth::user()->role == 'admin_lembaga' && Auth::user()->lembaga)
                            <p class="text-[11px] sm:text-xs font-semibold text-blue-600 flex items-center mt-0.5 truncate dark:text-blue-400">
                                <svg class="w-3 h-3 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="truncate">{{ Auth::user()->lembaga->nama_lembaga }}</span>
                            </p>
                        @elseif(Auth::user()->role == 'superadmin')
                            <p class="text-[11px] sm:text-xs text-purple-600 font-semibold mt-0.5 dark:text-purple-400">Mode Administrator Pusat</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <button type="button" @click="toggleDarkMode()" :title="darkMode ? 'Mode Terang' : 'Mode Gelap'"
                            :aria-label="darkMode ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                            class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 hover:text-blue-600 transition dark:border-slate-700 dark:bg-slate-800 dark:text-yellow-300 dark:hover:bg-slate-700">
                        <svg x-show="!darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>

                    <div class="hidden md:flex flex-col items-end max-w-[180px]">
                        <span class="text-sm font-semibold text-gray-700 truncate dark:text-slate-200">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] text-gray-400 uppercase tracking-wide font-bold truncate dark:text-slate-400">{{ Auth::user()->role == 'superadmin' ? 'Superadmin' : 'Kode Lembaga: ' . Auth::user()->kode_lembaga }}</span>
                    </div>
                    <div class="h-9 w-9 rounded-full bg-linear-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md border-2 border-white shrink-0 dark:border-slate-700">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 sm:p-6 dark:bg-slate-950">
                @yield('content')
            </main>
        </div>
    </div>

    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.jQuery || !jQuery.fn.DataTable) return;

            jQuery('table.datatable').each(function () {
                if (jQuery.fn.DataTable.isDataTable(this)) return;

                var $table = jQuery(this);
                var orderCol = $table.data('order-col');
                var orderDir = $table.data('order-dir') || 'asc';
                var noSort = ($table.data('no-sort') || '').toString();

                var columnDefs = [];
                if (noSort !== '') {
                    noSort.split(',').forEach(function (idx) {
                        columnDefs.push({ orderable: false, targets: parseInt(idx.trim(), 10) });
                    });
                }

                var options = {
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Semua']],
                    stripeClasses: [],
                    columnDefs: columnDefs,
                    language: {
                        search: 'Cari:',
                        searchPlaceholder: 'Ketik untuk mencari...',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                        infoFiltered: '(disaring dari _MAX_ total data)',
                        zeroRecords: 'Tidak ada data yang cocok ditemukan',
                        emptyTable: 'Belum ada data',
                        paginate: {
                            first: 'Awal',
                            last: 'Akhir',
                            next: 'Berikutnya',
                            previous: 'Sebelumnya'
                        }
                    }
                };

                if (orderCol !== undefined && orderCol !== null && orderCol !== '') {
                    options.order = [[parseInt(orderCol, 10), orderDir]];
                } else {
                    options.order = [];
                }

                $table.DataTable(options);
            });
        });
    </script>
</body>
</html>
