@extends('layouts.admin')

@section('title', 'Edit Order')
@section('judulHalaman', 'Edit Order')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold tracking-tight">Edit Order <span class="font-mono text-base text-muted-foreground">{{ $order->kode }}</span></h2>
        <p class="text-sm text-muted-foreground">Perbarui data order. Harga otomatis mengikuti layanan yang dipilih.</p>
    </div>

    <x-ui.card>
        <x-ui.card-content class="pt-6">
            <form method="POST" action="{{ route('admin.order.update', $order) }}" class="flex flex-col gap-5">
                @csrf
                @method('PUT')
                @include('admin.order._form', ['order' => $order, 'layanan' => $layanan])

                <div class="flex items-center gap-3">
                    <x-ui.button type="submit">
                        <x-lucide-save class="size-4" />
                        Simpan Perubahan
                    </x-ui.button>
                    <a href="{{ route('admin.order.show', $order) }}">
                        <x-ui.button type="button" variant="ghost">Batal</x-ui.button>
                    </a>
                </div>
            </form>
        </x-ui.card-content>
    </x-ui.card>
@endsection
