@extends('layouts.app')

@section('title', 'Layanan — Fuadi Tech Care')
@section('description', 'Daftar lengkap layanan perawatan laptop dan smartphone: cleaning, ganti thermal paste, upgrade SSD/RAM, ganti layar, dan lainnya.')

@section('content')
    {{-- Header halaman --}}
    <section class="border-b bg-gradient-to-b from-muted/60 to-background">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <x-ui.badge variant="outline" class="mb-4">Katalog</x-ui.badge>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Daftar Layanan</h1>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Pilih layanan perawatan laptop &amp; smartphone yang kamu butuhkan.
                Semua harga sudah termasuk jasa teknisi.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-12">

        {{-- ══════════ FILTER: pencarian + kategori ══════════ --}}
        <form method="GET" action="{{ url('/layanan') }}" class="mb-10">
            <x-ui.card>
                <x-ui.card-content class="pt-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-end">

                        {{-- Pencarian --}}
                        <div class="flex-1">
                            <x-ui.label for="cari" class="mb-2">Cari layanan</x-ui.label>
                            <div class="relative">
                                <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                                <x-ui.input id="cari" name="cari" type="search"
                                            value="{{ $cari }}"
                                            placeholder="Misal: thermal paste, layar, SSD..."
                                            class="pl-9" />
                            </div>
                        </div>

                        {{-- Filter kategori --}}
                        <div class="lg:w-56">
                            <x-ui.label for="kategori" class="mb-2">Kategori</x-ui.label>
                            <select id="kategori" name="kategori"
                                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
                                <option value="">Semua kategori</option>
                                @foreach ($kategoriTersedia as $k)
                                    <option value="{{ $k }}" @selected($kategori === $k)>{{ ucfirst($k) }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center gap-2">
                            <x-ui.button type="submit">
                                <x-lucide-search class="size-4" />
                                Cari
                            </x-ui.button>
                            @if ($cari !== '' || $kategori !== '')
                                <a href="{{ url('/layanan') }}">
                                    <x-ui.button type="button" variant="ghost">
                                        <x-lucide-x class="size-4" />
                                        Reset
                                    </x-ui.button>
                                </a>
                            @endif
                        </div>

                    </div>
                </x-ui.card-content>
            </x-ui.card>
        </form>

        {{-- Ringkasan hasil --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-muted-foreground">
                Menampilkan <span class="font-semibold text-foreground">{{ $data->count() }}</span>
                dari {{ $totalSemua }} layanan
                @if ($kategori !== '')
                    · kategori <span class="font-medium text-foreground">{{ ucfirst($kategori) }}</span>
                @endif
                @if ($cari !== '')
                    · pencarian “<span class="font-medium text-foreground">{{ $cari }}</span>”
                @endif
            </p>
        </div>

        {{-- ══════════ DAFTAR LAYANAN ══════════ --}}
        @if ($data->count())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($data as $l)
                    <x-ui.card class="group flex flex-col overflow-hidden pt-0 transition-shadow hover:shadow-lg">

                        {{-- Gambar --}}
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-muted">
                            @if ($l->gambar)
                            <img src="{{ asset($l->gambar) }}"
                                 alt="Ilustrasi layanan {{ $l->nama }}"
                                 loading="lazy"
                                 class="size-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @else
                            <span class="flex size-full items-center justify-center bg-gradient-to-br from-primary/10 to-muted text-primary">
                                <x-dynamic-component :component="'lucide-' . $l->ikon" class="size-12" />
                            </span>
                            @endif
                            <div class="absolute left-3 top-3">
                                <x-ui.badge class="gap-1 shadow-sm">
                                    <x-dynamic-component :component="'lucide-' . $l->ikon" class="size-3" />
                                    {{ $l->kategori_label }}
                                </x-ui.badge>
                            </div>
                        </div>

                        {{-- Isi --}}
                        <x-ui.card-header>
                            <x-ui.card-title>{{ $l->nama }}</x-ui.card-title>
                            <x-ui.card-description>{{ $l->deskripsi }}</x-ui.card-description>
                        </x-ui.card-header>

                        <x-ui.card-content class="mt-auto">
                            <x-ui.separator class="mb-4" />
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wide text-muted-foreground">Mulai dari</p>
                                    <p class="font-bold text-primary">{{ $l->harga_rupiah }}</p>
                                </div>
                                <x-ui.badge variant="secondary" class="gap-1">
                                    <x-lucide-clock class="size-3" />
                                    {{ $l->durasi }}
                                </x-ui.badge>
                            </div>
                        </x-ui.card-content>

                        <x-ui.card-footer class="border-t pt-4">
                            <div class="flex w-full items-center gap-2">
                                <a href="{{ route('order', ['layanan' => $l->id]) }}" class="flex-1">
                                    <x-ui.button class="w-full" size="sm">
                                        <x-lucide-clipboard-list class="size-4" />
                                        Order
                                    </x-ui.button>
                                </a>
                                <a href="https://wa.me/6285171718105?text={{ urlencode('Halo, saya mau tanya soal layanan ' . $l->nama) }}" class="flex-1">
                                    <x-ui.button class="w-full" variant="outline" size="sm">
                                        <x-lucide-message-circle class="size-4" />
                                        Tanya
                                    </x-ui.button>
                                </a>
                            </div>
                        </x-ui.card-footer>

                    </x-ui.card>
                @endforeach
            </div>
        @else
            {{-- Empty state pakai komponen Empty --}}
            <x-ui.empty class="border">
                <x-ui.empty-header>
                    <x-ui.empty-media variant="icon">
                        <x-lucide-search-x class="size-6" />
                    </x-ui.empty-media>
                    <x-ui.empty-title>Layanan tidak ditemukan</x-ui.empty-title>
                    <x-ui.empty-description>
                        Coba kata kunci lain, atau reset filter untuk melihat semua layanan.
                    </x-ui.empty-description>
                </x-ui.empty-header>
                <x-ui.empty-content>
                    <a href="{{ url('/layanan') }}">
                        <x-ui.button variant="outline">
                            <x-lucide-refresh-cw class="size-4" />
                            Reset filter
                        </x-ui.button>
                    </a>
                </x-ui.empty-content>
            </x-ui.empty>
        @endif

        {{-- Catatan harga --}}
        <x-ui.alert class="mt-10">
            <x-lucide-info class="size-4" />
            <x-ui.alert-title>Catatan harga</x-ui.alert-title>
            <x-ui.alert-description>
                Harga di atas adalah estimasi jasa. Biaya sparepart menyesuaikan merk dan tipe perangkat —
                kami selalu konfirmasi dulu sebelum pengerjaan.
            </x-ui.alert-description>
        </x-ui.alert>

    </section>
@endsection
