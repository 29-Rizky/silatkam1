<a class="kartu group {{ $l->jenis === 'hilang' ? 'border-l-4 border-l-amber-400' : 'border-l-4 border-l-teal-500' }}" href="/laporan/{{ $l->id }}">
    <div class="flex gap-4">
        @if ($l->foto)
            <img src="{{ asset('storage/'.$l->foto) }}" alt="Foto {{ $l->nama_barang }}" class="h-24 w-24 shrink-0 rounded-xl object-cover bg-stone-100 ring-1 ring-stone-200/80" loading="lazy">
        @else
            <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-400 ring-1 ring-stone-200/80">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z"/></svg>
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $l->jenis === 'hilang' ? 'badge-hilang' : 'badge-temuan' }}">{{ $l->jenis === 'hilang' ? 'Barang Hilang' : 'Barang Temuan' }}</span>
                @if (isset($tampilStatus) && $tampilStatus)
                    <span class="badge badge-{{ $l->status }}">{{ ucfirst($l->status) }}</span>
                @endif
            </div>
            <h3 class="mt-2 truncate text-base font-semibold text-slate-900 group-hover:text-emerald-800">{{ $l->nama_barang }}</h3>
            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <span class="truncate">{{ $l->lokasi }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                    {{ date('d M Y', strtotime($l->tanggal)) }}
                </span>
            </div>
        </div>
        <div class="hidden self-center text-stone-300 group-hover:text-emerald-500 sm:block">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
        </div>
    </div>
</a>
