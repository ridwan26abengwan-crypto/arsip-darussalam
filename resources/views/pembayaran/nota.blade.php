<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pembayaran - {{ $appName ?? 'DARUSSALAM' }}</title>
    @php
        $favLogo = \App\Models\Setting::where('key', 'app_logo')->value('value');
        $logoUrl = $favLogo ? asset('storage/' . $favLogo) : asset('favicon.ico');
        $hasLogo = !empty($favLogo);

        $resolvedAppName = $appName ?? \App\Models\Setting::getValue('app_name', 'DARUSSALAM');
        $resolvedAddress = $schoolAddress ?? \App\Models\Setting::getValue('school_address', '');
        $resolvedBendahara = $bendahara ?? \App\Models\PegawaiSekolah::where('jabatan', 'Bendahara')->where('aktif', true)->first();

        $kelasSiswa = $pembayaran->siswa->kelas ?? null;
        $kepalaSekolah = \App\Models\PegawaiSekolah::where('jabatan', 'Kepala Sekolah')
            ->where('aktif', true)
            ->first();

        $penandatanganJabatan = 'Kepala Sekolah,';
        $penandatanganNama = $kepalaSekolah->nama ?? 'Kepala Sekolah';

        $tempatTtd = 'Ciasem';
        if (!empty($resolvedAddress)) {
            if (preg_match('/Kec\.?\s+([A-Za-z0-9\s]+?)(?:\s+Kab\.?|\s+Kota|\s*,|$)/i', $resolvedAddress, $m)) {
                $tempatTtd = trim($m[1]);
            } elseif (preg_match('/Desa\s+([A-Za-z0-9\s]+?)(?:\s+Kec\.?|\s*,|$)/i', $resolvedAddress, $m)) {
                $tempatTtd = trim($m[1]);
            } else {
                $parts = preg_split('/\s+/', trim($resolvedAddress));
                $tempatTtd = end($parts) ?: trim($resolvedAddress);
            }
        }

        $nominalBayar = (int) ($pembayaran->jumlah_bayar ?? $pembayaran->nominal ?? 0);
        $nominalTagihan = (int) (optional($pembayaran->jenisPembayaran)->nominal ?? $nominalBayar);
        $sisaBayar = max(0, $nominalTagihan - $nominalBayar);
        $tglNota = \Carbon\Carbon::parse($pembayaran->tanggal_bayar ?? $pembayaran->tanggal ?? now())->locale('id');
    @endphp
    <link rel="icon" href="{{ $logoUrl }}" type="image/png">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            background: #e2e8f0;
            padding: 24px 16px;
            color: #1e293b;
        }
        .nota-box {
            position: relative;
            width: 210mm;
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border: 1.5px solid #065f46;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 12px 30px -10px rgba(15, 23, 42, 0.18);
        }
        .header {
            position: relative;
            z-index: 2;
            background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #047857 100%);
            color: #ffffff;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #eab308;
        }
        .brand-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .logo-frame {
            width: 58px;
            height: 58px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.96);
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.16);
        }
        .logo-frame img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .brand-text h1 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.4px;
            line-height: 1.2;
            margin-bottom: 3px;
        }
        .brand-text .sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #d1fae5;
            line-height: 1.3;
        }
        .brand-text .addr {
            font-size: 10.5px;
            color: #ecfdf5;
            opacity: 0.92;
            margin-top: 2px;
            line-height: 1.35;
        }
        .badge-title {
            background: #ffffff;
            color: #065f46;
            font-weight: 800;
            font-size: 11.5px;
            padding: 8px 14px;
            border-radius: 6px;
            text-transform: uppercase;
            text-align: right;
            line-height: 1.35;
            letter-spacing: 0.3px;
            flex-shrink: 0;
            border-left: 3px solid #eab308;
        }
        .content {
            position: relative;
            z-index: 2;
            padding: 20px 24px 22px;
            background: transparent;
        }
        .watermark-layer {
            position: absolute;
            top: 54%;
            left: 50%;
            z-index: 1;
            pointer-events: none;
            transform: translate(-50%, -50%) rotate(-12deg);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .watermark-layer img {
            width: 220px;
            height: 220px;
            max-width: 48vw;
            max-height: 220px;
            object-fit: contain;
            opacity: 0.07;
            filter: grayscale(35%);
            display: block;
        }
        .info-grid {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 16px;
            font-size: 12.5px;
            background: rgba(248, 250, 252, 0.85);
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
        }
        .info-table td {
            padding: 2.5px 6px 2.5px 0;
        }
        .info-table td.label {
            color: #475569;
            width: 95px;
            font-weight: 500;
        }
        .info-table td.val {
            font-weight: 700;
            color: #0f172a;
        }
        table.items {
            position: relative;
            z-index: 2;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 12.5px;
            background: rgba(255, 255, 255, 0.9);
        }
        table.items thead th {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 9px 10px;
            text-align: left;
            font-weight: 700;
        }
        table.items thead th.center,
        table.items tbody td.center {
            text-align: center;
        }
        table.items thead th.right,
        table.items tbody td.right {
            text-align: right;
        }
        table.items tbody td {
            border: 1px solid #cbd5e1;
            padding: 9px 10px;
        }
        table.items tbody tr:nth-child(even) {
            background: rgba(248, 250, 252, 0.85);
        }
        .summary-wrap {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 6px;
            margin-bottom: 16px;
            gap: 16px;
        }
        .status-box {
            border: 2px solid #059669;
            background: rgba(236, 253, 245, 0.9);
            color: #047857;
            font-weight: 800;
            font-size: 14.5px;
            padding: 6px 18px;
            border-radius: 5px;
            letter-spacing: 1px;
            display: inline-block;
            margin-top: 2px;
        }
        .status-box.unpaid {
            border-color: #d97706;
            background: rgba(254, 243, 199, 0.9);
            color: #b45309;
        }
        .note-small {
            font-size: 10.5px;
            color: #475569;
            margin-top: 9px;
            max-width: 290px;
            line-height: 1.45;
        }
        table.totals {
            width: 265px;
            border-collapse: collapse;
            font-size: 12.5px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #cbd5e1;
        }
        table.totals td {
            padding: 6px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        table.totals td.right {
            text-align: right;
            font-weight: 700;
            color: #0f172a;
        }
        table.totals tr.grand td {
            background: #065f46;
            color: #ffffff;
            font-weight: 700;
            font-size: 13.5px;
            border: none;
        }
        table.totals tr.grand td.right {
            color: #ffffff;
        }
        table.ttd-box {
            position: relative;
            z-index: 2;
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            background: rgba(255, 255, 255, 0.9);
        }
        table.ttd-box td {
            width: 50%;
            vertical-align: top;
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
        }
        .ttd-space {
            height: 48px;
        }
        .ttd-wali {
            color: #1e293b;
            font-size: 11.5px;
        }
        .ttd-penerima {
            font-weight: 700;
            color: #0f172a;
            text-decoration: underline;
            display: inline-block;
        }
        .actions {
            text-align: center;
            margin-top: 18px;
        }
        .btn-print {
            background: #065f46;
            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            box-shadow: 0 4px 12px rgba(6, 95, 70, 0.25);
        }
        .btn-print:hover {
            background: #047857;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .nota-box {
                border: 1.5px solid #065f46;
                border-radius: 0;
                width: 100%;
                box-shadow: none;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="nota-box">
    @if($hasLogo)
        <div class="watermark-layer" aria-hidden="true">
            <img src="{{ $logoUrl }}" alt="Watermark Logo Lembaga">
        </div>
    @endif

    <div class="header">
        <div class="brand-left">
            @if($hasLogo)
                <div class="logo-frame">
                    <img src="{{ $logoUrl }}" alt="Logo {{ $resolvedAppName }}">
                </div>
            @endif
            <div class="brand-text">
                <h1>{{ $resolvedAppName }}</h1>
                <div class="sub">Unit Pembayaran & Administrasi Sekolah</div>
                @if(!empty($resolvedAddress))
                    <div class="addr">{{ $resolvedAddress }}</div>
                @endif
            </div>
        </div>
        <div class="badge-title">Nota Pembayaran</div>
    </div>

    <div class="content">
        <div class="info-grid">
            <table class="info-table">
                <tr>
                    <td class="label">No. Nota</td>
                    <td class="val">: BYR-{{ str_pad($pembayaran->id ?? 1, 4, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="val">: {{ $tglNota->format('d/m/Y') }}</td>
                </tr>
            </table>
            <table class="info-table">
                <tr>
                    <td class="label">Nama Siswa</td>
                    <td class="val">: {{ $pembayaran->siswa->nama_siswa ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kelas</td>
                    <td class="val">: {{ $kelasSiswa ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th class="center" style="width: 45px;">No</th>
                    <th>Uraian Pembayaran</th>
                    <th class="center" style="width: 65px;">Qty</th>
                    <th class="right" style="width: 130px;">Harga Satuan</th>
                    <th class="right" style="width: 140px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="center">1</td>
                    <td>{{ $pembayaran->jenisPembayaran->nama_pembayaran ?? 'LKS / Seragam' }} {{ !empty($pembayaran->keterangan) ? '- ' . $pembayaran->keterangan : '' }}</td>
                    <td class="center">1</td>
                    <td class="right">Rp {{ number_format($nominalTagihan, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($nominalTagihan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="summary-wrap">
            <div>
                <div class="status-box {{ $sisaBayar <= 0 ? '' : 'unpaid' }}">
                    {{ $sisaBayar <= 0 ? 'LUNAS' : 'BELUM LUNAS' }}
                </div>
                <p class="note-small">
                    - Simpan nota ini sebagai bukti pembayaran yang sah.<br>
                    - Barang yang sudah dibeli/dipesan tidak dapat dikembalikan.
                </p>
            </div>

            <table class="totals">
                <tr class="grand">
                    <td>Total Tagihan</td>
                    <td class="right">Rp {{ number_format($nominalTagihan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Dibayar</td>
                    <td class="right">Rp {{ number_format($nominalBayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Sisa Tagihan</td>
                    <td class="right">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <table class="ttd-box">
            <tr>
                <td>
                    <div style="height: 17px;"></div>
                    <div>Orang Tua / Wali Siswa,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-wali">( ............................................ )</div>
                </td>
                <td>
                    <div>{{ $tempatTtd }}, {{ $tglNota->translatedFormat('d F Y') }}</div>
                    <div>{{ $penandatanganJabatan }}</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-penerima">{{ $penandatanganNama }}</div>
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="actions">
    <button class="btn-print" onclick="window.print()">Cetak Nota / Simpan PDF</button>
</div>

</body>
</html>