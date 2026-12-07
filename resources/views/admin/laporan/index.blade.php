@extends('layouts.admin')

@section('title', 'Laporan')
@section('judulHalaman', 'Laporan')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Laporan Transaksi & Layanan</h2>
            <p class="text-sm text-muted-foreground">
                Rekap order, omzet, dan katalog layanan — siap diekspor ke PDF.
            </p>
        </div>
        <a href="{{ route('admin.laporan.transaksi-pdf') }}" target="_blank">
            <x-ui.button>
                <x-lucide-file-down class="size-4" />
                Export PDF
            </x-ui.button>
        </a>
    </div>

    {{-- ══════════ RINGKASAN ══════════ --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <p class="text-xs uppercase tracking-wide text-muted-foreground">Total Transaksi</p>
                <p class="mt-1 text-3xl font-bold tracking-tight">{{ $ringkasan['total'] }}</p>
                <p class="text-xs text-muted-foreground">{{ $ringkasan['menunggu'] }} menunggu · {{ $ringkasan['diproses'] }} diproses</p>
            </x-ui.card-content>
        </x-ui.card>
        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <p class="text-xs uppercase tracking-wide text-muted-foreground">Omzet (Selesai)</p>
                <p class="mt-1 text-3xl font-bold tracking-tight text-primary">
                    Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}
                </p>
                <p class="text-xs text-muted-foreground">{{ $ringkasan['selesai'] }} order selesai</p>
            </x-ui.card-content>
        </x-ui.card>
        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <p class="text-xs uppercase tracking-wide text-muted-foreground">Potensi Omzet</p>
                <p class="mt-1 text-3xl font-bold tracking-tight">
                    Rp {{ number_format($ringkasan['potensi'], 0, ',', '.') }}
                </p>
                <p class="text-xs text-muted-foreground">dari order yang masih berjalan</p>
            </x-ui.card-content>
        </x-ui.card>
        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <p class="text-xs uppercase tracking-wide text-muted-foreground">Dibatalkan</p>
                <p class="mt-1 text-3xl font-bold tracking-tight text-muted-foreground">{{ $ringkasan['batal'] }}</p>
                <p class="text-xs text-muted-foreground">order dibatalkan</p>
            </x-ui.card-content>
        </x-ui.card>
    </div>

    {{-- ══════════ DAFTAR TRANSAKSI ══════════ --}}
    <div class="mt-8 mb-4 flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-lg font-semibold tracking-tight">Daftar Transaksi</h3>
        <div class="flex flex-wrap items-center gap-2">
            @php
                $filter = ['' => 'Semua', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
            @endphp
            @foreach ($filter as $nilai => $label)
                <a href="{{ $nilai === '' ? route('admin.laporan') : route('admin.laporan', ['status' => $nilai]) }}">
                    <x-ui.badge variant="{{ ($status ?? '') === $nilai ? 'default' : 'outline' }}" class="px-3 py-1 text-xs">
                        {{ $label }}
                    </x-ui.badge>
                </a>
            @endforeach
        </div>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head>Kode</x-ui.table-head>
                        <x-ui.table-head>Pelanggan</x-ui.table-head>
                        <x-ui.table-head>Layanan</x-ui.table-head>
                        <x-ui.table-head>Nominal</x-ui.table-head>
                        <x-ui.table-head>Status</x-ui.table-head>
                        <x-ui.table-head>Tanggal</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @forelse ($transaksi as $t)
                        <x-ui.table-row>
                            <x-ui.table-cell class="whitespace-nowrap font-mono text-xs">
                                <a href="{{ route('admin.order.show', $t) }}" class="hover:underline">{{ $t->kode }}</a>
                            </x-ui.table-cell>
                            <x-ui.table-cell class="font-medium">{{ $t->nama_pelanggan }}</x-ui.table-cell>
                            <x-ui.table-cell>{{ $t->layanan->nama ?? '—' }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium text-primary">{{ $t->harga_rupiah }}</x-ui.table-cell>
                            <x-ui.table-cell>@include('admin.order._status', ['o' => $t])</x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap text-muted-foreground">
                                {{ $t->created_at->translatedFormat('d M Y') }}
                            </x-ui.table-cell>
                        </x-ui.table-row>
                    @empty
                        <x-ui.table-row>
                            <x-ui.table-cell colspan="6" class="py-10 text-center text-muted-foreground">
                                Belum ada transaksi{{ ($status ?? '') !== '' ? ' dengan status ini' : '' }}.
                            </x-ui.table-cell>
                        </x-ui.table-row>
                    @endforelse
                </x-ui.table-body>
            </x-ui.table>
        </x-ui.card-content>
    </x-ui.card>

    @if ($transaksi->hasPages())
        <div class="mt-6">
            {{ $transaksi->links() }}
        </div>
    @endif

    {{-- ══════════ LAYANAN TERPOPULER ══════════ --}}
    @if ($perLayanan->isNotEmpty())
        <h3 class="mt-10 mb-4 text-lg font-semibold tracking-tight">Layanan Terpopuler</h3>
        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <x-ui.table>
                    <x-ui.table-header>
                        <x-ui.table-row>
                            <x-ui.table-head class="w-12">#</x-ui.table-head>
                            <x-ui.table-head>Layanan</x-ui.table-head>
                            <x-ui.table-head>Jumlah Order</x-ui.table-head>
                            <x-ui.table-head>Total Nilai</x-ui.table-head>
                        </x-ui.table-row>
                    </x-ui.table-header>
                    <x-ui.table-body>
                        @foreach ($perLayanan as $i => $p)
                            <x-ui.table-row>
                                <x-ui.table-cell class="text-muted-foreground">{{ $i + 1 }}</x-ui.table-cell>
                                <x-ui.table-cell class="font-medium">{{ $p->layanan->nama ?? '—' }}</x-ui.table-cell>
                                <x-ui.table-cell>{{ $p->jumlah_order }} order</x-ui.table-cell>
                                <x-ui.table-cell class="font-medium text-primary">
                                    Rp {{ number_format((float) $p->total_nilai, 0, ',', '.') }}
                                </x-ui.table-cell>
                            </x-ui.table-row>
                        @endforeach
                    </x-ui.table-body>
                </x-ui.table>
            </x-ui.card-content>
        </x-ui.card>
    @endif

    {{-- ══════════ KATALOG LAYANAN ══════════ --}}
    <h3 class="mt-10 mb-4 text-lg font-semibold tracking-tight">Katalog Layanan ({{ $layanan->count() }})</h3>
    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head class="w-12">#</x-ui.table-head>
                        <x-ui.table-head>Nama Layanan</x-ui.table-head>
                        <x-ui.table-head>Kategori</x-ui.table-head>
                        <x-ui.table-head>Harga</x-ui.table-head>
                        <x-ui.table-head>Durasi</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @foreach ($layanan as $l)
                        <x-ui.table-row>
                            <x-ui.table-cell class="text-muted-foreground">{{ $loop->iteration }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium">{{ $l->nama }}</x-ui.table-cell>
                            <x-ui.table-cell>{{ $l->kategori_label }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium text-primary">{{ $l->harga_rupiah }}</x-ui.table-cell>
                            <x-ui.table-cell class="text-muted-foreground">{{ $l->durasi }}</x-ui.table-cell>
                        </x-ui.table-row>
                    @endforeach
                </x-ui.table-body>
            </x-ui.table>
        </x-ui.card-content>
    </x-ui.card>
@endsection
