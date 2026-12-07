@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('judulHalaman', 'Galeri — Edit')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('admin.galeri.index') }}">
                <x-ui.button variant="ghost" size="icon" aria-label="Kembali">
                    <x-lucide-arrow-left class="size-4" />
                </x-ui.button>
            </a>
            <h2 class="truncate text-xl font-bold tracking-tight">Edit: {{ $galeri->judul }}</h2>
        </div>

        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('admin.galeri.update', $galeri) }}" enctype="multipart/form-data"
                      class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="judul">Judul Foto <span class="text-destructive">*</span></x-ui.label>
                        <x-ui.input id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}"
                                    aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}" />
                        @error('judul') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="kategori">Kategori <span class="text-destructive">*</span></x-ui.label>
                        <select id="kategori" name="kategori"
                                class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 @error('kategori') border-destructive @enderror">
                            <option value="Cleaning"  @selected(old('kategori', $galeri->kategori) === 'Cleaning')>Cleaning</option>
                            <option value="Hardware"  @selected(old('kategori', $galeri->kategori) === 'Hardware')>Hardware</option>
                            <option value="Software"  @selected(old('kategori', $galeri->kategori) === 'Software')>Software</option>
                        </select>
                        @error('kategori') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="keterangan">Keterangan</x-ui.label>
                        <x-ui.textarea id="keterangan" name="keterangan" rows="2">{{ old('keterangan', $galeri->keterangan) }}</x-ui.textarea>
                        @error('keterangan') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="gambar">Ganti foto (opsional, maks 2 MB)</x-ui.label>
                        <img src="{{ asset($galeri->gambar) }}" alt="Foto saat ini"
                             class="h-40 w-40 rounded-md border object-cover">
                        <x-ui.input id="gambar" type="file" name="gambar" accept="image/*"
                                    aria-invalid="{{ $errors->has('gambar') ? 'true' : 'false' }}" />
                        @error('gambar') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 border-t pt-5">
                        <x-ui.button type="submit">
                            <x-lucide-save class="size-4" />
                            Perbarui Foto
                        </x-ui.button>
                        <a href="{{ route('admin.galeri.index') }}">
                            <x-ui.button variant="ghost" is="a">Batal</x-ui.button>
                        </a>
                    </div>
                </form>
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
