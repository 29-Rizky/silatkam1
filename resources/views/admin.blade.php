@extends('layout')
@section('title', 'Admin')
@section('isi')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold tracking-wide text-emerald-700">Panel pengelola</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Moderasi Laporan</h1>
        <p class="mt-2 text-sm text-slate-500">Tinjau laporan masuk, lalu setujui, tolak, atau tandai selesai.</p>
    </div>
</div>

<div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
    <div class="panel p-4">
        <p class="text-2xl font-extrabold text-amber-600">{{ $data->where('status', 'menunggu')->count() }}</p>
        <p class="mt-1 text-xs font-medium text-slate-500">Menunggu</p>
    </div>
    <div class="panel p-4">
        <p class="text-2xl font-extrabold text-emerald-700">{{ $data->where('status', 'disetujui')->count() }}</p>
        <p class="mt-1 text-xs font-medium text-slate-500">Disetujui</p>
    </div>
    <div class="panel col-span-2 p-4 sm:col-span-1">
        <p class="text-2xl font-extrabold text-slate-800">{{ $data->count() }}</p>
        <p class="mt-1 text-xs font-medium text-slate-500">Total perlu perhatian</p>
    </div>
</div>

<div class="mt-6 grid gap-5">
    @forelse ($data as $l)
        <div class="panel p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="badge {{ $l->jenis === 'hilang' ? 'badge-hilang' : 'badge-temuan' }}">{{ $l->jenis === 'hilang' ? 'Barang Hilang' : 'Barang Temuan' }}</span>
                        <span class="badge badge-{{ $l->status }}">{{ ucfirst($l->status) }}</span>
                        <span class="text-xs text-slate-400">#{{ $l->id }}</span>
                    </div>
                    <a href="/laporan/{{ $l->id }}" class="mt-2 inline-block text-lg font-bold text-slate-900 hover:text-emerald-800">{{ $l->nama_barang }}</a>
                    <p class="mt-1 text-sm text-slate-500">{{ $l->lokasi }} &middot; {{ date('d M Y', strtotime($l->tanggal)) }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($l->deskripsi, 160) }}</p>
                </div>
                @if ($l->foto)
                    <img src="{{ asset('storage/'.$l->foto) }}" alt="Foto {{ $l->nama_barang }}" class="h-28 w-28 shrink-0 rounded-xl object-cover bg-stone-100 ring-1 ring-stone-200/80" loading="lazy">
                @endif
            </div>

            <div class="mt-5 border-t border-stone-200 pt-4">
                <form method="post" action="/admin/{{ $l->id }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">@csrf @method('PATCH')
                    @if ($l->status === 'menunggu')
                        <label class="label flex-1">Alasan penolakan <span class="font-normal text-slate-400">(wajib jika menolak)</span>
                            <input class="input" name="alasan" placeholder="Tulis alasan singkat jika laporan ditolak">
                        </label>
                        <div class="flex gap-2 sm:pb-0.5">
                            <button class="btn btn-sm" name="status" value="disetujui">Setujui</button>
                            <button class="btn-danger btn-sm" name="status" value="ditolak">Tolak</button>
                        </div>
                    @else
                        <p class="flex-1 text-sm text-slate-500">Laporan ini sudah disetujui dan tayang. Tandai selesai jika kasus sudah beres.</p>
                        <button class="btn btn-sm sm:shrink-0" name="status" value="selesai">Tandai selesai</button>
                    @endif
                </form>
            </div>
        </div>
    @empty
        <div class="panel px-6 py-14 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
            <h3 class="mt-4 text-base font-semibold text-slate-900">Semua beres</h3>
            <p class="mt-1 text-sm text-slate-500">Tidak ada laporan yang perlu ditindaklanjuti saat ini.</p>
        </div>
    @endforelse
</div>
@endsection
