<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fuadi Tech Care')</title>
    <meta name="description" content="@yield('description', 'Fuadi Tech Care — jasa cleaning & perawatan laptop dan smartphone. Cepat, rapi, dan bergaransi.')">

    {{--
        PENTING: @fonts menyuntikkan blok @font-face (Instrument Sans) ke <head>.
        Tanpa baris ini, --font-sans tetap terdefinisi tapi file font tidak pernah
        diunduh, sehingga browser jatuh ke font sistem.
    --}}
    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground flex min-h-screen flex-col antialiased">

    {{-- Skip link: muncul saat fokus via keyboard (aksesibilitas) --}}
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-primary-foreground">
        Lewati ke konten utama
    </a>

    @include('layouts.partials.header')

    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

</body>
</html>
