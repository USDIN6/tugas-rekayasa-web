{{-- View khusus PDF (DomPDF) — memakai CSS inline sederhana --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan — Fuadi Tech Care</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1c1917; }
        .header { display: flex; align-items: flex-start; justify-content: space-between; border-bottom: 3px solid #1c1917; padding-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; }
        .brand-sub { font-size: 11px; color: #57534e; margin-top: 2px; }
        .meta { text-align: right; font-size: 10px; color: #57534e; line-height: 1.6; }
        h1 { font-size: 16px; margin: 20px 0 4px; }
        .subjudul { font-size: 11px; color: #57534e; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d6d3d1; padding: 7px 9px; text-align: left; }
        th { background-color: #f5f5f4; font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; }
        tr:nth-child(even) td { background-color: #fafaf9; }
        .total td { background-color: #f5f5f4 !important; font-weight: bold; }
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
            Total data: {{ $data->count() }} layanan
        </div>
    </div>

    <h1>Laporan Data Layanan</h1>
    <p class="subjudul">Rekapitulasi seluruh layanan yang tersedia pada website.</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Nama Layanan</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 20%;">Harga</th>
                <th style="width: 25%;">Durasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>{{ $l->kategori_label }}</td>
                    <td>{{ $l->harga_rupiah }}</td>
                    <td>{{ $l->durasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data layanan.</td>
                </tr>
            @endforelse
            @if ($data->isNotEmpty())
                <tr class="total">
                    <td colspan="3" style="text-align:right;">Total Nilai Layanan</td>
                    <td colspan="2">Rp {{ number_format((float) $data->sum('harga'), 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <p class="footer">
        Dokumen ini dibuat otomatis oleh sistem administrator Fuadi Tech Care.
    </p>

</body>
</html>
