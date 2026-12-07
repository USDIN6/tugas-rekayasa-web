@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('judulHalaman', 'Profil Perusahaan')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold tracking-tight">Profil Perusahaan</h2>
            <p class="text-sm text-muted-foreground">
                Data di sini tampil di footer & halaman website. Perubahan langsung terlihat.
            </p>
        </div>

        <x-ui.card>
            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data"
                      class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="nama">Nama Perusahaan <span class="text-destructive">*</span></x-ui.label>
                            <x-ui.input id="nama" name="nama" value="{{ old('nama', $profil->nama) }}"
                                        aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" />
                            @error('nama') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="tagline">Tagline</x-ui.label>
                            <x-ui.input id="tagline" name="tagline" value="{{ old('tagline', $profil->tagline) }}" />
                            @error('tagline') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="deskripsi">Deskripsi</x-ui.label>
                        <x-ui.textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $profil->deskripsi) }}</x-ui.textarea>
                        @error('deskripsi') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="alamat">Alamat</x-ui.label>
                        <x-ui.input id="alamat" name="alamat" value="{{ old('alamat', $profil->alamat) }}" />
                        @error('alamat') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="telepon">Telepon</x-ui.label>
                            <x-ui.input id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon) }}" />
                            @error('telepon') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="email">Email</x-ui.label>
                            <x-ui.input id="email" type="email" name="email" value="{{ old('email', $profil->email) }}"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
                            @error('email') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="whatsapp">WhatsApp (format 62xxx)</x-ui.label>
                            <x-ui.input id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profil->whatsapp) }}"
                                        placeholder="6285171718105"
                                        aria-invalid="{{ $errors->has('whatsapp') ? 'true' : 'false' }}" />
                            @error('whatsapp') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="instagram">URL Instagram</x-ui.label>
                            <x-ui.input id="instagram" name="instagram" value="{{ old('instagram', $profil->instagram) }}"
                                        placeholder="https://instagram.com/akunmu"
                                        aria-invalid="{{ $errors->has('instagram') ? 'true' : 'false' }}" />
                            @error('instagram') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="jam_operasional">Jam Operasional</x-ui.label>
                        <x-ui.input id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional) }}" />
                        @error('jam_operasional') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-ui.label for="logo">Logo (opsional, maks 2 MB)</x-ui.label>
                        @if ($profil->logo)
                            <img src="{{ asset($profil->logo) }}" alt="Logo saat ini" class="h-20 w-20 rounded-md border object-contain">
                        @endif
                        <x-ui.input id="logo" type="file" name="logo" accept="image/*"
                                    aria-invalid="{{ $errors->has('logo') ? 'true' : 'false' }}" />
                        @error('logo') <p class="text-xs font-medium text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 border-t pt-5">
                        <x-ui.button type="submit">
                            <x-lucide-save class="size-4" />
                            Simpan Profil
                        </x-ui.button>
                    </div>
                </form>
            </x-ui.card-content>
        </x-ui.card>
    </div>
@endsection
