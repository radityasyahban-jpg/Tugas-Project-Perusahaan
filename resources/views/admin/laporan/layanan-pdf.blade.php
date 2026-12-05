<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Layanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { border-bottom: 3px solid #2c2a6e; padding-bottom: 8px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 17px; color: #2c2a6e; }
        .header p { margin: 2px 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2c2a6e; color: #fff; padding: 6px; text-align: left; border: 1px solid #1d1b4f; }
        td { padding: 6px; border: 1px solid #cfd2d9; vertical-align: top; }
        .meta { margin-bottom: 10px; }
        .footer { margin-top: 14px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT Kereta Api Indonesia (Persero)</h1>
        <p>Laporan Data Produk / Layanan</p>
    </div>

    <div class="meta">
        Kategori: <strong>{{ $kategori ?: 'Semua kategori' }}</strong> &nbsp;|&nbsp; Dicetak: {{ $dicetak }}
    </div>

    <table>
        <thead>
            <tr><th style="width:4%">No</th><th style="width:20%">Nama Layanan</th><th style="width:12%">Kategori</th><th style="width:26%">Rute / Cakupan</th><th style="width:18%">Jam Operasional</th><th style="width:10%">Status</th><th style="width:10%">Diperbarui</th></tr>
        </thead>
        <tbody>
        @forelse ($layanans as $l)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $l->nama }}</td>
                <td>{{ $l->kategori }}</td>
                <td>{{ $l->rute ?: '-' }}</td>
                <td>{{ $l->jam_operasional ?: '-' }}</td>
                <td>{{ $l->status }}</td>
                <td>{{ $l->updated_at?->format('d-m-Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer">Total data: {{ $layanans->count() }} layanan. Dokumen ini dibuat otomatis oleh sistem.</div>
</body>
</html>