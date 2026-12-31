@extends('layout')
@section('title', 'Daftar')
@section('isi')
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center">
        <p class="text-sm font-semibold tracking-wide text-emerald-700">Bergabung dengan SILATKAM</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Buat akun baru</h1>
        <p class="mt-2 text-sm text-slate-500">Daftar agar bisa melaporkan dan memantau barang hilang atau temuan.</p>
    </div>

    <div class="panel p-6 sm:p-8">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar</h2>
                <p class="text-sm text-slate-500">Isi data singkat di bawah ini.</p>
            </div>
        </div>

        <form method="post" action="/daftar" class="mt-6 space-y-4">@csrf
            <label class="label">Nama lengkap
                <input class="input" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama Anda">
            </label>
            <label class="label">Email
                <input class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@kampus.ac.id">
            </label>
            <label class="label">Password
                <input class="input" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                <span class="mt-1.5 block text-xs text-slate-500">Gunakan minimal 8 karakter.</span>
            </label>
            <button class="btn w-full">Buat Akun</button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="/login" class="font-semibold text-emerald-700 hover:text-emerald-800">Masuk</a>
    </p>
</div>
@endsection
