@extends('layouts.admin')

@section('title', 'Tambah Order')
@section('judulHalaman', 'Tambah Order')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold tracking-tight">Tambah Order</h2>
        <p class="text-sm text-muted-foreground">Buat order manual, misalnya untuk pelanggan yang datang langsung atau lewat telepon.</p>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <form method="POST" action="{{ route('admin.order.store') }}" class="flex flex-col gap-5">
                @csrf
                @include('admin.order._form', ['order' => null, 'layanan' => $layanan])

                <div class="flex items-center gap-3">
                    <x-ui.button type="submit">
                        <x-lucide-save class="size-4" />
                        Simpan Order
                    </x-ui.button>
                    <a href="{{ route('admin.order.index') }}">
                        <x-ui.button type="button" variant="ghost">Batal</x-ui.button>
                    </a>
                </div>
            </form>
        </x-ui.card-content>
    </x-ui.card>
@endsection
