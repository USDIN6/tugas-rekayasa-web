@extends('layouts.app')

@section('title', 'Kontak — Fuadi Tech Care')
@section('description', 'Hubungi Fuadi Tech Care untuk konsultasi gratis perawatan laptop dan smartphone. WhatsApp, email, atau kirim pesan langsung lewat form.')

@section('content')

    {{-- ══════════════════════════════════════════════════════════
         HEADER HALAMAN
    ══════════════════════════════════════════════════════════ --}}


            <div class="text-center">
                <x-ui.badge variant="outline" class="mb-4">Hubungi Kami</x-ui.badge>
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Ada yang bisa kami bantu?</h1>
                <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                    Konsultasi gratis, tanpa paksaan. Ceritakan keluhan perangkatmu,
                    kami bantu diagnosa dan kasih estimasi biaya.
                </p>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         NOTIFIKASI SUKSES (flash message)
    ══════════════════════════════════════════════════════════ --}}
    @if (session('sukses'))
        <div class="mx-auto max-w-6xl px-6 pt-8">
            <x-ui.alert class="border-emerald-500/30 bg-emerald-500/5 text-emerald-700 dark:text-emerald-400">
                <x-lucide-circle-check class="size-4" />
                <x-ui.alert-title>Pesan terkirim!</x-ui.alert-title>
                <x-ui.alert-description>{{ session('sukses') }}</x-ui.alert-description>
            </x-ui.alert>
        </div>
    @endif

    <section class="mx-auto max-w-6xl px-6 py-12">

        {{-- ══════════ KARTU KONTAK CEPAT ══════════ --}}
        @php
            $kanalKontak = [
                [
                    'icon'  => 'message-circle',
                    'judul' => 'WhatsApp',
                    'isi'   => '0851-7171-8105',
                    'ket'   => 'Respon tercepat, rata-rata < 15 menit',
                    'cta'   => 'Chat sekarang',
                    'link'  => 'https://wa.me/6285171718105',
                ],
                [
                    'icon'  => 'phone',
                    'judul' => 'Telepon',
                    'isi'   => '0851-7171-8105',
                    'ket'   => 'Senin – Sabtu, 09.00 – 20.00 WIB',
                    'cta'   => 'Telepon',
                    'link'  => 'tel:+6285171718105',
                ],
                [
                    'icon'  => 'mail',
                    'judul' => 'Email',
                    'isi'   => 'fuaditechcare@gmail.com',
                    'ket'   => 'Untuk kerja sama & pertanyaan detail',
                    'cta'   => 'Kirim email',
                    'link'  => 'mailto:fuaditechcare@gmail.com',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ($kanalKontak as $k)
                <x-ui.card class="group h-full transition-shadow hover:shadow-lg">
                    <x-ui.card-header>
                        <span class="mb-2 flex size-11 items-center justify-center rounded-xl bg-primary/10 text-primary transition-transform group-hover:scale-105">
                            <x-dynamic-component :component="'lucide-' . $k['icon']" class="size-5" />
                        </span>
                        <x-ui.card-title>{{ $k['judul'] }}</x-ui.card-title>
                        <x-ui.card-description class="font-medium text-foreground">{{ $k['isi'] }}</x-ui.card-description>
                    </x-ui.card-header>

                    <x-ui.card-content class="mt-auto">
                        <p class="mb-4 flex items-start gap-2 text-xs text-muted-foreground">
                            <x-lucide-info class="mt-0.5 size-3.5 shrink-0" />
                            {{ $k['ket'] }}
                        </p>
                        <a href="{{ $k['link'] }}" target="_blank" rel="noopener" class="block">
                            <x-ui.button variant="outline" size="sm" class="w-full">
                                {{ $k['cta'] }}
                                <x-lucide-arrow-right class="size-4" />
                            </x-ui.button>
                        </a>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>

        {{-- ══════════════════════════════════════════════════════════
             FORM + INFO LOKASI
        ══════════════════════════════════════════════════════════ --}}
        <div class="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-5">

            {{-- ── KIRI: FORM ── --}}
            <div class="lg:col-span-3">
                <x-ui.card>
                    <x-ui.card-header class="border-b">
                        <x-ui.card-title class="flex items-center gap-2">
                            <x-lucide-send class="size-4 text-primary" />
                            Kirim Pesan
                        </x-ui.card-title>
                        <x-ui.card-description>
                            Isi form di bawah, kami balas lewat email atau WhatsApp yang kamu cantumkan.
                        </x-ui.card-description>
                    </x-ui.card-header>

                    <x-ui.card-content class="pt-6">
                        <form method="POST" action="{{ route('kontak.kirim') }}" class="flex flex-col gap-5">
                            @csrf

                            {{-- Nama + Email --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="flex flex-col gap-2">
                                    <x-ui.label for="nama">
                                        Nama Lengkap
                                        <span class="text-destructive">*</span>
                                    </x-ui.label>
                                    <x-ui.input id="nama" name="nama" type="text"
                                                value="{{ old('nama') }}"
                                                placeholder="Misal: Rizky Pratama"
                                                :aria-invalid="$errors->has('nama') ? 'true' : null" />
                                    @error('nama')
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
                                        <span class="text-xs font-normal text-muted-foreground">(opsional)</span>
                                    </x-ui.label>
                                    <x-ui.input id="telepon" name="telepon" type="tel"
                                                value="{{ old('telepon') }}"
                                                placeholder="08xx xxxx xxxx" />
                                </div>

                                <div class="flex flex-col gap-2">
                                    <x-ui.label for="perangkat">
                                        Perangkat
                                        <span class="text-xs font-normal text-muted-foreground">(opsional)</span>
                                    </x-ui.label>
                                    <x-ui.input id="perangkat" name="perangkat" type="text"
                                                value="{{ old('perangkat') }}"
                                                placeholder="Misal: Laptop Asus X441" />
                                </div>
                            </div>

                            {{-- Pesan --}}
                            <div class="flex flex-col gap-2">
                                <x-ui.label for="pesan">
                                    Keluhan / Pesan
                                    <span class="text-destructive">*</span>
                                </x-ui.label>
                                <x-ui.textarea id="pesan" name="pesan" rows="5"
                                               placeholder="Ceritakan keluhan perangkatmu... misal: laptop cepat panas dan kipas berisik."
                                               :aria-invalid="$errors->has('pesan') ? 'true' : null">{{ old('pesan') }}</x-ui.textarea>
                                @error('pesan')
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
                                    Data kamu aman &amp; tidak dibagikan ke pihak lain.
                                </p>
                                <x-ui.button type="submit" class="w-full sm:w-auto">
                                    <x-lucide-send class="size-4" />
                                    Kirim Pesan
                                </x-ui.button>
                            </div>

                        </form>
                    </x-ui.card-content>
                </x-ui.card>
            </div>

            {{-- ── KANAN: INFO LOKASI ── --}}
            <div class="flex flex-col gap-6 lg:col-span-2">

                {{-- Alamat --}}
                <x-ui.card>
                    <x-ui.card-header>
                        <span class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <x-lucide-map-pin class="size-5" />
                        </span>
                        <x-ui.card-title>Lokasi Workshop</x-ui.card-title>
                        <x-ui.card-description>
                            Jl. Pean No. 1, Kota Tangerang, Banten, Indonesia, 15154
                        </x-ui.card-description>
                    </x-ui.card-header>
                    <x-ui.card-content>
                        <a href="https://maps.app.goo.gl/SNfntSFiysiXDNjq6" target="_blank" rel="noopener" class="block">
                            <x-ui.button variant="outline" size="sm" class="w-full">
                                <x-lucide-navigation class="size-4" />
                                Buka di Google Maps
                            </x-ui.button>
                        </a>
                    </x-ui.card-content>
                </x-ui.card>

                {{-- Jam Buka --}}
                @php
                    $jamBuka = [
                        ['hari' => 'Senin – Jumat', 'jam' => '09.00 – 20.00', 'buka' => true],
                        ['hari' => 'Sabtu',         'jam' => '09.00 – 17.00', 'buka' => true],
                        ['hari' => 'Minggu',        'jam' => 'Tutup',         'buka' => false],
                    ];
                @endphp

                <x-ui.card>
                    <x-ui.card-header>
                        <span class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <x-lucide-clock class="size-5" />
                        </span>
                        <x-ui.card-title>Jam Operasional</x-ui.card-title>
                    </x-ui.card-header>
                    <x-ui.card-content class="flex flex-col gap-3">
                        @foreach ($jamBuka as $j)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-muted-foreground">{{ $j['hari'] }}</span>
                                <x-ui.badge variant="{{ $j['buka'] ? 'secondary' : 'outline' }}"
                                            class="{{ $j['buka'] ? '' : 'text-muted-foreground' }}">
                                    {{ $j['jam'] }}
                                </x-ui.badge>
                            </div>
                        @endforeach

                        <x-ui.separator class="my-1" />

                        <p class="flex items-start gap-2 text-xs text-muted-foreground">
                            <x-lucide-triangle-alert class="mt-0.5 size-3.5 shrink-0" />
                            Di luar jam buka? Kirim pesan tetap kami balas keesokan harinya.
                        </p>
                    </x-ui.card-content>
                </x-ui.card>

            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════
             FAQ SINGKAT
        ══════════════════════════════════════════════════════════ --}}
        <div class="mt-16">
            <div class="mx-auto mb-10 max-w-2xl text-center">
                <x-ui.badge variant="outline" class="mb-4">FAQ</x-ui.badge>
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Pertanyaan yang sering muncul</h2>
            </div>

            @php
                $faq = [
                    ['t' => 'Apakah diagnosa dikenakan biaya?', 'j' => 'Tidak. Diagnosa gratis. Kamu hanya membayar jika setuju dengan estimasi yang kami berikan.'],
                    ['t' => 'Berapa lama pengerjaan?', 'j' => 'Perawatan ringan seperti cleaning biasanya selesai dalam 30–60 menit. Perbaikan berat menyesuaikan ketersediaan sparepart.'],
                    ['t' => 'Apakah ada garansi?', 'j' => 'Ada. Setiap layanan bergaransi hingga 30 hari untuk jasa pengerjaan.'],
                    ['t' => 'Bisa antar-jemput perangkat?', 'j' => 'Untuk area dalam kota, kami bisa atur penjemputan. Hubungi WhatsApp kami untuk mengatur jadwal.'],
                ];
            @endphp

            <div class="mx-auto grid max-w-4xl grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($faq as $f)
                    <x-ui.card class="h-full">
                        <x-ui.card-header>
                            <x-ui.card-title class="flex items-start gap-2 text-base leading-snug">
                                <x-lucide-circle-alert class="mt-0.5 size-4 shrink-0 text-primary" />
                                {{ $f['t'] }}
                            </x-ui.card-title>
                        </x-ui.card-header>
                        <x-ui.card-content>
                            <p class="text-sm leading-relaxed text-muted-foreground">{{ $f['j'] }}</p>
                        </x-ui.card-content>
                    </x-ui.card>
                @endforeach
            </div>
        </div>

    </section>
@endsection
