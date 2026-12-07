@extends('layouts.app')

@section('title', 'Galeri — Fuadi Tech Care')
@section('description', 'Dokumentasi kegiatan servis & perawatan laptop dan smartphone di Fuadi Tech Care.')

@section('content')

    {{-- Header halaman --}}
    <section class="border-b bg-gradient-to-b from-muted/60 to-background">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <x-ui.badge variant="outline" class="mb-4">Dokumentasi</x-ui.badge>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Galeri Kegiatan</h1>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Intip sekilas bagaimana kami menangani perangkat pelanggan — dari pembongkaran
                sampai uji akhir sebelum diserahkan.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-12">

        {{-- ══════════ RINGKASAN KATEGORI ══════════ --}}
        @php
            $kategoriGaleri = $galeri->pluck('kategori')->unique()->values();
        @endphp

        <div class="mb-10 flex flex-col items-center gap-4">
            <div class="flex flex-wrap items-center justify-center gap-2">
                <x-ui.badge variant="secondary" class="gap-1.5 px-3 py-1.5">
                    <x-lucide-images class="size-3.5" />
                    {{ $galeri->count() }} foto
                </x-ui.badge>
                @foreach ($kategoriGaleri as $kg)
                    <x-ui.badge variant="outline" class="px-3 py-1.5">
                        {{ $kg }}
                    </x-ui.badge>
                @endforeach
            </div>
            <p class="flex items-center gap-1.5 text-xs text-muted-foreground">
                <x-lucide-mouse-pointer-click class="size-3.5" />
                Klik foto untuk melihat versi besar
            </p>
        </div>

        {{-- ══════════ GRID GALERI ══════════ --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($galeri as $g)
                @php $n = $loop->index + 1; @endphp

                {{-- Thumbnail (link ke lightbox via #id) --}}
                <a href="#foto-{{ $n }}"
                   class="group relative block overflow-hidden rounded-xl border bg-muted shadow-sm transition-shadow hover:shadow-lg focus:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50">
                    <div class="aspect-square w-full overflow-hidden">
                        <img src="{{ asset($g->gambar) }}"
                             alt="{{ $g->judul }}"
                             loading="lazy"
                             class="size-full object-cover transition-transform duration-300 group-hover:scale-110">
                    </div>

                    {{-- Overlay saat hover --}}
                    <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/70 via-black/10 to-transparent p-3 opacity-0 transition-opacity group-hover:opacity-100">
                        <span class="flex items-center gap-1 text-[10px] font-medium uppercase tracking-wide text-white/70">
                            <x-lucide-tag class="size-3" />
                            {{ $g->kategori }}
                        </span>
                        <p class="mt-0.5 text-sm font-semibold leading-tight text-white">{{ $g->judul }}</p>
                    </div>

                    {{-- Ikon zoom --}}
                    <span class="absolute right-3 top-3 flex size-8 items-center justify-center rounded-full bg-black/50 text-white opacity-0 backdrop-blur transition-opacity group-hover:opacity-100">
                        <x-lucide-maximize-2 class="size-3.5" />
                    </span>
                </a>
            @endforeach
        </div>

        {{-- ══════════ LIGHTBOX (CSS-only, target:) ══════════ --}}
        @foreach ($galeri as $g)
            @php $n = $loop->index + 1; @endphp
            <div id="foto-{{ $n }}"
                 class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4 backdrop-blur-sm target:flex">

                {{-- Klik area gelap untuk menutup --}}
                <a href="#galeri-selesai" class="absolute inset-0 cursor-zoom-out" aria-label="Tutup"></a>

                <figure class="relative z-10 max-h-full w-full max-w-3xl overflow-hidden rounded-2xl bg-background shadow-2xl">
                    <img src="{{ asset($g->gambar) }}"
                         alt="{{ $g->judul }}"
                         class="max-h-[70vh] w-full object-contain bg-black/5">

                    <figcaption class="flex items-center justify-between gap-4 p-4">
                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wide text-muted-foreground">{{ $g->kategori }}</p>
                            <p class="text-base font-semibold">{{ $g->judul }}</p>
                            @if ($g->keterangan)
                                <p class="mt-1 text-sm text-muted-foreground">{{ $g->keterangan }}</p>
                            @endif
                        </div>
                        <a href="#galeri-selesai"
                           class="flex size-9 shrink-0 items-center justify-center rounded-full bg-secondary text-secondary-foreground transition-colors hover:bg-accent"
                           aria-label="Tutup">
                            <x-lucide-x class="size-4" />
                        </a>
                    </figcaption>
                </figure>
            </div>
        @endforeach

        {{-- Anchor kosong untuk menutup lightbox --}}
        <span id="galeri-selesai" class="sr-only"></span>

        {{-- Catatan bila belum ada foto --}}
        @if ($galeri->isEmpty())
            <x-ui.alert class="mt-10">
                <x-lucide-camera class="size-4" />
                <x-ui.alert-title>Galeri masih kosong</x-ui.alert-title>
                <x-ui.alert-description>
                    Foto kegiatan akan muncul di sini setelah ditambahkan lewat panel admin.
                </x-ui.alert-description>
            </x-ui.alert>
        @endif

    </section>
@endsection
