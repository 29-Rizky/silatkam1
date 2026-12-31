<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#064e3b">
    <title>{{ trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')) . ' - SILATKAM' : 'SILATKAM - Lost & Found Kampus' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
<header class="sticky top-0 z-40 border-b border-emerald-900/20 bg-emerald-950 text-white shadow-sm">
    <div class="container-app">
        <div class="flex min-h-16 items-center justify-between gap-4 py-2">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-emerald-950 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                </span>
                <span>
                    <span class="block text-lg font-extrabold tracking-tight leading-none">SILATKAM</span>
                    <span class="block text-[11px] font-medium tracking-wide text-emerald-200/80">Lost &amp; Found Kampus</span>
                </span>
            </a>
            <button id="nav-toggle" type="button" class="inline-flex items-center justify-center rounded-lg p-2 text-emerald-100 hover:bg-white/10 md:hidden" aria-controls="nav-menu" aria-expanded="false" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>
            <nav id="nav-menu" class="hidden w-full flex-col gap-1 border-t border-white/10 pt-3 pb-1 md:flex md:w-auto md:flex-row md:items-center md:gap-1 md:border-0 md:p-0">
                <a href="/" class="nav-link {{ request()->is('/') ? 'nav-link-active' : '' }}">Beranda</a>
                @auth
                    <a href="/lapor" class="nav-link {{ request()->is('lapor') ? 'nav-link-active' : '' }}">Buat Laporan</a>
                    <a href="/saya" class="nav-link {{ request()->is('saya') ? 'nav-link-active' : '' }}">Laporan Saya</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="/admin" class="nav-link {{ request()->is('admin') ? 'nav-link-active' : '' }}">Admin</a>
                    @endif
                    <div class="my-1 h-px bg-white/10 md:mx-2 md:my-0 md:h-6 md:w-px"></div>
                    <span class="px-3 py-2 text-sm text-emerald-100/80 md:px-2">Hai, <span class="font-semibold text-white">{{ auth()->user()->name }}</span></span>
                    <form method="post" action="/keluar" class="md:ml-1">@csrf
                        <button class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-emerald-50/90 hover:bg-white/10 hover:text-white md:w-auto">Keluar</button>
                    </form>
                @else
                    <a href="/login" class="nav-link md:ml-2 {{ request()->is('login') ? 'nav-link-active' : '' }}">Masuk</a>
                    <a href="/daftar" class="md:ml-1 inline-flex items-center justify-center rounded-xl bg-amber-400 px-4 py-2 text-sm font-semibold text-emerald-950 hover:bg-amber-300 transition-colors {{ request()->is('daftar') ? 'ring-2 ring-amber-200' : '' }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </div>
</header>

<main class="container-app flex-1 py-8 sm:py-10">
    @if (session('sukses'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <p>{{ session('sukses') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <div>
                    <p class="font-semibold">Periksa kembali isian Anda</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-4">
                        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif
    @yield('isi')
</main>

<footer class="border-t border-stone-200 bg-white">
    <div class="container-app flex flex-col gap-2 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-medium text-slate-600">SILATKAM <span class="font-normal text-slate-400">- Sistem Informasi Laporan Kehilangan &amp; Temuan Kampus</span></p>
        <p>&copy; {{ date('Y') }} SILATKAM. Dibuat untuk warga kampus.</p>
    </div>
</footer>
</body>
</html>
