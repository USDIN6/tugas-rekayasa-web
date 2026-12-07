@extends('layouts.app')

@section('title', 'Login Admin — Fuadi Tech Care')

@section('content')
    <section class="mx-auto flex max-w-6xl items-center justify-center px-6 py-20">
        <div class="w-full max-w-sm">

            <div class="mb-8 text-center">
                <span class="mx-auto mb-4 flex size-12 items-center justify-center rounded-xl bg-primary text-primary-foreground">
                    <x-lucide-wrench class="size-6" />
                </span>
                <h1 class="text-2xl font-bold tracking-tight">Login Administrator</h1>
                <p class="mt-2 text-sm text-muted-foreground">
                    Masuk untuk mengelola konten website Fuadi Tech Care.
                </p>
            </div>

            @if (session('gagal'))
                <x-ui.alert variant="destructive" class="mb-4">
                    <x-lucide-circle-alert class="size-4" />
                    <x-ui.alert-title>{{ session('gagal') }}</x-ui.alert-title>
                </x-ui.alert>
            @endif

            <x-ui.card>
                <x-ui.card-content class="pt-6">
                    <form method="POST" action="{{ route('login.proses') }}" class="flex flex-col gap-4">
                        @csrf

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="email">Email</x-ui.label>
                            <x-ui.input id="email" type="email" name="email" value="{{ old('email') }}"
                                        placeholder="admin@fuaditechcare.com" required autofocus
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
                            @error('email')
                                <p class="text-xs font-medium text-destructive">{{ $message }}</p>
                            @enderror
                            @if ($errors->has('email') && str_contains($errors->first('email'), 'salah'))
                                {{-- pesan kredensial salah sudah tampil di atas --}}
                            @endif
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-ui.label for="password">Password</x-ui.label>
                            <x-ui.input id="password" type="password" name="password"
                                        placeholder="••••••••" required
                                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" />
                            @error('password')
                                <p class="text-xs font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-ui.button type="submit" class="mt-2 w-full">
                            <x-lucide-log-in class="size-4" />
                            Masuk
                        </x-ui.button>
                    </form>
                </x-ui.card-content>
            </x-ui.card>

            <p class="mt-6 text-center text-xs text-muted-foreground">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1 transition-colors hover:text-foreground">
                    <x-lucide-arrow-left class="size-3.5" />
                    Kembali ke website
                </a>
            </p>
        </div>
    </section>
@endsection
