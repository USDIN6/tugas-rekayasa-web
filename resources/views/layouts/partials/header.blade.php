@php
    // Menu navigasi utama. Dipakai bersama oleh versi desktop & mobile.
    $menu = [
        ['label' => 'Beranda', 'url' => url('/'),          'route' => 'beranda'],
        ['label' => 'Layanan', 'url' => url('/layanan'),   'route' => 'layanan'],
        ['label' => 'Galeri',  'url' => url('/galeri'),    'route' => 'galeri'],
        ['label' => 'Artikel', 'url' => url('/artikel'),   'route' => 'artikel'],
        ['label' => 'Order',   'url' => url('/order'),     'route' => 'order'],
        ['label' => 'Kontak',  'url' => url('/kontak'),    'route' => 'kontak'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b bg-background/80 backdrop-blur supports-[backdrop-filter]:bg-background/60">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-3.5" aria-label="Navigasi utama">

        {{-- Logo / Brand --}}
        <a href="{{ url('/') }}" class="group flex items-center gap-2.5">
            <span class="flex size-9 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm transition-transform group-hover:scale-105">
                <x-lucide-wrench class="size-4.5" />
            </span>
            <span class="flex flex-col leading-none">
                <span class="text-base font-bold tracking-tight">Fuadi Tech Care</span>
                <span class="mt-0.5 text-[11px] font-medium text-muted-foreground">Service &amp; Maintenance</span>
            </span>
        </a>

        {{-- Navigasi desktop --}}
        <ul class="hidden items-center gap-1 md:flex">
            @foreach ($menu as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <li>
                    <a href="{{ $item['url'] }}"
                       @if ($active) aria-current="page" @endif
                       class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors
                              {{ $active
                                    ? 'bg-secondary text-secondary-foreground'
                                    : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Tombol aksi + menu mobile (CSS-only pakai <details>) --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('order') }}" class="hidden sm:inline-flex">
                <x-ui.button size="sm">
                    <x-lucide-clipboard-list class="size-4" />
                    Order Sekarang
                </x-ui.button>
            </a>

            <details class="relative md:hidden [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex size-9 cursor-pointer list-none items-center justify-center rounded-md border text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                         aria-label="Buka menu navigasi">
                    <x-lucide-menu class="size-5" />
                </summary>

                <div class="absolute right-0 z-50 mt-2 w-56 rounded-xl border bg-popover p-1.5 text-popover-foreground shadow-lg">
                    <ul class="flex flex-col">
                        @foreach ($menu as $item)
                            @php $active = request()->routeIs($item['route']); @endphp
                            <li>
                                <a href="{{ $item['url'] }}"
                                   @if ($active) aria-current="page" @endif
                                   class="block rounded-md px-3 py-2 text-sm font-medium transition-colors
                                          {{ $active
                                                ? 'bg-secondary text-secondary-foreground'
                                                : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <x-ui.separator class="my-1.5" />
                    <a href="{{ url('/kontak') }}" class="block px-1 pt-1.5">
                        <x-ui.button size="sm" class="w-full">
                            <x-lucide-message-circle class="size-4" />
                            Konsultasi Gratis
                        </x-ui.button>
                    </a>
                </div>
            </details>
        </div>

    </nav>
</header>
