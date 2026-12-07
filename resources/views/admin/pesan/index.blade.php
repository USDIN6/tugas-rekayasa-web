@extends('layouts.admin')

@section('title', 'Pesan')
@section('judulHalaman', 'Pesan Kontak')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold tracking-tight">Pesan dari Form Kontak</h2>
        <p class="text-sm text-muted-foreground">Kelola pesan yang masuk dari halaman kontak.</p>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-row>
                        <x-ui.table-head>Nama</x-ui.table-head>
                        <x-ui.table-head>Perangkat</x-ui.table-head>
                        <x-ui.table-head>Pesan</x-ui.table-head>
                        <x-ui.table-head>Status</x-ui.table-head>
                        <x-ui.table-head>Waktu</x-ui.table-head>
                        <x-ui.table-head class="text-right">Aksi</x-ui.table-head>
                    </x-ui.table-row>
                </x-ui.table-header>
                <x-ui.table-body>
                    @forelse ($data as $p)
                        <x-ui.table-row>
                            <x-ui.table-cell>
                                <p class="font-medium">{{ $p->nama }}</p>
                                <p class="text-xs text-muted-foreground">{{ $p->email }}</p>
                            </x-ui.table-cell>
                            <x-ui.table-cell>{{ $p->perangkat ?? '—' }}</x-ui.table-cell>
                            <x-ui.table-cell>
                                <p class="max-w-64 truncate text-muted-foreground">{{ $p->pesan }}</p>
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                @if ($p->status === 'baru')
                                    <x-ui.badge>Baru</x-ui.badge>
                                @elseif ($p->status === 'selesai')
                                    <x-ui.badge variant="secondary">Selesai</x-ui.badge>
                                @else
                                    <x-ui.badge variant="outline">Dibaca</x-ui.badge>
                                @endif
                            </x-ui.table-cell>
                            <x-ui.table-cell class="whitespace-nowrap text-muted-foreground">
                                {{ $p->created_at->translatedFormat('d M Y, H:i') }}
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.pesan.show', $p) }}" aria-label="Lihat">
                                        <x-ui.button variant="ghost" size="icon-sm">
                                            <x-lucide-eye class="size-4" />
                                        </x-ui.button>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pesan.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus pesan ini?')">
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
                                Belum ada pesan masuk.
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
