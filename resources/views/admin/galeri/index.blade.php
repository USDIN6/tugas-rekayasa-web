@extends('layouts.admin')

@section('title', 'Galeri')
@section('judulHalaman', 'Galeri')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Daftar Galeri</h2>
            <p class="text-sm text-muted-foreground">Foto dokumentasi kegiatan servis.</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}">
            <x-ui.button>
                <x-lucide-plus class="size-4" />
                Tambah Foto
            </x-ui.button>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($data as $g)
            <x-ui.card class="overflow-hidden">
                <div class="aspect-square w-full overflow-hidden bg-muted">
                    <img src="{{ asset($g->gambar) }}" alt="{{ $g->judul }}" class="size-full object-cover">
                </div>
                <x-ui.card-content class="flex flex-col gap-3 pt-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="truncate text-sm font-semibold">{{ $g->judul }}</p>
                            <x-ui.badge variant="outline">{{ $g->kategori }}</x-ui.badge>
                        </div>
                        @if ($g->keterangan)
                            <p class="mt-1 line-clamp-2 text-xs text-muted-foreground">{{ $g->keterangan }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('admin.galeri.edit', $g) }}" class="flex-1">
                            <x-ui.button variant="outline" size="sm" class="w-full">
                                <x-lucide-pencil class="size-3.5" />
                                Edit
                            </x-ui.button>
                        </a>
                        <form method="POST" action="{{ route('admin.galeri.destroy', $g) }}"
                              onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <x-ui.button variant="ghost" size="icon-sm" class="text-destructive hover:text-destructive" aria-label="Hapus">
                                <x-lucide-trash-2 class="size-4" />
                            </x-ui.button>
                        </form>
                    </div>
                </x-ui.card-content>
            </x-ui.card>
        @empty
            <div class="col-span-full py-10 text-center text-muted-foreground">
                Belum ada foto galeri.
            </div>
        @endforelse
    </div>

    @if ($data->hasPages())
        <div class="mt-6">
            {{ $data->links() }}
        </div>
    @endif
@endsection
