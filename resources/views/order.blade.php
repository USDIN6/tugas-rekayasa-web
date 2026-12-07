@extends('layouts.app')

@section('title', 'Order Layanan — Fuadi Tech Care')
@section('description', 'Pesan layanan perawatan laptop dan smartphone Fuadi Tech Care secara online. Isi form order, tim kami akan konfirmasi jadwal.')

@section('content')

    {{-- Header halaman --}}
    <section class="border-b bg-gradient-to-b from-muted/60 to-background">
        <div class="mx-auto max-w-6xl px-6 py-14 text-center">
            <x-ui.badge variant="outline" class="mb-4">Order Online</x-ui.badge>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Pesan Layanan</h1>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Pilih layanan, isi data dirimu, dan order langsung tercatat di sistem kami.
                Tim akan menghubungi untuk konfirmasi jadwal pengerjaan.
            </p>
        </div>
    </section>

    {{-- Notifikasi sukses --}}
    @if (session('sukses'))
        <div class="mx-auto max-w-3xl px-6 pt-8">
            <x-ui.alert class="border-emerald-500/30 bg-emerald-500/5 text-emerald-700 dark:text-emerald-400">
                <x-lucide-circle-check class="size-4" />
                <x-ui.alert-title>Order berhasil dikirim!</x-ui.alert-title>
                <x-ui.alert-description>{{ session('sukses') }}</x-ui.alert-description>
            </x-ui.alert>
        </div>
    @endif

    <section class="mx-auto max-w-3xl px-6 py-12">
        <x-ui.card>
            <x-ui.card-header class="border-b">
                <x-ui.card-title class="flex items-center gap-2">
                    <x-lucide-clipboard-list class="size-4 text-primary" />
                    Form Order
                </x-ui.card-title>
                <x-ui.card-description>
                    Kolom bertanda <span class="text-destructive">*</span> wajib diisi.
                </x-ui.card-description>
            </x-ui.card-header>

            <x-ui.card-content class="pt-6">
                <form method="POST" action="{{ route('order.kirim') }}" class="flex flex-col gap-5">
                    @csrf

                    {{-- Nama + Email --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="nama_pelanggan">
                                Nama Lengkap
                                <span class="text-destructive">*</span>
                            </x-ui.label>
                            <x-ui.input id="nama_pelanggan" name="nama_pelanggan" type="text"
                                        value="{{ old('nama_pelanggan') }}"
                                        placeholder="Misal: Rizky Pratama"
                                        :aria-invalid="$errors->has('nama_pelanggan') ? 'true' : null" />
                            @error('nama_pelanggan')
                                <p class="flex items-center gap-1.5 text-xs text-destructive">
                                    <x-lucide-circle-alert class="size-3.5" />
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="email">
                                Email
                                <span class="text-destructive">*</span>
                            </x-ui.label>
                            <x-ui.input id="email" name="email" type="email"
                                        value="{{ old('email') }}"
                                        placeholder="nama@email.com"
                                        :aria-invalid="$errors->has('email') ? 'true' : null" />
                            @error('email')
                                <p class="flex items-center gap-1.5 text-xs text-destructive">
                                    <x-lucide-circle-alert class="size-3.5" />
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- Telepon + Perangkat --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <x-ui.label for="telepon">
                                No. WhatsApp
                                <span class="text-destructive">*</span>
                            </x-ui.label>
                            <x-ui.input id="telepon" name="telepon" type="tel"
                                        value="{{ old('telepon') }}"
                                        placeholder="08xx xxxx xxxx"
                                        :aria-invalid="$errors->has('telepon') ? 'true' : null" />
                            @error('telepon')
                                <p class="flex items-center gap-1.5 text-xs text-destructive">
                                    <x-lucide-circle-alert class="size-3.5" />
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="perangkat">
                                Perangkat
                                <span class="text-destructive">*</span>
                            </x-ui.label>
                            <x-ui.input id="perangkat" name="perangkat" type="text"
                                        value="{{ old('perangkat') }}"
                                        placeholder="Misal: Laptop Asus X441"
                                        :aria-invalid="$errors->has('perangkat') ? 'true' : null" />
                            @error('perangkat')
                                <p class="flex items-center gap-1.5 text-xs text-destructive">
                                    <x-lucide-circle-alert class="size-3.5" />
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- Pilih layanan --}}
                    <div class="flex flex-col gap-2">
                        <x-ui.label for="layanan_id">
                            Pilih Layanan
                            <span class="text-destructive">*</span>
                        </x-ui.label>
                        <select id="layanan_id" name="layanan_id"
                                class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 {{ $errors->has('layanan_id') ? 'border-destructive' : '' }}">
                            <option value="">— Pilih layanan —</option>
                            @foreach ($layanan as $l)
                                <option value="{{ $l->id }}" @selected((string) old('layanan_id') === (string) $l->id || (string) $layananTerpilih === (string) $l->id)>
                                    {{ $l->nama }} — {{ $l->harga_rupiah }}
                                </option>
                            @endforeach
                        </select>
                        @error('layanan_id')
                            <p class="flex items-center gap-1.5 text-xs text-destructive">
                                <x-lucide-circle-alert class="size-3.5" />
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="flex items-start gap-1.5 text-xs text-muted-foreground">
                            <x-lucide-info class="mt-0.5 size-3.5 shrink-0" />
                            Biaya sparepart (bila ada) dikonfirmasi terpisah sebelum pengerjaan.
                        </p>
                    </div>

                    {{-- Keluhan --}}
                    <div class="flex flex-col gap-2">
                        <x-ui.label for="keluhan">
                            Keluhan / Catatan
                            <span class="text-xs font-normal text-muted-foreground">(opsional)</span>
                        </x-ui.label>
                        <x-ui.textarea id="keluhan" name="keluhan" rows="4"
                                       placeholder="Ceritakan kondisi perangkat... misal: laptop cepat panas dan kipas berisik."
                                       :aria-invalid="$errors->has('keluhan') ? 'true' : null">{{ old('keluhan') }}</x-ui.textarea>
                        @error('keluhan')
                            <p class="flex items-center gap-1.5 text-xs text-destructive">
                                <x-lucide-circle-alert class="size-3.5" />
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
                        <p class="flex items-center gap-1.5 text-xs text-muted-foreground">
                            <x-lucide-shield-check class="size-3.5" />
                            Datamu aman &amp; hanya dipakai untuk keperluan order ini.
                        </p>
                        <x-ui.button type="submit" class="w-full sm:w-auto">
                            <x-lucide-send class="size-4" />
                            Kirim Order
                        </x-ui.button>
                    </div>

                </form>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Info alur order --}}
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            @php
                $alur = [
                    ['icon' => 'clipboard-list', 'judul' => '1. Kirim order',   'ket' => 'Isi form dan pilih layanan yang diinginkan.'],
                    ['icon' => 'phone-call',     'judul' => '2. Konfirmasi',    'ket' => 'Tim menghubungi via WhatsApp untuk jadwal & biaya.'],
                    ['icon' => 'circle-check',   'judul' => '3. Pengerjaan',    'ket' => 'Perangkat dikerjakan dan status order diperbarui.'],
                ];
            @endphp
            @foreach ($alur as $a)
                <x-ui.card class="h-full">
                    <x-ui.card-header>
                        <span class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <x-dynamic-component :component="'lucide-' . $a['icon']" class="size-5" />
                        </span>
                        <x-ui.card-title class="text-base">{{ $a['judul'] }}</x-ui.card-title>
                    </x-ui.card-header>
                    <x-ui.card-content>
                        <p class="text-sm text-muted-foreground">{{ $a['ket'] }}</p>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>
    </section>
@endsection
