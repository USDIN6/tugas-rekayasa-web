{{-- View khusus PDF (DomPDF) — memakai CSS inline sederhana --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi & Layanan — Fuadi Tech Care</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1c1917; }
        .header { display: flex; align-items: flex-start; justify-content: space-between; border-bottom: 3px solid #1c1917; padding-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; }
        .brand-sub { font-size: 11px; color: #57534e; margin-top: 2px; }
        .meta { text-align: right; font-size: 10px; color: #57534e; line-height: 1.6; }
        h1 { font-size: 15px; margin: 18px 0 4px; }
        .subjudul { font-size: 11px; color: #57534e; margin-bottom: 14px; }
        h2 { font-size: 12px; margin: 18px 0 8px; border-bottom: 1px solid #d6d3d1; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        th, td { border: 1px solid #d6d3d1; padding: 6px 8px; text-align: left; }
        th { background-color: #f5f5f4; font-size: 10px; text-transform: uppercase; letter-spacing: 0.4px; }
        tr:nth-child(even) td { background-color: #fafaf9; }
        .total td { background-color: #f5f5f4 !important; font-weight: bold; }
        .ringkasan { width: 100%; }
        .ringkasan td { border: 1px solid #d6d3d1; }
        .footer { margin-top: 24px; font-size: 10px; color: #78716c; text-align: center; border-top: 1px solid #d6d3d1; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <p class="brand">Fuadi Tech Care</p>
            <p class="brand-sub">Service &amp; Maintenance — Jl. Pean No. 1, Kota Tangerang, Banten</p>
        </div>
        <div class="meta">
            Dicetak: {{ $dicetak }} WIB<br>
            Total transaksi: {{ $ringkasan['total'] }}
        </div>
    </div>

    <h1>Laporan Transaksi &amp; Layanan</h1>
    <p class="subjudul">Rekapitulasi order, omzet, dan katalog layanan pada website.</p>

    {{-- ════ RINGKASAN ════ --}}
    <h2>A. Ringkasan Transaksi</h2>
    <table class="ringkasan">
        <tr>
            <td style="width: 25%;">Total Transaksi</td>
            <td style="width: 25%;">{{ $ringkasan['total'] }} order</td>
            <td style="width: 25%;">Order Selesai</td>
            <td style="width: 25%;">{{ $ringkasan['selesai'] }} order</td>
        </tr>
        <tr>
            <td>Masih Berjalan</td>
            <td>{{ $ringkasan['aktif'] }} order</td>
            <td>Dibatalkan</td>
            <td>{{ $ringkasan['batal'] }} order</td>
        </tr>
        <tr class="total">
            <td>Omzet (order selesai)</td>
            <td colspan="3">Rp {{ number_format((float) $ringkasan['omzet'], 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- ════ DETAIL TRANSAKSI ════ --}}
    <h2>B. Detail Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Kode</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 24%;">Layanan</th>
                <th style="width: 14%;">Nominal</th>
                <th style="width: 11%;">Status</th>
                <th style="width: 11%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->kode }}</td>
                    <td>{{ $t->nama_pelanggan }}</td>
                    <td>{{ $t->layanan->nama ?? '—' }}</td>
                    <td>Rp {{ number_format((float) $t->harga, 0, ',', '.') }}</td>
                    <td>{{ $t->status_label }}</td>
                    <td>{{ $t->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada transaksi.</td>
                </tr>
            @endforelse
            @if ($transaksi->where('status', 'selesai')->isNotEmpty())
                <tr class="total">
                    <td colspan="4" style="text-align:right;">Total Omzet (order selesai)</td>
                    <td colspan="3">Rp {{ number_format((float) $ringkasan['omzet'], 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- ════ PER LAYANAN ════ --}}
    @if ($perLayanan->isNotEmpty())
        <h2>C. Rekap per Layanan</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 45%;">Layanan</th>
                    <th style="width: 20%;">Jumlah Order</th>
                    <th style="width: 30%;">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($perLayanan as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p['nama'] }}</td>
                        <td>{{ $p['jumlah_order'] }} order</td>
                        <td>Rp {{ number_format((float) $p['total_nilai'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ════ KATALOG LAYANAN ════ --}}
    <h2>D. Katalog Layanan</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 40%;">Nama Layanan</th>
                <th style="width: 17%;">Kategori</th>
                <th style="width: 20%;">Harga</th>
                <th style="width: 18%;">Durasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanan as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>{{ $l->kategori_label }}</td>
                    <td>Rp {{ number_format((float) $l->harga, 0, ',', '.') }}</td>
                    <td>{{ $l->durasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">
        Dokumen ini dibuat otomatis oleh sistem administrator Fuadi Tech Care.
    </p>

</body>
</html>
