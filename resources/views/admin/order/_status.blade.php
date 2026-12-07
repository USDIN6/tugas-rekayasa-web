{{-- Badge status order — dipakai bersama index & show --}}
@if ($o->status === 'menunggu')
    <x-ui.badge>Menunggu</x-ui.badge>
@elseif ($o->status === 'diproses')
    <x-ui.badge class="border-amber-500/30 bg-amber-500/10 text-amber-700 dark:text-amber-400">Diproses</x-ui.badge>
@elseif ($o->status === 'selesai')
    <x-ui.badge variant="secondary">Selesai</x-ui.badge>
@else
    <x-ui.badge variant="outline" class="text-muted-foreground">Dibatalkan</x-ui.badge>
@endif
