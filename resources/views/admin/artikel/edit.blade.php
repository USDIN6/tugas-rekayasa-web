@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('judulHalaman', 'Artikel — Edit')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('admin.artikel.index') }}">
                <x-ui.button variant="ghost" size="icon" aria-label="Kembali">
                    <x-lucide-arrow-left class="size-4" />
                </x-ui.button>
            </a>
            <h2 class="truncate text-xl font-bold tracking-tight">Edit: {{ $artikel->judul }}</h2>
        </div>

        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('admin.artikel.update', $artikel) }}" enctype="multipart/form-data"
                      class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="judul">Judul <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.input id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}"
                                    aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}" />
                        @error('judul') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="kategori">Kategori</x-ui.label>
                            <x-ui.input id="kategori" name="kategori" value="{{ old('kategori', $artikel->kategori) }}" />
                            @error('kategori') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="status">Status <span class="text-destructive">*</span></x-ui.label>
                            <select id="status" name="status"
                                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 @error('status') border-destructive @enderror">
                                <option value="draft" @selected(old('status', $artikel->status) === 'draft')>Draft</option>
                                <option value="publikasi" @selected(old('status', $artikel->status) === 'publikasi')>Publikasi</option>
                            </select>
                            @error('status') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="ringkasan">Ringkasan</x-ui.label>
                        <x-ui.textarea id="ringkasan" name="ringkasan" rows="2">{{ old('ringkasan', $artikel->ringkasan) }}</x-ui.textarea>
                        @error('ringkasan') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="isi">Isi Artikel <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.textarea id="isi" name="isi" rows="10"
                                       aria-invalid="{{ $errors->has('isi') ? 'true' : 'false' }}">{{ old('isi', $artikel->isi) }}</x-ui.textarea>
                        @error('isi') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="gambar">Ganti gambar (opsional, maks 2 MB)</x-ui.label>
                        @if ($artikel->gambar)
                            <img src="{{ asset($artikel->gambar) }}" alt="Gambar artikel saat ini"
                                 class="h-32 w-48 rounded-md border object-cover">
                        @endif
                        <x-ui.input id="gambar" type="file" name="gambar" accept="image/*"
                                    aria-invalid="{{ $errors->has('gambar') ? 'true' : 'false' }}" />
                        @error('gambar') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 border-t pt-5">
                        <x-ui.button type="submit">
                            <x-lucide-save class="size-4" />
                            Perbarui Artikel
                        </x-ui.button>
                        <a href="{{ route('admin.artikel.index') }}">
                            <x-ui.button variant="ghost" is="a">Batal</x-ui.button>
                        </a>
                    </div>
                </form>
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
