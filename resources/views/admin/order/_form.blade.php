{{-- Form order bersama untuk create & edit.
    Variabel yang dibutuhkan: $layanan, $order (nullable untuk create), $judul, $aksi (route). --}}

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="flex flex-col gap-2">
        <x-ui.label for="nama_pelanggan">
            Nama Pelanggan
            <span class="text-destructive">*</span>
        </x-ui.label>
        <x-ui.input id="nama_pelanggan" name="nama_pelanggan" type="text"
                    value="{{ old('nama_pelanggan', $order->nama_pelanggan ?? '') }}"
                    :aria-invalid="$errors->has('nama_pelanggan') ? 'true' : null" />
        @error('nama_pelanggan')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-2">
        <x-ui.label for="email">
            Email
            <span class="text-destructive">*</span>
        </x-ui.label>
        <x-ui.input id="email" name="email" type="email"
                    value="{{ old('email', $order->email ?? '') }}"
                    :aria-invalid="$errors->has('email') ? 'true' : null" />
        @error('email')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="flex flex-col gap-2">
        <x-ui.label for="telepon">
            No. WhatsApp / Telepon
            <span class="text-destructive">*</span>
        </x-ui.label>
        <x-ui.input id="telepon" name="telepon" type="tel"
                    value="{{ old('telepon', $order->telepon ?? '') }}"
                    :aria-invalid="$errors->has('telepon') ? 'true' : null" />
        @error('telepon')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-2">
        <x-ui.label for="perangkat">
            Perangkat
            <span class="text-destructive">*</span>
        </x-ui.label>
        <x-ui.input id="perangkat" name="perangkat" type="text"
                    value="{{ old('perangkat', $order->perangkat ?? '') }}"
                    placeholder="Misal: Laptop Asus X441"
                    :aria-invalid="$errors->has('perangkat') ? 'true' : null" />
        @error('perangkat')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="flex flex-col gap-2">
        <x-ui.label for="layanan_id">
            Layanan
            <span class="text-destructive">*</span>
        </x-ui.label>
        <select id="layanan_id" name="layanan_id"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 {{ $errors->has('layanan_id') ? 'border-destructive' : '' }}">
            <option value="">— Pilih layanan —</option>
            @foreach ($layanan as $l)
                <option value="{{ $l->id }}" @selected((string) old('layanan_id', $order->layanan_id ?? '') === (string) $l->id)>
                    {{ $l->nama }} — {{ $l->harga_rupiah }}
                </option>
            @endforeach
        </select>
        @error('layanan_id')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
        <p class="text-xs text-muted-foreground">Harga order mengikuti harga layanan yang dipilih.</p>
    </div>

    <div class="flex flex-col gap-2">
        <x-ui.label for="status">
            Status
            <span class="text-destructive">*</span>
        </x-ui.label>
        <select id="status" name="status"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs outline-none transition-[color,box-shadow] focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50">
            @foreach (\App\Models\Order::STATUS as $s)
                <option value="{{ $s }}" @selected(old('status', $order->status ?? 'menunggu') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="flex flex-col gap-2">
    <x-ui.label for="keluhan">
        Keluhan / Catatan Pelanggan
        <span class="text-xs font-normal text-muted-foreground">(opsional)</span>
    </x-ui.label>
    <x-ui.textarea id="keluhan" name="keluhan" rows="3"
                   :aria-invalid="$errors->has('keluhan') ? 'true' : null">{{ old('keluhan', $order->keluhan ?? '') }}</x-ui.textarea>
</div>

<div class="flex flex-col gap-2">
    <x-ui.label for="catatan_admin">
        Catatan Admin (internal)
        <span class="text-xs font-normal text-muted-foreground">(opsional)</span>
    </x-ui.label>
    <x-ui.textarea id="catatan_admin" name="catatan_admin" rows="2"
                   :aria-invalid="$errors->has('catatan_admin') ? 'true' : null">{{ old('catatan_admin', $order->catatan_admin ?? '') }}</x-ui.textarea>
</div>
