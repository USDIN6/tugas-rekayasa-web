@extends('layouts.app')

@section('title', 'Artikel — Fuadi Tech Care')
@section('description', 'Artikel, berita, dan tips seputar perawatan laptop dan smartphone dari Fuadi Tech Care.')

@section('content')

    {{-- Header halaman --}}
    <section class="border-b bg-gradient-to-b from-muted/60 to-background">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <x-ui.badge variant="outline" class="mb-4">Berita & Tips</x-ui.badge>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Artikel Terbaru</h1>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Tips perawatan, info layanan, dan kabar terbaru dari Fuadi Tech Care.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-12">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($data as $a)
                <a href="{{ route('artikel.detail', $a->slug) }}" class="group h-full">
                    <x-ui.card class="flex h-full flex-col overflow-hidden transition-shadow group-hover:shadow-lg">
                        {{-- Gambar atau ilustrasi --}}
                        <div class="aspect-[16/9] w-full overflow-hidden bg-muted">
                            @if ($a->gambar)
                                <img src="{{ asset($a->gambar) }}" alt="{{ $a->judul }}" loading="lazy"
                                     class="size-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @else
                                <span class="flex size-full items-center justify-center bg-gradient-to-br from-primary/10 to-muted text-primary">
                                    <x-lucide-newspaper class="size-10" />
                                </span>
                            @endif
                        </div>

                        <x-ui.card-header>
                            <div class="mb-2 flex items-center gap-2">
                                @if ($a->kategori)
                                    <x-ui.badge variant="secondary">{{ $a->kategori }}</x-ui.badge>
                                @endif
                                <span class="flex items-center gap-1 text-xs text-muted-foreground">
                                    <x-lucide-calendar class="size-3.5" />
                                    {{ $a->published_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <x-ui.card-title class="leading-snug">{{ $a->judul }}</x-ui.card-title>
                            @if ($a->ringkasan)
                                <x-ui.card-description class="line-clamp-2">{{ $a->ringkasan }}</x-ui.card-description>
                            @endif
                        </x-ui.card-header>

                        <x-ui.card-content class="mt-auto">
                            <span class="inline-flex items-center gap-1 text-sm font-medium text-primary">
                                Baca selengkapnya
                                <x-lucide-arrow-right class="size-3.5 transition-transform group-hover:translate-x-1" />
                            </span>
                        </x-ui.card-content>
                    </x-ui.card>
                </a>
            @empty
                <div class="col-span-full py-16 text-center">
                    <x-lucide-newspaper class="mx-auto mb-4 size-10 text-muted-foreground/40" />
                    <p class="font-medium">Belum ada artikel</p>
                    <p class="mt-1 text-sm text-muted-foreground">Artikel akan tampil di sini setelah dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        @if ($data->hasPages())
            <div class="mt-10">
                {{ $data->links() }}
            </div>
        @endif
    </section>
@endsection
