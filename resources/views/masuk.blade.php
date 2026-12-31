@extends('layout')
@section('title', 'Masuk')
@section('isi')
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center">
        <p class="text-sm font-semibold tracking-wide text-emerald-700">Selamat datang kembali</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Masuk ke akun Anda</h1>
        <p class="mt-2 text-sm text-slate-500">Laporkan atau lacak barang hilang dan temuan di kampus.</p>
    </div>

    <div class="panel p-6 sm:p-8">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Masuk</h2>
                <p class="text-sm text-slate-500">Gunakan email dan password Anda.</p>
            </div>
        </div>

        <form method="post" action="/login" class="mt-6 space-y-4">@csrf
            <label class="label">Email
                <input class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@kampus.ac.id">
            </label>
            <label class="label">Password
                <input class="input" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
            </label>
            <button class="btn w-full">Masuk</button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="/daftar" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a>
    </p>
</div>
@endsection
