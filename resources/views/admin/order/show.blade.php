@extends('layouts.admin')

@section('title', 'Detail Order')
@section('judulHalaman', 'Detail Order')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">
                Order <span class="font-mono text-base text-muted-foreground">{{ $order->kode }}</span>
            </h2>
            <p class="text-sm text-muted-foreground">
                Dibuat {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>
        <div class="flex items-center gap-2">
            @include('admin.order._status', ['o' => $order])
            <a href="{{ route('admin.order.edit', $order) }}">
                <x-ui.button variant="outline" size="sm">
                    <x-lucide-pencil class="size-4" />
                    Edit
                </x-ui.button>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Data order --}}
        <x-ui.card class="lg:col-span-2">
            <x-ui.card-header>
                <x-ui.card-title>Data Order</x-ui.card-title>
            </x-ui.card-header>
            <x-ui.card-content class="flex flex-col gap-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Pelanggan</p>
                        <p class="font-medium">{{ $order->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Kontak</p>
                        <p class="font-medium">{{ $order->email }}</p>
                        <p class="text-sm text-muted-foreground">{{ $order->telepon }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Perangkat</p>
                        <p class="font-medium">{{ $order->perangkat }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Layanan</p>
                        <p class="font-medium">{{ $order->layanan->nama ?? '—' }}</p>
                        <p class="text-sm font-semibold text-primary">{{ $order->harga_rupiah }}</p>
                    </div>
                </div>

                @if ($order->keluhan)
                    <div>
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Keluhan Pelanggan</p>
                        <p class="text-sm leading-relaxed">{{ $order->keluhan }}</p>
                    </div>
                @endif

                @if ($order->catatan_admin)
                    <div class="rounded-lg border bg-muted/30 p-3">
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">Catatan Admin</p>
                        <p class="text-sm leading-relaxed">{{ $order->catatan_admin }}</p>
                    </div>
                @endif

                @if ($order->tanggal_selesai)
                    <p class="flex items-center gap-1.5 text-sm text-emerald-700 dark:text-emerald-400">
                        <x-lucide-circle-check class="size-4" />
                        Selesai dikerjakan {{ $order->tanggal_selesai->translatedFormat('d F Y, H:i') }}
                    </p>
                @endif
            </x-ui.card-content>
        </x-ui.card>

        {{-- Ubah status --}}
        <x-ui.card>
            <x-ui.card-header>
                <x-ui.card-title>Ubah Status</x-ui.card-title>
                <x-ui.card-description>
                    Status "Selesai" otomatis masuk ke laporan transaksi & omzet.
                </x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content class="flex flex-col gap-2">
                @foreach (\App\Models\Order::STATUS as $s)
                    <form method="POST" action="{{ route('admin.order.status', $order) }}">
                        @csrf
                        <input type="hidden" name="status" value="{{ $s }}">
                        <x-ui.button type="submit"
                                     variant="{{ $order->status === $s ? 'default' : 'outline' }}"
                                     class="w-full justify-start">
                            @if ($order->status === $s)
                                <x-lucide-circle-check class="size-4" />
                            @endif
                            {{ ucfirst($s) }}
                        </x-ui.button>
                    </form>
                @endforeach
            </x-ui.card-content>
        </x-ui.card>

    </div>
@endsection
