@extends('layout')
@section('title', 'Laporan Saya')
@section('isi')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold tracking-wide text-emerald-700">Akun saya</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Laporan Saya</h1>
        <p class="mt-2 text-sm text-slate-500">Pantau status laporan yang pernah Anda kirim.</p>
    </div>
    <a href="/lapor" class="btn">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Buat Laporan
    </a>
</div>

<div class="mt-6 grid gap-4">
    @forelse ($data as $l)
        <div class="space-y-3">
            @include('kartu', ['tampilStatus' => true])
            @if ($l->status === 'ditolak' && $l->alasan_penolakan)
                <div class="ml-1 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Alasan penolakan</p>
                    <p class="mt-1">{{ $l->alasan_penolakan }}</p>
                </div>
            @elseif ($l->status === 'menunggu')
                <p class="ml-1 text-sm text-amber-700">Laporan Anda sedang ditinjau oleh admin.</p>
            @elseif ($l->status === 'disetujui')
                <p class="ml-1 text-sm text-emerald-700">Laporan Anda sudah tayang di beranda publik.</p>
            @elseif ($l->status === 'selesai')
                <p class="ml-1 text-sm text-slate-500">Laporan ini telah ditandai selesai.</p>
            @endif
        </div>
    @empty
        <div class="panel px-6 py-14 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-stone-100 text-stone-400">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
            </div>
            <h3 class="mt-4 text-base font-semibold text-slate-900">Anda belum punya laporan</h3>
            <p class="mt-1 text-sm text-slate-500">Mulai bantu temukan barang dengan membuat laporan pertama Anda.</p>
            <a href="/lapor" class="btn mt-5">Buat Laporan Pertama</a>
        </div>
    @endforelse
</div>
@endsection
