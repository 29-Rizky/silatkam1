@extends('layout')
@section('isi')
<section class="relative overflow-hidden rounded-3xl bg-emerald-950 px-6 py-10 text-white shadow-sm sm:px-10 sm:py-12">
    <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl"></div>
    <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="relative max-w-2xl">
        <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-emerald-100 ring-1 ring-white/15">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
            Portal resmi warga kampus
        </p>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">Temukan kembali, <span class="text-amber-300">dengan tenang.</span></h1>
        <p class="mt-3 max-w-xl text-base leading-relaxed text-emerald-100/85">SILATKAM membantu Anda melaporkan dan menemukan barang hilang atau temuan di lingkungan kampus dengan cepat, rapi, dan terpercaya.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            @auth
                <a href="/lapor" class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-semibold text-emerald-950 hover:bg-amber-300 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Buat Laporan
                </a>
                <a href="/saya" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 hover:bg-white/15 transition-colors">Laporan Saya</a>
            @else
                <a href="/daftar" class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-semibold text-emerald-950 hover:bg-amber-300 transition-colors">Laporkan Barang</a>
                <a href="/login" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 hover:bg-white/15 transition-colors">Masuk</a>
            @endauth
        </div>
    </div>
    <div class="relative mt-8 grid grid-cols-2 gap-3 sm:max-w-md">
        <div class="stat">
            <p class="text-2xl font-extrabold text-white">{{ $total }}</p>
            <p class="mt-1 text-xs font-medium text-emerald-100/75">Laporan tayang</p>
        </div>
        <div class="stat">
            <p class="text-2xl font-extrabold text-amber-300">{{ $totalHilang }}</p>
            <p class="mt-1 text-xs font-medium text-emerald-100/75">Barang hilang</p>
        </div>
        <div class="stat">
            <p class="text-2xl font-extrabold text-teal-300">{{ $totalTemuan }}</p>
            <p class="mt-1 text-xs font-medium text-emerald-100/75">Barang temuan</p>
        </div>
        <div class="stat">
            <p class="text-2xl font-extrabold text-white">Aman</p>
            <p class="mt-1 text-xs font-medium text-emerald-100/75">Terverifikasi admin</p>
        </div>
    </div>
</section>

<section class="mt-8">
    <div class="panel p-4 sm:p-5">
        <form class="grid gap-3 sm:grid-cols-[1fr_220px_auto] sm:items-end">
            <label class="label">
                <span>Cari laporan</span>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    </span>
                    <input class="input mt-0 pl-10" name="cari" value="{{ request('cari') }}" placeholder="Nama barang, ciri, atau lokasi...">
                </div>
            </label>
            <label class="label">
                <span>Jenis</span>
                <select class="input" name="jenis">
                    <option value="">Semua jenis</option>
                    <option value="hilang" @selected(request('jenis') === 'hilang')>Barang hilang</option>
                    <option value="temuan" @selected(request('jenis') === 'temuan')>Barang temuan</option>
                </select>
            </label>
            <div class="flex gap-2">
                <button class="btn w-full sm:w-auto">Cari</button>
                @if(request('cari') || request('jenis'))
                    <a href="/" class="btn-ghost w-full sm:w-auto">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-6 flex items-end justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Laporan terbaru</h2>
            <p class="mt-1 text-sm text-slate-500">Menampilkan {{ $data->count() }} laporan yang sudah diverifikasi.</p>
        </div>
    </div>

    <div class="mt-4 grid gap-4">
        @forelse ($data as $l)
            @include('kartu')
        @empty
            <div class="panel px-6 py-14 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-stone-100 text-stone-400">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <h3 class="mt-4 text-base font-semibold text-slate-900">Belum ada laporan yang cocok</h3>
                <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain, atau buat laporan baru agar barang lebih cepat ditemukan.</p>
                <a href="{{ auth()->check() ? '/lapor' : '/login' }}" class="btn mt-5">Buat Laporan</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
