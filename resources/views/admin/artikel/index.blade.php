@extends('layouts.admin')

@section('title', 'Artikel')
@section('judulHalaman', 'Artikel')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Daftar Artikel</h2>
            <p class="text-sm text-muted-foreground">Kelola berita & artikel website.</p>
        </div>
        <a href="{{ route('admin.artikel.create') }}">
            <x-ui.button>
                <x-lucide-plus class="size-4" />
                Tambah Artikel
            </x-ui.button>
        </a>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head class="w-16">Gambar</x-ui.table-head>
                        <x-ui.table-head>Judul</x-ui.table-head>
                        <x-ui.table-head>Kategori</x-ui.table-head>
                        <x-ui.table-head>Status</x-ui.table-head>
                        <x-ui.table-head>Tanggal</x-ui.table-head>
                        <x-ui.table-head class="text-right">Aksi</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @forelse ($data as $a)
                        <x-ui.table-row>
                            <x-ui.table-cell>
                                @if ($a->gambar)
                                    <img src="{{ asset($a->gambar) }}" alt="{{ $a->judul }}"
                                         class="size-12 rounded-md border object-cover">
                                @else
                                    <span class="flex size-12 items-center justify-center rounded-md border bg-muted text-muted-foreground">
                                        <x-lucide-newspaper class="size-4" />
                                    </span>
                                @endif
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <p class="max-w-64 truncate font-medium">{{ $a->judul }}</p>
                            </x-ui.table-cell>
                            <x-ui.table-cell>{{ $a->kategori ?? '—' }}</x-ui.table-cell>
                            <x-ui.table-cell>
                                @if ($a->status === 'publikasi')
                                    <x-ui.badge variant="secondary">Publikasi</x-ui.badge>
                                @else
                                    <x-ui.badge variant="outline">Draft</x-ui.badge>
                                @endif
                            </x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap text-muted-foreground">
                                {{ $a->published_at?->translatedFormat('d M Y') ?? '—' }}
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <div class="flex items-center justify-end gap-1.5">
                                    @if ($a->status === 'publikasi')
                                        <a href="{{ route('artikel.detail', $a->slug) }}" target="_blank"
                                           aria-label="Lihat di website">
                                            <x-ui.button variant="ghost" size="icon-sm">
                                                <x-lucide-eye class="size-4" />
                                            </x-ui.button>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.artikel.edit', $a) }}" aria-label="Edit">
                                        <x-ui.button variant="ghost" size="icon-sm">
                                            <x-lucide-pencil class="size-4" />
                                        </x-ui.button>
                                    </a>
                                    <form method="POST" action="{{ route('admin.artikel.destroy', $a) }}"
                                          onsubmit="return confirm('Hapus artikel ini?')">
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
                                Belum ada artikel. Klik "Tambah Artikel" untuk membuat yang pertama.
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
