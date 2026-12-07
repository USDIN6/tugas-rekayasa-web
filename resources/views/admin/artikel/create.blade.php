@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('judulHalaman', 'Artikel — Tambah')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('admin.artikel.index') }}">
                <x-ui.button variant="ghost" size="icon" aria-label="Kembali">
                    <x-lucide-arrow-left class="size-4" />
                </x-ui.button>
            </a>
            <h2 class="text-xl font-bold tracking-tight">Tambah Artikel Baru</h2>
        </div>

        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('admin.artikel.store') }}" enctype="multipart/form-data"
                      class="flex flex-col gap-5">
                    @csrf

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="judul">Judul <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.input id="judul" name="judul" value="{{ old('judul') }}"
                                    placeholder="mis. 5 Tanda Laptopmu Butuh Deep Clean"
                                    aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}" />
                        @error('judul') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="kategori">Kategori</x-ui.label>
                            <x-ui.input id="kategori" name="kategori" value="{{ old('kategori', 'Tips & Trik') }}"
                                        placeholder="mis. Tips & Trik" />
                            @error('kategori') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="status">Status <span class="text-destructive">*</span></x-ui.label>
                            <select id="status" name="status"
                                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 @error('status') border-destructive @enderror">
                                <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                                <option value="publikasi" @selected(old('status') === 'publikasi')>Publikasi</option>
                            </select>
                            @error('status') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="ringkasan">Ringkasan</x-ui.label>
                        <x-ui.textarea id="ringkasan" name="ringkasan" rows="2"
                                       placeholder="Ringkasan singkat yang tampil di daftar artikel">{{ old('ringkasan') }}</x-ui.textarea>
                        @error('ringkasan') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="isi">Isi Artikel <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.textarea id="isi" name="isi" rows="10"
                                       placeholder="Tulis isi artikel di sini…"
                                       aria-invalid="{{ $errors->has('isi') ? 'true' : 'false' }}">{{ old('isi') }}</x-ui.textarea>
                        @error('isi') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="gambar">Gambar (opsional, maks 2 MB)</x-ui.label>
                        <x-ui.input id="gambar" type="file" name="gambar" accept="image/*"
                                    aria-invalid="{{ $errors->has('gambar') ? 'true' : 'false' }}" />
                        @error('gambar') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 border-t pt-5">
                        <x-ui.button type="submit">
                            <x-lucide-save class="size-4" />
                            Simpan Artikel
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
