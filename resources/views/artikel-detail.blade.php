@extends('layouts.app')

@section('title', $artikel->judul . ' — Fuadi Tech Care')
@section('description', $artikel->ringkasan ?? 'Artikel dari Fuadi Tech Care.')

@section('content')
    <article class="mx-auto max-w-3xl px-6 py-12">

        {{-- Kembali --}}
        <a href="{{ route('artikel') }}"
           class="mb-8 inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">
            <x-lucide-arrow-left class="size-4" />
            Semua artikel
        </a>

        {{-- Kepala artikel --}}
        <header>
            <div class="mb-3 flex flex-wrap items-center gap-2">
                @if ($artikel->kategori)
                    <x-ui.badge variant="secondary">{{ $artikel->kategori }}</x-ui.badge>
                @endif
                <span class="flex items-center gap-1.5 text-xs text-muted-foreground">
                    <x-lucide-calendar class="size-3.5" />
                    {{ $artikel->published_at?->translatedFormat('l, d F Y') }}
                </span>
            </div>

            <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl">{{ $artikel->judul }}</h1>

            @if ($artikel->ringkasan)
                <p class="mt-4 text-lg leading-relaxed text-muted-foreground">{{ $artikel->ringkasan }}</p>
            @endif
        </header>

        {{-- Gambar utama --}}
        @if ($artikel->gambar)
            <figure class="mt-8 overflow-hidden rounded-2xl border">
                <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full object-cover">
            </figure>
        @endif

        {{-- Isi --}}
        <div class="mt-8 flex flex-col gap-4">
            @foreach (preg_split('/\n(?:\s*\n)+/', trim($artikel->isi)) as $paragraf)
                <p class="whitespace-pre-line leading-relaxed text-foreground/90">{{ $paragraf }}</p>
            @endforeach
        </div>

        <x-ui.separator class="my-10" />

        {{-- Artikel lainnya --}}
        @if ($lainnya->isNotEmpty())
            <h2 class="mb-6 text-xl font-bold tracking-tight">Artikel lainnya</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach ($lainnya as $l)
                    <a href="{{ route('artikel.detail', $l->slug) }}" class="group">
                        <x-ui.card class="h-full transition-shadow group-hover:shadow-md">
                            <x-ui.card-header>
                                @if ($l->kategori)
                                    <x-ui.badge variant="outline" class="mb-2">{{ $l->kategori }}</x-ui.badge>
                                @endif
                                <x-ui.card-title class="text-sm leading-snug">{{ $l->judul }}</x-ui.card-title>
                            </x-ui.card-header>
                            <x-ui.card-content>
                                <span class="text-xs text-muted-foreground">{{ $l->published_at?->translatedFormat('d M Y') }}</span>
                            </x-ui.card-content>
                        </x-ui.card>
                    </a>
                @endforeach
            </div>
        @endif
    </article>
@endsection
