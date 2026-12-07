@extends('layouts.app')

@section('title', 'Beranda — Fuadi Tech Care')
@section('description', 'Jasa cleaning & perawatan laptop dan smartphone. Cepat, rapi, dan bergaransi. Konsultasi gratis!')

@section('content')

    {{-- ══════════════════════════════════════════════════════════
         HERO
    ══════════════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden border-b bg-gradient-to-b from-muted/60 via-background to-background">
        {{-- Hiasan latar --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -left-24 -top-24 size-72 rounded-full bg-primary/10 blur-3xl"></div>
            <div class="absolute -right-16 top-10 size-72 rounded-full bg-primary/5 blur-3xl"></div>
        </div>

        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:py-28">

            {{-- Kolom kiri: teks --}}
            <div class="text-center lg:text-left">
                <x-ui.badge variant="secondary" class="mb-5 gap-1.5 py-1">
                    <x-lucide-sparkles class="size-3" />
                    Dipercaya sejak 2019
                </x-ui.badge>

                <h1 class="text-4xl font-bold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
                    Laptop &amp; HP-mu
                    <span class="block text-primary">kembali seperti baru </span>
                </h1>

                <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-muted-foreground lg:mx-0">
                    Jasa cleaning &amp; perawatan laptop dan smartphone. Cepat, rapi, dan bergaransi yang dikerjakan teknisi berpengalaman dengan peralatan profesional.
                </p>

                <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row lg:justify-start">
                    <a href="{{ url('/layanan') }}" class="w-full sm:w-auto">
                        <x-ui.button size="lg" class="w-full sm:w-auto">
                            Lihat Layanan
                            <x-lucide-arrow-right class="size-4" />
                        </x-ui.button>
                    </a>
                    <a href="{{ url('/kontak') }}" class="w-full sm:w-auto">
                        <x-ui.button size="lg" variant="outline" class="w-full sm:w-auto">
                            <x-lucide-message-circle class="size-4" />
                            Konsultasi Gratis
                        </x-ui.button>
                    </a>
                </div>

                {{-- Bukti sosial singkat --}}
                <div class="mt-8 flex items-center justify-center gap-4 lg:justify-start">
                    <div class="flex -space-x-2">
                        @foreach (['A', 'B', 'C', 'D'] as $i => $inisial)
                            <span class="flex size-8 items-center justify-center rounded-full border-2 border-background bg-secondary text-xs font-semibold text-secondary-foreground">
                                {{ $inisial }}
                            </span>
                        @endforeach
                    </div>
                    <div class="text-left">
                        <div class="flex items-center gap-0.5 text-amber-500">
                            @for ($i = 1; $i <= 5; $i++)
                                <x-lucide-star class="size-3.5 fill-current" />
                            @endfor
                        </div>
                        <p class="text-xs text-muted-foreground">4.9 dari 500+ pelanggan</p>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: kartu visual --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <x-ui.card class="overflow-hidden shadow-xl">
                    <x-ui.card-header class="border-b">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex size-8 items-center justify-center rounded-md bg-primary/10 text-primary">
                                    <x-lucide-activity class="size-4" />
                                </span>
                                <x-ui.card-title class="text-sm">Status Perangkat</x-ui.card-title>
                            </div>
                            <x-ui.badge variant="secondary" class="gap-1 text-[10px]">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Selesai
                            </x-ui.badge>
                        </div>
                    </x-ui.card-header>

                    <x-ui.card-content class="flex flex-col gap-5 pt-6">
                        @php
                            $status = [
                                ['label' => 'Kebersihan',      'value' => 100, 'icon' => 'spray-can'],
                                ['label' => 'Suhu Processor',  'value' => 68,  'icon' => 'thermometer'],
                                ['label' => 'Kesehatan Baterai','value' => 92, 'icon' => 'battery-charging'],
                            ];
                        @endphp

                        @foreach ($status as $s)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="flex items-center gap-2 font-medium">
                                        <x-dynamic-component :component="'lucide-' . $s['icon']" class="size-3.5 text-muted-foreground" />
                                        {{ $s['label'] }}
                                    </span>
                                    <span class="font-semibold text-primary">{{ $s['value'] }}%</span>
                                </div>
                                <x-ui.progress :value="$s['value']" />
                            </div>
                        @endforeach
                    </x-ui.card-content>
                </x-ui.card>

                {{-- Kartu melayang kecil --}}
                <div class="absolute -bottom-5 -left-5 hidden rounded-xl border bg-background p-3 shadow-lg sm:flex sm:items-center sm:gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-600">
                        <x-lucide-shield-check class="size-4.5" />
                    </span>
                    <div>
                        <p class="text-xs font-semibold">Garansi 30 Hari</p>
                        <p class="text-[11px] text-muted-foreground">Uang kembali</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         BAR STATISTIK
    ══════════════════════════════════════════════════════════ --}}
    <section class="border-b bg-muted/30">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-6 py-10 lg:grid-cols-4">
            @php
                $statistik = [
                    ['angka' => '1.200+', 'label' => 'Perangkat Ditangani', 'icon' => 'laptop'],
                    ['angka' => '4.9/5',  'label' => 'Rating Pelanggan',    'icon' => 'star'],
                    ['angka' => '30 Hari','label' => 'Garansi Servis',      'icon' => 'shield-check'],
                    ['angka' => '< 24 Jam','label' => 'Rata-rata Pengerjaan','icon' => 'clock'],
                ];
            @endphp

            @foreach ($statistik as $s)
                <div class="flex items-center gap-3">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <x-dynamic-component :component="'lucide-' . $s['icon']" class="size-5" />
                    </span>
                    <div>
                        <p class="text-xl font-bold tracking-tight">{{ $s['angka'] }}</p>
                        <p class="text-xs text-muted-foreground">{{ $s['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         LAYANAN UNGGULAN (dari database)
    ══════════════════════════════════════════════════════════ --}}
    @if (isset($unggulan) && $unggulan->count())
        <section class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <x-ui.badge variant="outline" class="mb-4">Layanan Populer</x-ui.badge>
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Pilih layanan yang kamu butuhkan</h2>
                <p class="mt-4 text-muted-foreground">
                    Dari sekadar bersih-bersih sampai perbaikan berat, semuanya ditangani dengan teliti.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($unggulan as $l)
                    <x-ui.card class="group transition-shadow hover:shadow-lg">
                        <x-ui.card-header>
                            <span class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                <x-dynamic-component :component="'lucide-' . $l->ikon" class="size-5" />
                            </span>
                            <x-ui.card-title>{{ $l->nama }}</x-ui.card-title>
                            <x-ui.card-description>{{ $l->deskripsi }}</x-ui.card-description>
                        </x-ui.card-header>

                        <x-ui.card-content class="mt-auto">
                            <x-ui.separator class="mb-4" />
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-primary">{{ $l->harga_rupiah }}</span>
                                <span class="flex items-center gap-1 text-xs text-muted-foreground">
                                    <x-lucide-clock class="size-3.5" />
                                    {{ $l->durasi }}
                                </span>
                            </div>
                        </x-ui.card-content>
                    </x-ui.card>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ url('/layanan') }}">
                    <x-ui.button variant="outline" size="lg">
                        Lihat semua layanan
                        <x-lucide-arrow-right class="size-4" />
                    </x-ui.button>
                </a>
            </div>
        </section>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         KENAPA PILIH KAMI
    ══════════════════════════════════════════════════════════ --}}
    <section class="border-y bg-muted/30">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <x-ui.badge variant="outline" class="mb-4">Keunggulan</x-ui.badge>
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Kenapa pilih kami?</h2>
                <p class="mt-4 text-muted-foreground">
                    Bukan cuma memperbaiki — kami memastikan perangkatmu awet dan nyaman dipakai lagi.
                </p>
            </div>

            @php
                $keunggulan = [
                    ['icon' => 'users',        'judul' => 'Teknisi Berpengalaman', 'isi' => 'Ditangani teknisi yang sudah biasa menangani berbagai merk laptop & smartphone.'],
                    ['icon' => 'banknote',     'judul' => 'Harga Terjangkau',      'isi' => 'Harga jelas di awal, tanpa biaya tersembunyi. Transparan sejak konsultasi.'],
                    ['icon' => 'shield-check', 'judul' => 'Bergaransi',            'isi' => 'Setiap layanan punya garansi kepuasan pelanggan hingga 30 hari.'],
                    ['icon' => 'clock',        'judul' => 'Pengerjaan Cepat',      'isi' => 'Sebagian besar perawatan selesai dalam hitungan jam, bukan hari.'],
                    ['icon' => 'search',       'judul' => 'Diagnosa Gratis',       'isi' => 'Kami cek dulu, baru kasih estimasi. Kamu putuskan tanpa paksaan.'],
                    ['icon' => 'sparkles',     'judul' => 'Rapi & Bersih',         'isi' => 'Perangkat dikembalikan bersih, kabel tertata, dan siap dipakai.'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($keunggulan as $k)
                    <x-ui.card class="h-full">
                        <x-ui.card-header>
                            <span class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                <x-dynamic-component :component="'lucide-' . $k['icon']" class="size-5" />
                            </span>
                            <x-ui.card-title>{{ $k['judul'] }}</x-ui.card-title>
                        </x-ui.card-header>
                        <x-ui.card-content>
                            <p class="text-sm leading-relaxed text-muted-foreground">{{ $k['isi'] }}</p>
                        </x-ui.card-content>
                    </x-ui.card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         ALUR PENGERJAAN
    ══════════════════════════════════════════════════════════ --}}
    <section class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <x-ui.badge variant="outline" class="mb-4">Alur Servis</x-ui.badge>
            <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Cuma 4 langkah</h2>
            <p class="mt-4 text-muted-foreground">Prosesnya sederhana dan kamu selalu tahu perangkatmu di mana.</p>
        </div>

        @php
            $alur = [
                ['no' => '01', 'icon' => 'message-circle', 'judul' => 'Konsultasi',   'isi' => 'Ceritakan keluhan perangkatmu lewat WhatsApp atau datang langsung.'],
                ['no' => '02', 'icon' => 'file-search',    'judul' => 'Diagnosa',     'isi' => 'Teknisi memeriksa dan memberi estimasi biaya serta waktu pengerjaan.'],
                ['no' => '03', 'icon' => 'wrench',         'judul' => 'Pengerjaan',   'isi' => 'Setelah kamu setuju, kami kerjakan dengan peralatan profesional.'],
                ['no' => '04', 'icon' => 'badge-check',    'judul' => 'Serah Terima', 'isi' => 'Kami uji ulang, serahkan perangkat, dan beri garansi tertulis.'],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($alur as $a)
                <div class="relative">
                    <x-ui.card class="h-full">
                        <x-ui.card-header>
                            <div class="mb-2 flex items-center justify-between">
                                <span class="flex size-10 items-center justify-center rounded-lg bg-secondary text-secondary-foreground">
                                    <x-dynamic-component :component="'lucide-' . $a['icon']" class="size-5" />
                                </span>
                                <span class="text-2xl font-bold text-muted-foreground/30">{{ $a['no'] }}</span>
                            </div>
                            <x-ui.card-title>{{ $a['judul'] }}</x-ui.card-title>
                        </x-ui.card-header>
                        <x-ui.card-content>
                            <p class="text-sm leading-relaxed text-muted-foreground">{{ $a['isi'] }}</p>
                        </x-ui.card-content>
                    </x-ui.card>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         TESTIMONI
    ══════════════════════════════════════════════════════════ --}}
    <section class="border-y bg-muted/30">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <x-ui.badge variant="outline" class="mb-4">Testimoni</x-ui.badge>
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Kata pelanggan kami</h2>
            </div>

            @php
                $testimoni = [
                    ['nama' => 'Rizky Pratama', 'peran' => 'Mahasiswa', 'isi' => 'Laptopku yang tadinya panas banget dan lemot, setelah dibersihin dan ganti thermal paste jadi adem lagi. Harganya masuk akal!'],
                    ['nama' => 'Sari Dewi',     'peran' => 'Karyawan',  'isi' => 'LCD HP-ku pecah, ditanya dulu mau ganti ori atau KW. Dikasih pilihan dan hasilnya rapi. Recommended banget.'],
                    ['nama' => 'Bayu Saputra',  'peran' => 'Freelancer','isi' => 'Upgrade SSD dan RAM dikerjakan sambil dijelasin bagian-bagiannya. Jadi belajar juga. Pelayanannya ramah.'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimoni as $t)
                    <x-ui.card class="h-full">
                        <x-ui.card-content class="pt-6">
                            <div class="mb-4 flex items-center gap-0.5 text-amber-500">
                                @for ($i = 1; $i <= 5; $i++)
                                    <x-lucide-star class="size-4 fill-current" />
                                @endfor
                            </div>
                            <x-lucide-quote class="mb-3 size-6 text-muted-foreground/30" />
                            <p class="text-sm leading-relaxed text-muted-foreground">{{ $t['isi'] }}</p>
                        </x-ui.card-content>

                        <x-ui.card-footer class="mt-auto">
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                                    {{ substr($t['nama'], 0, 1) }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold">{{ $t['nama'] }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $t['peran'] }}</p>
                                </div>
                            </div>
                        </x-ui.card-footer>
                    </x-ui.card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         CTA AKHIR
    ══════════════════════════════════════════════════════════ --}}
    {{-- ══════════════════════════════════════════════════
         ARTIKEL TERBARU (dari database)
    ══════════════════════════════════════════════════ --}}
    @if (isset($artikelTerbaru) && $artikelTerbaru->count())
        <section class="border-y bg-muted/30">
            <div class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
                <div class="mx-auto mb-12 max-w-2xl text-center">
                    <x-ui.badge variant="outline" class="mb-4">Berita & Tips</x-ui.badge>
                    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Artikel terbaru</h2>
                    <p class="mt-4 text-muted-foreground">
                        Tips perawatan dan info terbaru supaya perangkatmu makin awet.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($artikelTerbaru as $a)
                        <a href="{{ route('artikel.detail', $a->slug) }}" class="group h-full">
                            <x-ui.card class="flex h-full flex-col transition-shadow group-hover:shadow-lg">
                                <x-ui.card-header>
                                    <div class="mb-2 flex items-center gap-2">
                                        @if ($a->kategori)
                                            <x-ui.badge variant="secondary">{{ $a->kategori }}</x-ui.badge>
                                        @endif
                                        <span class="flex items-center gap-1 text-xs text-muted-foreground">
                                            <x-lucide-calendar class="size-3.5" />
                                            {{ $a->published_at?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <x-ui.card-title class="leading-snug">{{ $a->judul }}</x-ui.card-title>
                                    @if ($a->ringkasan)
                                        <x-ui.card-description class="line-clamp-2">{{ $a->ringkasan }}</x-ui.card-description>
                                    @endif
                                </x-ui.card-header>
                                <x-ui.card-content class="mt-auto">
                                    <span class="inline-flex items-center gap-1 text-sm font-medium text-primary">
                                        Baca selengkapnya
                                        <x-lucide-arrow-right class="size-3.5 transition-transform group-hover:translate-x-1" />
                                    </span>
                                </x-ui.card-content>
                            </x-ui.card>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10 text-center">
                    <a href="{{ url('/artikel') }}">
                        <x-ui.button variant="outline" size="lg">
                            Lihat semua artikel
                            <x-lucide-arrow-right class="size-4" />
                        </x-ui.button>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
        <div class="relative overflow-hidden rounded-2xl bg-primary px-8 py-14 text-center text-primary-foreground sm:px-14">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <div class="absolute -right-16 -top-16 size-56 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-20 -left-10 size-56 rounded-full bg-white/10 blur-2xl"></div>
            </div>

            <div class="relative">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Perangkatmu bermasalah?</h2>
                <p class="mx-auto mt-4 max-w-xl text-primary-foreground/80">
                    Konsultasi dulu aja, gratis kok. Kami bantu diagnosa dan kasih estimasi tanpa biaya.
                </p>

                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="https://wa.me/6285171718105" class="w-full sm:w-auto">
                        <x-ui.button size="lg" variant="secondary" class="w-full sm:w-auto">
                            <x-lucide-message-circle class="size-4" />
                            Chat WhatsApp
                        </x-ui.button>
                    </a>
                    <a href="{{ url('/layanan') }}" class="w-full sm:w-auto">
                        <x-ui.button size="lg" variant="outline"
                            class="w-full border-primary-foreground/30 bg-transparent text-primary-foreground hover:bg-primary-foreground/10 hover:text-primary-foreground sm:w-auto">
                            Lihat Layanan
                        </x-ui.button>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
