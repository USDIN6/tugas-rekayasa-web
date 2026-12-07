@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('judulHalaman', 'Pesan Kontak — Detail')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('admin.pesan.index') }}">
                <x-ui.button variant="ghost" size="icon" aria-label="Kembali">
                    <x-lucide-arrow-left class="size-4" />
                </x-ui.button>
            </a>
            <h2 class="text-xl font-bold tracking-tight">Pesan dari {{ $pesan->nama }}</h2>
        </div>

        <x-ui.card>
            <x-ui.card-header>
                <div class="flex items-center justify-between gap-3">
                    <x-ui.card-title class="text-base">{{ $pesan->perangkat ?: 'Tanpa perangkat' }}</x-ui.card-title>
                    @if ($pesan->status === 'baru')
                        <x-ui.badge>Baru</x-ui.badge>
                    @elseif ($pesan->status === 'selesai')
                        <x-ui.badge variant="secondary">Selesai</x-ui.badge>
                    @else
                        <x-ui.badge variant="outline">Dibaca</x-ui.badge>
                    @endif
                </div>
                <x-ui.card-description>
                    {{ $pesan->created_at->translatedFormat('l, d F Y — H:i') }}
                </x-ui.card-description>
            </x-ui.card-header>

            <x-ui.card-content class="flex flex-col gap-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Email</p>
                        <p class="mt-1 text-sm">{{ $pesan->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Telepon</p>
                        <p class="mt-1 text-sm">{{ $pesan->telepon ?? '—' }}</p>
                    </div>
                </div>

                <x-ui.separator />

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Isi Pesan</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed">{{ $pesan->pesan }}</p>
                </div>

                <x-ui.separator />

                <form method="POST" action="{{ route('admin.pesan.status', $pesan) }}"
                      class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PATCH')

                    <label for="status" class="text-sm font-medium">Ubah status:</label>
                    <select id="status" name="status"
                            class="h-9 rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
                        <option value="baru"    @selected($pesan->status === 'baru')>Baru</option>
                        <option value="dibaca"  @selected($pesan->status === 'dibaca')>Dibaca</option>
                        <option value="selesai" @selected($pesan->status === 'selesai')>Selesai</option>
                    </select>

                    <x-ui.button type="submit" size="sm" variant="outline">
                        <x-lucide-save class="size-3.5" />
                        Simpan
                    </x-ui.button>
                </form>
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
