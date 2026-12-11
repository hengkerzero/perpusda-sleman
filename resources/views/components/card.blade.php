<article class="group relative flex h-full min-h-64 flex-col overflow-hidden rounded-2xl border border-sky-100 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    <div class="mb-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
        @if ($buku->gambar_cover)
            <img src="{{ Storage::url($buku->gambar_cover) }}" alt="Cover {{ $buku->judul }}" class="h-48 w-full object-cover">
        @else
            <div class="flex h-48 w-full flex-col items-center justify-center gap-2 text-slate-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span class="text-xs font-medium">Belum ada cover</span>
            </div>
        @endif
    </div>

    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-sky-800">
                {{ $buku->judul }}
            </h2>
            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-sky-700">{{ $buku->genre->name }}</p>
        </div>
        <span class="shrink-0 rounded-lg border border-sky-100 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    <div aria-hidden="true" class="my-4 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent"></div>

    <p class="flex-1 text-sm leading-7 text-slate-600">
        {{ $buku->deskripsi }}
    </p>

    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
        <a href="{{ route('buku.edit', $buku->id) }}"
            class="rounded-lg bg-amber-400 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-500">Edit</a>

        <a href="{{ route('buku.cover.download', $buku->id) }}"
            class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-sky-700">Unduh Cover</a>

        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg bg-red-500 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-600">Hapus</button>
        </form>
    </div>
</article>
