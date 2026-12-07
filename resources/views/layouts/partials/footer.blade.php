@php
    $tahun = date('Y');
    $profil = \App\Models\ProfilPerusahaan::ambil();
    $navigasi = [
        ['label' => 'Beranda', 'url' => url('/')],
        ['label' => 'Layanan', 'url' => url('/layanan')],
        ['label' => 'Galeri',  'url' => url('/galeri')],
        ['label' => 'Artikel', 'url' => url('/artikel')],
        ['label' => 'Kontak',  'url' => url('/kontak')],
    ];
    // Kontak berasal dari database (dikelola lewat panel admin).
    $kontak = [
        ['icon' => 'map-pin', 'label' => $profil->alamat ?? 'Jl. Pean No. 1, Kota Tangerang, Banten, Indonesia'],
        ['icon' => 'phone',   'label' => $profil->telepon ?? '0851-7171-8105'],
        ['icon' => 'mail',    'label' => $profil->email ?? 'fuaditechcare@gmail.com'],
    ];
@endphp

<footer class="mt-20 border-t bg-muted/40">
    <div class="mx-auto max-w-6xl px-6 py-12">

        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Brand --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                        <x-lucide-wrench class="size-4.5" />
                    </span>
                    <span class="text-base font-bold tracking-tight">Fuadi Tech Care</span>
                </div>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-muted-foreground">
            {{ $profil->deskripsi ?? 'Jasa cleaning & perawatan laptop dan smartphone. Cepat, rapi, dan bergaransi yang dikerjakan teknisi berpengalaman.' }}
        </p>

                <div class="mt-5 flex items-center gap-2">
                    @if ($profil->instagram)
                    <a href="{{ $profil->instagram }}" aria-label="Instagram"
                       class="flex size-9 items-center justify-center rounded-md border text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                        <x-lucide-instagram class="size-4" />
                    </a>
                    @endif
                    <a href="{{ $profil->wa_link }}" aria-label="WhatsApp"
                       class="flex size-9 items-center justify-center rounded-md border text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                        <x-lucide-message-circle class="size-4" />
                    </a>
                </div>
            </div>

            {{-- Navigasi --}}
            <div>
                <h3 class="text-sm font-semibold">Navigasi</h3>
                <ul class="mt-4 flex flex-col gap-2.5">
                    @foreach ($navigasi as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="text-sm text-muted-foreground transition-colors hover:text-foreground">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="text-sm font-semibold">Kontak</h3>
                <ul class="mt-4 flex flex-col gap-3">
                    @foreach ($kontak as $k)
                        <li class="flex items-start gap-2.5 text-sm text-muted-foreground">
                            <x-dynamic-component :component="'lucide-' . $k['icon']" class="mt-0.5 size-4 shrink-0" />
                            <span>{{ $k['label'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>

        <x-ui.separator class="my-8" />

        <div class="flex flex-col items-center justify-between gap-3 text-sm text-muted-foreground sm:flex-row">
            <p>&copy; {{ $tahun }} Fuadi Tech Care. Seluruh hak cipta dilindungi.</p>
            <p class="flex items-center gap-1.5">
                Dibuat dengan
                <x-lucide-heart class="size-3.5 text-destructive" />
                menggunakan Laravel &amp; shadcn/ui
            </p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-muted-foreground/60 transition-colors hover:text-foreground">
                <x-lucide-lock class="size-3.5" />
                Login Admin
            </a>
        </div>

    </div>
</footer>
