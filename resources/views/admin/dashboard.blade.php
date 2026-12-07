@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judulHalaman', 'Dashboard')

@section('content')
    {{-- Sapaan --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold tracking-tight">Ringkasan Sistem</h2>
        <p class="mt-1 text-sm text-muted-foreground">
            Kelola seluruh konten website Fuadi Tech Care dari sini.
        </p>
    </div>

    {{-- ══════════ RINGKASAN JUMLAH DATA ══════════ --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($ringkasan as $r)
            <a href="{{ route($r['route']) }}" class="group">
                <x-ui.card class="transition-shadow group-hover:shadow-lg">
                    <x-ui.card-content class="flex items-center gap-4 pt-6">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <x-dynamic-component :component="'lucide-' . $r['icon']" class="size-5.5" />
                        </span>
                        <div>
                            <p class="text-3xl font-bold tracking-tight">{{ $r['jumlah'] }}</p>
                            <p class="text-sm text-muted-foreground">{{ $r['label'] }}</p>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            </a>
        @endforeach
    </div>

    {{-- Peringatan pesan baru & order baru --}}
    @if ($orderBaru > 0)
        <x-ui.alert class="mt-6">
            <x-lucide-clipboard-list class="size-4" />
            <x-ui.alert-title>Ada {{ $orderBaru }} order baru menunggu konfirmasi</x-ui.alert-title>
            <x-ui.alert-description>
                <a href="{{ route('admin.order.index', ['status' => 'menunggu']) }}" class="font-medium underline underline-offset-4">
                    Buka halaman Order untuk memprosesnya.
                </a>
            </x-ui.alert-description>
        </x-ui.alert>
    @endif
    @if ($pesanBaru > 0)
        <x-ui.alert class="mt-6">
            <x-lucide-mail class="size-4" />
            <x-ui.alert-title>Ada {{ $pesanBaru }} pesan baru dari form kontak</x-ui.alert-title>
            <x-ui.alert-description>
                <a href="{{ route('admin.pesan.index') }}" class="font-medium underline underline-offset-4">
                    Buka halaman Pesan untuk meninjaunya.
                </a>
            </x-ui.alert-description>
        </x-ui.alert>
    @endif

    {{-- ══════════ MENU PENGELOLAAN SISTEM ══════════ --}}
    <div class="mt-10">
        <h3 class="mb-4 text-lg font-semibold tracking-tight">Menu Pengelolaan</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($ringkasan as $r)
                <x-ui.card class="transition-shadow hover:shadow-md">
                    <x-ui.card-header>
                        <div class="mb-2 flex items-center justify-between">
                            <span class="flex size-10 items-center justify-center rounded-lg bg-secondary text-secondary-foreground">
                                <x-dynamic-component :component="'lucide-' . $r['icon']" class="size-5" />
                            </span>
                            <x-ui.badge variant="secondary">{{ $r['jumlah'] }} data</x-ui.badge>
                        </div>
                        <x-ui.card-title class="text-base">Kelola {{ $r['label'] }}</x-ui.card-title>
                    </x-ui.card-header>
                    <x-ui.card-content>
                        <a href="{{ route($r['route']) }}">
                            <x-ui.button variant="outline" size="sm">
                                Buka menu
                                <x-lucide-arrow-right class="size-3.5" />
                            </x-ui.button>
                        </a>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach

            {{-- Laporan PDF --}}
            <x-ui.card class="transition-shadow hover:shadow-md">
                <x-ui.card-header>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="flex size-10 items-center justify-center rounded-lg bg-secondary text-secondary-foreground">
                            <x-lucide-file-text class="size-5" />
                        </span>
                    </div>
                    <x-ui.card-title class="text-base">Laporan PDF</x-ui.card-title>
                    <x-ui.card-description>Export laporan transaksi & layanan ke PDF.</x-ui.card-description>
                </x-ui.card-header>
                <x-ui.card-content>
                    <a href="{{ route('admin.laporan') }}">
                        <x-ui.button variant="outline" size="sm">
                            Buka laporan
                            <x-lucide-arrow-right class="size-3.5" />
                        </x-ui.button>
                    </a>
                </x-ui.card-content>
            </x-ui.card>
        </div>
    </div>

    {{-- ══════════ AKTIVITAS TERBARU ══════════ --}}
    <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card>
            <x-ui.card-header>
                <x-ui.card-title>Order Terbaru</x-ui.card-title>
                <x-ui.card-description>5 order terakhir yang masuk.</x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content class="flex flex-col gap-3">
                @forelse ($orderTerbaru as $o)
                    <a href="{{ route('admin.order.show', $o) }}"
                       class="flex items-center justify-between gap-3 rounded-lg border p-3 transition-colors hover:bg-accent">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $o->nama_pelanggan }} · {{ $o->layanan->nama ?? '—' }}</p>
                            <p class="truncate text-xs text-muted-foreground">{{ $o->kode }} · {{ $o->harga_rupiah }}</p>
                        </div>
                        @include('admin.order._status', ['o' => $o])
                    </a>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada order masuk.</p>
                @endforelse
            </x-ui.card-content>
        </x-ui.card>

        <x-ui.card>
            <x-ui.card-header>
                <x-ui.card-title>Pesan Terbaru</x-ui.card-title>
                <x-ui.card-description>5 pesan terakhir dari form kontak.</x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content class="flex flex-col gap-3">
                @forelse ($pesanTerbaru as $p)
                    <a href="{{ route('admin.pesan.show', $p) }}"
                       class="flex items-center justify-between gap-3 rounded-lg border p-3 transition-colors hover:bg-accent">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $p->nama }}</p>
                            <p class="truncate text-xs text-muted-foreground">{{ $p->pesan }}</p>
                        </div>
                        @if ($p->status === 'baru')
                            <x-ui.badge>Baru</x-ui.badge>
                        @elseif ($p->status === 'selesai')
                            <x-ui.badge variant="secondary">Selesai</x-ui.badge>
                        @else
                            <x-ui.badge variant="outline">Dibaca</x-ui.badge>
                        @endif
                    </a>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada pesan masuk.</p>
                @endforelse
            </x-ui.card-content>
        </x-ui.card>

        <x-ui.card>
            <x-ui.card-header>
                <x-ui.card-title>Artikel Terbaru</x-ui.card-title>
                <x-ui.card-description>5 artikel terakhir yang dibuat.</x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content class="flex flex-col gap-3">
                @forelse ($artikelTerbaru as $a)
                    <a href="{{ route('admin.artikel.edit', $a) }}"
                       class="flex items-center justify-between gap-3 rounded-lg border p-3 transition-colors hover:bg-accent">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $a->judul }}</p>
                            <p class="text-xs text-muted-foreground">{{ $a->created_at->translatedFormat('d M Y') }}</p>
                        </div>
                        @if ($a->status === 'publikasi')
                            <x-ui.badge variant="secondary">Publikasi</x-ui.badge>
                        @else
                            <x-ui.badge variant="outline">Draft</x-ui.badge>
                        @endif
                    </a>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada artikel.</p>
                @endforelse
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
