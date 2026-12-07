<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Fuadi Tech Care</title>
    <meta name="description" content="Panel administrator Fuadi Tech Care">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground flex min-h-screen flex-col antialiased">

    @php
        // Menu sidebar admin — label, nama route, ikon Lucide.
        $menuAdmin = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard',      'icon' => 'layout-dashboard'],
            ['label' => 'Artikel',   'route' => 'admin.artikel.index',  'icon' => 'newspaper'],
            ['label' => 'Layanan',   'route' => 'admin.layanan.index',  'icon' => 'wrench'],
            ['label' => 'Galeri',    'route' => 'admin.galeri.index',   'icon' => 'images'],
            ['label' => 'Order',     'route' => 'admin.order.index',    'icon' => 'clipboard-list'],
            ['label' => 'Profil',    'route' => 'admin.profil.edit',    'icon' => 'building-2'],
            ['label' => 'Pesan',     'route' => 'admin.pesan.index',    'icon' => 'mail'],
            ['label' => 'Laporan',   'route' => 'admin.laporan',        'icon' => 'file-text'],
        ];
        $user = session('admin_user');
    @endphp

    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- ══════════ SIDEBAR ══════════ --}}
        <aside class="hidden w-64 shrink-0 border-r bg-muted/30 lg:block">
            <div class="sticky top-0 flex h-screen flex-col p-4">

                {{-- Brand --}}
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-2 py-1">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                        <x-lucide-wrench class="size-4.5" />
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-sm font-bold tracking-tight">Fuadi Tech Care</span>
                        <span class="mt-0.5 text-[10px] font-medium text-muted-foreground">Panel Administrator</span>
                    </span>
                </a>

                <x-ui.separator class="my-4" />

                {{-- Menu utama --}}
                <nav class="flex flex-col gap-1" aria-label="Menu admin">
                    @foreach ($menuAdmin as $item)
                        @php $aktif = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           @if ($aktif) aria-current="page" @endif
                           class="flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium transition-colors
                                  {{ $aktif
                                        ? 'bg-primary text-primary-foreground'
                                        : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="size-4" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto flex flex-col gap-2">
                    <x-ui.separator />
                    <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                        <x-lucide-external-link class="size-4" />
                        Lihat Website
                    </a>
                </div>
            </div>
        </aside>

        {{-- ══════════ KONTEN ══════════ --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 border-b bg-background/80 backdrop-blur supports-[backdrop-filter]:bg-background/60">
                <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">

                    {{-- Menu mobile (CSS-only pakai <details>) --}}
                    <details class="relative lg:hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex size-9 cursor-pointer list-none items-center justify-center rounded-md border text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                                 aria-label="Buka menu admin">
                            <x-lucide-menu class="size-5" />
                        </summary>
                        <div class="absolute left-0 z-50 mt-2 w-56 rounded-xl border bg-popover p-1.5 text-popover-foreground shadow-lg">
                            <ul class="flex flex-col">
                                @foreach ($menuAdmin as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                           class="block rounded-md px-3 py-2 text-sm font-medium transition-colors
                                                  {{ request()->routeIs($item['route'])
                                                        ? 'bg-secondary text-secondary-foreground'
                                                        : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                                            {{ $item['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </details>

                    <h1 class="truncate text-sm font-semibold sm:text-base">@yield('judulHalaman', 'Admin')</h1>

                    <div class="flex items-center gap-2">
                        <span class="hidden items-center gap-2 rounded-full border bg-muted/40 py-1 pl-1 pr-3 sm:flex">
                            <span class="flex size-6 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-primary-foreground">
                                {{ substr($user?->name ?? 'A', 0, 1) }}
                            </span>
                            <span class="max-w-32 truncate text-xs font-medium">{{ $user?->name ?? 'Admin' }}</span>
                        </span>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.button variant="outline" size="sm">
                                <x-lucide-log-out class="size-4" />
                                <span class="hidden sm:inline">Logout</span>
                            </x-ui.button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6">

                {{-- Notifikasi --}}
                @if (session('sukses'))
                    <div class="mb-6">
                        <x-ui.alert>
                            <x-lucide-circle-check class="size-4" />
                            <x-ui.alert-title>{{ session('sukses') }}</x-ui.alert-title>
                        </x-ui.alert>
                    </div>
                @endif
                @if (session('gagal'))
                    <div class="mb-6">
                        <x-ui.alert variant="destructive">
                            <x-lucide-circle-alert class="size-4" />
                            <x-ui.alert-title>{{ session('gagal') }}</x-ui.alert-title>
                        </x-ui.alert>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
