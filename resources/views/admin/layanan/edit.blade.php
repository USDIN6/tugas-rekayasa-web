@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('judulHalaman', 'Layanan — Edit')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('admin.layanan.index') }}">
                <x-ui.button variant="ghost" size="icon" aria-label="Kembali">
                    <x-lucide-arrow-left class="size-4" />
                </x-ui.button>
            </a>
            <h2 class="truncate text-xl font-bold tracking-tight">Edit: {{ $layanan->nama }}</h2>
        </div>

        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('admin.layanan.update', $layanan) }}" enctype="multipart/form-data"
                      class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="nama">Nama Layanan <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.input id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}"
                                    aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" />
                        @error('nama') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="deskripsi">Deskripsi <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.textarea id="deskripsi" name="deskripsi" rows="3"
                                       aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}">{{ old('deskripsi', $layanan->deskripsi) }}</x-ui.textarea>
                        @error('deskripsi') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="harga">Harga (Rp) <span class="text-destructive">*</span></x-ui.label>
                            <x-ui.input id="harga" type="number" name="harga" min="0" step="1000"
                                        value="{{ old('harga', $layanan->harga) }}"
                                        aria-invalid="{{ $errors->has('harga') ? 'true' : 'false' }}" />
                            @error('harga') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="durasi">Durasi <span class="text-destructive">*</span></x-ui.label>
                            <x-ui.input id="durasi" name="durasi" value="{{ old('durasi', $layanan->durasi) }}"
                                        aria-invalid="{{ $errors->has('durasi') ? 'true' : 'false' }}" />
                            @error('durasi') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="kategori">Kategori <span class="text-destructive">*</span></x-ui.label>
                            <select id="kategori" name="kategori"
                                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 @error('kategori') border-destructive @enderror">
                                <option value="hardware" @selected(old('kategori', $layanan->kategori) === 'hardware')>Hardware</option>
                                <option value="software" @selected(old('kategori', $layanan->kategori) === 'software')>Software</option>
                            </select>
                            @error('kategori') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="gambar">Ganti gambar (opsional, maks 2 MB)</x-ui.label>
                        @if ($layanan->gambar)
                            <img src="{{ asset($layanan->gambar) }}" alt="Gambar layanan saat ini"
                                 class="h-32 w-48 rounded-md border object-cover">
                        @endif
                        <x-ui.input id="gambar" type="file" name="gambar" accept="image/*"
                                    aria-invalid="{{ $errors->has('gambar') ? 'true' : 'false' }}" />
                        @error('gambar') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 border-t pt-5">
                        <x-ui.button type="submit">
                            <x-lucide-save class="size-4" />
                            Perbarui Layanan
                        </x-ui.button>
                        <a href="{{ route('admin.layanan.index') }}">
                            <x-ui.button variant="ghost" is="a">Batal</x-ui.button>
                        </a>
                    </div>
                </form>
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
