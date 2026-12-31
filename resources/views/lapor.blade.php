@extends('layout')
@section('title', 'Buat Laporan')
@section('isi')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <p class="text-sm font-semibold tracking-wide text-emerald-700">Laporan baru</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Laporkan barang</h1>
        <p class="mt-2 text-sm text-slate-500">Isi detail sejelas mungkin agar barang lebih mudah dikenali. Laporan akan ditinjau admin sebelum tayang.</p>
    </div>

    <form method="post" action="/lapor" enctype="multipart/form-data" class="panel p-6 sm:p-8">@csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="label sm:col-span-2">Jenis laporan
                <select class="input" name="jenis">
                    <option value="hilang" @selected(old('jenis', 'hilang') === 'hilang')>Barang hilang - saya kehilangan barang</option>
                    <option value="temuan" @selected(old('jenis') === 'temuan')>Barang temuan - saya menemukan barang</option>
                </select>
            </label>

            <label class="label sm:col-span-2">Nama barang
                <input class="input" name="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Contoh: Dompet kulit cokelat">
            </label>

            <label class="label sm:col-span-2">Deskripsi / ciri-ciri
                <textarea class="input min-h-28" name="deskripsi" required placeholder="Jelaskan ciri khas, isi, merek, warna, atau tanda pengenal lainnya...">{{ old('deskripsi') }}</textarea>
            </label>

            <label class="label">Lokasi
                <input class="input" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Perpustakaan lantai 2">
            </label>

            <label class="label">Tanggal kejadian
                <input class="input" type="date" name="tanggal" value="{{ old('tanggal') }}" required>
            </label>

            <div class="sm:col-span-2">
                <label class="label" for="foto">Foto barang <span class="font-normal text-slate-400">(opsional)</span></label>
                <input class="input" type="file" id="foto" name="foto" accept="image/jpeg,image/png">
                <p class="mt-1.5 text-xs text-slate-500">Format JPG/PNG, maksimal 2 MB. Foto yang jelas membantu proses pencocokan.</p>
                <div id="preview-wrap" class="mt-3 hidden">
                    <img id="preview" class="max-h-56 rounded-xl border border-stone-200 bg-stone-50 object-contain p-1" alt="Pratinjau foto">
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-stone-200 pt-6 sm:flex-row sm:items-center sm:justify-end">
            <a href="/" class="btn-ghost">Batal</a>
            <button class="btn">Kirim Laporan</button>
        </div>
    </form>
</div>
@endsection
