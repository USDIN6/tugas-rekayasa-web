@extends('layouts.admin')

@section('title', 'Laporan')
@section('judulHalaman', 'Laporan')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Laporan Data Layanan</h2>
            <p class="text-sm text-muted-foreground">
                Ringkasan {{ $data->count() }} layanan, siap diekspor ke PDF.
            </p>
        </div>
        <a href="{{ route('admin.laporan.layanan-pdf') }}" target="_blank">
            <x-ui.button>
                <x-lucide-file-down class="size-4" />
                Export PDF
            </x-ui.button>
        </a>
    </div>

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
                    @foreach ($data as $l)
                        <x-ui.table-row>
                            <x-ui.table-cell class="text-muted-foreground">{{ $loop->iteration }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium">{{ $l->nama }}</x-ui.table-cell>
                            <x-ui.table-cell>{{ $l->kategori_label }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium text-primary">{{ $l->harga_rupiah }}</x-ui.table-cell>
                            <x-ui.table-cell class="text-muted-foreground">{{ $l->durasi }}</x-ui.table-cell>
                        </x-ui.table-row>
                    @endforeach
                    {{-- Baris total --}}
                    <x-ui.table-row>
                        <x-ui.table-cell colspan="3" class="text-right font-semibold">Total Nilai Layanan</x-ui.table-cell>
                        <x-ui.table-cell colspan="2" class="font-bold text-primary">
                            Rp {{ number_format((float) $data->sum('harga'), 0, ',', '.') }}
                        </x-ui.table-cell>
                    </x-ui.table-row>
                </x-ui.table-body>
            </x-ui.table>
        </x-ui.card-content>
    </x-ui.card>
@endsection
