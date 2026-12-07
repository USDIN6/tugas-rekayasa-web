@extends('layouts.admin')

@section('title', 'Order')
@section('judulHalaman', 'Order & Transaksi')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Daftar Order</h2>
            <p class="text-sm text-muted-foreground">Kelola order yang masuk dari form order online.</p>
        </div>
        <a href="{{ route('admin.order.create') }}">
            <x-ui.button>
                <x-lucide-plus class="size-4" />
                Tambah Order
            </x-ui.button>
        </a>
    </div>

    {{-- Filter status --}}
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @php
            $filter = [
                ''            => 'Semua',
                'menunggu'    => 'Menunggu',
                'diproses'    => 'Diproses',
                'selesai'     => 'Selesai',
                'dibatalkan'  => 'Dibatalkan',
            ];
        @endphp
        @foreach ($filter as $nilai => $label)
            <a href="{{ $nilai === '' ? route('admin.order.index') : route('admin.order.index', ['status' => $nilai]) }}">
                <x-ui.badge variant="{{ ($status ?? '') === $nilai ? 'default' : 'outline' }}" class="px-3 py-1 text-xs">
                    {{ $label }}{{ $nilai !== '' && isset($jumlahPerStatus[$nilai]) ? ' (' . $jumlahPerStatus[$nilai] . ')' : '' }}
                </x-ui.badge>
            </a>
        @endforeach
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head>Kode</x-ui.table-head>
                        <x-ui.table-head>Pelanggan</x-ui.table-head>
                        <x-ui.table-head>Layanan</x-ui.table-head>
                        <x-ui.table-head>Harga</x-ui.table-head>
                        <x-ui.table-head>Status</x-ui.table-head>
                        <x-ui.table-head>Waktu</x-ui.table-head>
                        <x-ui.table-head class="text-right">Aksi</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @forelse ($data as $o)
                        <x-ui.table-row>
                            <x-ui.table-cell class="whitespace-nowrap font-mono text-xs">{{ $o->kode }}</x-ui.table-cell>
                            <x-ui.table-cell>
                                <p class="font-medium">{{ $o->nama_pelanggan }}</p>
                                <p class="text-xs text-muted-foreground">{{ $o->perangkat }}</p>
                            </x-ui.table-cell>
                            <x-ui.table-cell>{{ $o->layanan->nama ?? '—' }}</x-ui.table-cell>
                            <x-ui.table-cell class="font-medium text-primary">{{ $o->harga_rupiah }}</x-ui.table-cell>
                            <x-ui.table-cell>
                                @include('admin.order._status', ['o' => $o])
                            </x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap text-muted-foreground">
                                {{ $o->created_at->translatedFormat('d M Y, H:i') }}
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.order.show', $o) }}" aria-label="Lihat">
                                        <x-ui.button variant="ghost" size="icon-sm">
                                            <x-lucide-eye class="size-4" />
                                        </x-ui.button>
                                    </a>
                                    <a href="{{ route('admin.order.edit', $o) }}" aria-label="Edit">
                                        <x-ui.button variant="ghost" size="icon-sm">
                                            <x-lucide-pencil class="size-4" />
                                        </x-ui.button>
                                    </a>
                                    <form method="POST" action="{{ route('admin.order.destroy', $o) }}"
                                          onsubmit="return confirm('Hapus order {{ $o->kode }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button variant="ghost" size="icon-sm" class="text-destructive hover:text-destructive" aria-label="Hapus">
                                            <x-lucide-trash-2 class="size-4" />
                                        </x-ui.button>
                                    </form>
                                </div>
                            </x-ui.table-cell>
                        </x-ui.table-row>
                    @empty
                        <x-ui.table-row>
                            <x-ui.table-cell colspan="7" class="py-10 text-center text-muted-foreground">
                                Belum ada order{{ ($status ?? '') !== '' ? ' dengan status ini' : '' }}.
                            </x-ui.table-cell>
                        </x-ui.table-row>
                    @endforelse
                </x-ui.table-body>
            </x-ui.table>
        </x-ui.card-content>
    </x-ui.card>

    @if ($data->hasPages())
        <div class="mt-6">
            {{ $data->links() }}
        </div>
    @endif
@endsection
