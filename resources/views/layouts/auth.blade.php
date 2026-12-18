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

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="@yield('body_class', 'bg-linear-to-br from-slate-100 to-indigo-50 dark:from-slate-950 dark:to-slate-900 min-h-screen flex items-center justify-center p-4 pt-16') text-gray-800 dark:text-slate-100 transition-colors duration-300"
      x-data="{
          darkMode: document.documentElement.classList.contains('dark'),
          toggleDarkMode() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              try { localStorage.setItem('theme', this.darkMode ? 'dark' : 'light'); } catch (e) {}
          }
      }">

    {{-- Tombol ganti mode terang / gelap --}}
    <div class="fixed top-4 right-4 z-50">
        <button type="button" @click="toggleDarkMode()" :title="darkMode ? 'Mode Terang' : 'Mode Gelap'"
                :aria-label="darkMode ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                class="w-10 h-10 inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white/90 text-gray-600 shadow-sm backdrop-blur transition hover:bg-gray-100 hover:text-[#4d47e5] cursor-pointer dark:border-slate-700 dark:bg-slate-800/90 dark:text-yellow-300 dark:hover:bg-slate-700">
            <svg x-show="!darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
            </svg>
            <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </button>
    </div>

    @yield('content')

</body>

</html>
