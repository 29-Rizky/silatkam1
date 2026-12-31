@extends('layout')
@section('title', $laporan->nama_barang)
@section('isi')
<a href="/" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-emerald-700">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
    Kembali ke daftar
</a>

<div class="mt-4 grid gap-6 lg:grid-cols-5">
    <div class="lg:col-span-3">
        <div class="panel overflow-hidden">
            @if ($laporan->foto)
                <img class="w-full max-h-[28rem] object-contain bg-stone-100" alt="Foto {{ $laporan->nama_barang }}" src="{{ asset('storage/'.$laporan->foto) }}">
            @else
                <div class="flex aspect-[4/3] w-full items-center justify-center bg-stone-100 text-stone-400">
                    <div class="text-center">
                        <svg class="mx-auto h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z"/></svg>
                        <p class="mt-3 text-sm">Tidak ada foto</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="panel p-6 sm:p-7">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $laporan->jenis === 'hilang' ? 'badge-hilang' : 'badge-temuan' }}">{{ $laporan->jenis === 'hilang' ? 'Barang Hilang' : 'Barang Temuan' }}</span>
                <span class="badge badge-{{ $laporan->status }}">{{ ucfirst($laporan->status) }}</span>
            </div>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900">{{ $laporan->nama_barang }}</h1>

            <dl class="mt-6 space-y-4 text-sm">
                <div class="flex gap-3">
                    <dt class="mt-0.5 text-slate-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </dt>
                    <dd><p class="font-medium text-slate-900">Lokasi</p><p class="mt-0.5 text-slate-600">{{ $laporan->lokasi }}</p></dd>
                </div>
                <div class="flex gap-3">
                    <dt class="mt-0.5 text-slate-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                    </dt>
                    <dd><p class="font-medium text-slate-900">Tanggal kejadian</p><p class="mt-0.5 text-slate-600">{{ date('d F Y', strtotime($laporan->tanggal)) }}</p></dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-stone-200 pt-6">
                <p class="text-sm font-medium text-slate-900">Deskripsi</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $laporan->deskripsi }}</p>
            </div>

            @if ($laporan->alasan_penolakan)
                <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Alasan penolakan</p>
                    <p class="mt-1">{{ $laporan->alasan_penolakan }}</p>
                </div>
            @endif

            <div class="mt-6 rounded-xl bg-stone-50 px-4 py-3 text-sm text-slate-600 ring-1 ring-stone-200/80">
                <p class="font-medium text-slate-800">Butuh bantuan?</p>
                <p class="mt-1">Jika ini barang Anda, hubungi petugas/pos keamanan kampus dengan menyebutkan nama barang dan lokasi di atas.</p>
            </div>
        </div>
    </div>
</div>
@endsection
