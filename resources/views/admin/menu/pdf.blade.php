<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu - Saung Lembayung</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #2B2B36; margin: 0; padding: 0; }
        .kop { border-bottom: 3px solid #6C3FC5; padding-bottom: 14px; margin-bottom: 18px; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-brand { font-size: 22px; font-weight: bold; color: #3B1D6E; margin: 0; }
        .kop-sub { font-size: 11px; color: #6F6F7A; margin-top: 4px; }
        .kop-right { text-align: right; vertical-align: top; }
        .report-title { font-size: 15px; font-weight: bold; color: #3B1D6E; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 1px; }
        .report-meta { color: #6F6F7A; font-size: 10px; line-height: 1.7; }
        .summary { margin: 14px 0 16px 0; }
        .summary-box { display: inline-block; background: #F3EEFC; border: 1px solid #D9CCF2; border-radius: 6px; padding: 8px 14px; margin-right: 8px; }
        .summary-label { font-size: 9px; color: #6F6F7A; text-transform: uppercase; letter-spacing: 0.5px; }
        .summary-value { font-size: 14px; font-weight: bold; color: #3B1D6E; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th {
            background-color: #6C3FC5; color: #ffffff; padding: 9px 8px; text-align: left;
            font-size: 10px; text-transform: uppercase; letter-spacing: 0.4px; border: 1px solid #5A33AA;
        }
        table.data td { padding: 8px 8px; border: 1px solid #DDD6EB; vertical-align: top; }
        table.data tr:nth-child(even) { background-color: #FAF8FF; }
        table.data tr:nth-child(odd) { background-color: #FFFFFF; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .price { white-space: nowrap; font-weight: bold; color: #3B1D6E; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 10px; background: #F3EEFC; color: #6C3FC5; font-size: 9px; font-weight: bold; }
        .img-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #DDD6EB; }
        .footer { margin-top: 18px; border-top: 1px solid #DDD6EB; padding-top: 10px; font-size: 9px; color: #8A8A99; }
        .footer-table { width: 100%; }
        .footer-right { text-align: right; }
        .total-row td { background: #EFE8FB !important; font-weight: bold; color: #3B1D6E; }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td style="width: 60%; vertical-align: top;">
                    <p class="kop-brand">Saung Lembayung</p>
                    <div class="kop-sub">Restoran Masakan Sunda Tradisional</div>
                    <div class="kop-sub">Jl. Raya Parahyangan No. 12, Bandung, Jawa Barat | (022) 700-1234</div>
                </td>
                <td class="kop-right">
                    <p class="report-title">Laporan Data Menu</p>
                    <div class="report-meta">
                        Tanggal cetak: {{ $tanggalCetak }}<br>
                        Dokumen: Laporan internal admin
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="summary-label">Total Menu</div>
            <div class="summary-value">{{ $totalMenu }} Item</div>
        </div>
        <div class="summary-box">
            <div class="summary-label">Kategori</div>
            <div class="summary-value">{{ $menu->pluck('kategori')->unique()->count() }} Kategori</div>
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th class="text-center" style="width: 55px;">ID Menu</th>
                <th class="text-center" style="width: 70px;">Gambar</th>
                <th style="width: 150px;">Nama Menu</th>
                <th style="width: 95px;">Kategori</th>
                <th style="width: 85px;">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menu as $menu)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">#{{ $menu->id_menu }}</td>
                    <td class="text-center">
                        @php
                            $imgPath = $menu->gambar ? storage_path('app/public/' . $menu->gambar) : public_path('images/suasana.jpeg');
                            $imgSrc = null;
                            if (file_exists($imgPath)) {
                                $ext = strtolower(pathinfo($imgPath, PATHINFO_EXTENSION));
                                $mime = $ext === 'svg' ? 'image/svg+xml' : ($ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext);
                                $imgSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imgPath));
                            }
                        @endphp
                        @if($imgSrc)
                            <img src="{{ $imgSrc }}" class="img-thumb" alt="gambar">
                        @else
                            <span style="color:#999;">-</span>
                        @endif
                    </td>
                    <td><strong>{{ $menu->nama_menu }}</strong></td>
                    <td><span class="badge">{{ $menu->kategori }}</span></td>
                    <td class="price">{{ $menu->harga_format }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #8A8A99;">Belum ada data menu.</td>
                </tr>
            @endforelse
            @if($menu->count() > 0)
                <tr class="total-row">
                    <td colspan="6" class="text-right">Total Jumlah Menu</td>
                    <td>{{ $totalMenu }} item</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Dicetak oleh sistem Admin Saung Lembayung.</td>
                <td class="footer-right">&copy; 2026 Prodi Sistem Informasi, Universitas Pamulang</td>
            </tr>
        </table>
    </div>
</body>
</html>
