@extends('layouts.admin')

@section('title', 'Layanan')
@section('judulHalaman', 'Layanan')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Daftar Layanan</h2>
            <p class="text-sm text-muted-foreground">Kelola produk & layanan yang tampil di website.</p>
        </div>
        <a href="{{ route('admin.layanan.create') }}">
            <x-ui.button>
                <x-lucide-plus class="size-4" />
                Tambah Layanan
            </x-ui.button>
        </a>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head class="w-16">Gambar</x-ui.table-head>
                        <x-ui.table-head>Nama</x-ui.table-head>
                        <x-ui.table-head>Kategori</x-ui.table-head>
                        <x-ui.table-head>Harga</x-ui.table-head>
                        <x-ui.table-head>Durasi</x-ui.table-head>
                        <x-ui.table-head class="text-right">Aksi</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @forelse ($data as $l)
                        <x-ui.table-row>
                            <x-ui.table-cell>
                                @if ($l->gambar)
                                    <img src="{{ asset($l->gambar) }}" alt="{{ $l->nama }}"
                                         class="size-12 rounded-md border object-cover">
                                @else
                                    <span class="flex size-12 items-center justify-center rounded-md border bg-muted text-muted-foreground">
                                        <x-dynamic-component :component="'lucide-' . $l->ikon" class="size-4" />
                                    </span>
                                @endif
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <p class="max-w-56 truncate font-medium">{{ $l->nama }}</p>
                                <p class="max-w-56 truncate text-xs text-muted-foreground">{{ $l->deskripsi }}</p>
                            </x-ui.table-cell>
                            <x-ui.table-cell>{{ $l->kategori_label }}</x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap font-medium text-primary">{{ $l->harga_rupiah }}</x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap text-muted-foreground">{{ $l->durasi }}</x-ui.table-cell>
                            <x-ui.table-cell>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.layanan.edit', $l) }}" aria-label="Edit">
                                        <x-ui.button variant="ghost" size="icon-sm">
                                            <x-lucide-pencil class="size-4" />
                                        </x-ui.button>
                                    </a>
                                    <form method="POST" action="{{ route('admin.layanan.destroy', $l) }}"
                                          onsubmit="return confirm('Hapus layanan ini?')">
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
                            <x-ui.table-cell colspan="6" class="py-10 text-center text-muted-foreground">
                                Belum ada layanan.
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
