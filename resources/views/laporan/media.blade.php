<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Verifikasi - {{ $media->nama }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.4; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .title { font-size: 14px; font-weight: bold; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 20px; margin-top: 20px; }
        .info-table td { padding: 4px 0; vertical-align: top; }
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .main-table th { background-color: #f8f9fa; border: 1px solid #333; padding: 10px; text-align: center; font-size: 11px; }
        .main-table td { border: 1px solid #333; padding: 8px; vertical-align: middle; }
        .text-center { text-align: center; }
        .checklist { font-family: DejaVu Sans, sans-serif; font-size: 14px; font-weight: bold; color: #1e3a8a; }
        .signature-wrapper { margin-top: 40px; width: 100%; }
        .signature-box { text-align: center; float: right; width: 250px; }
        .space { height: 70px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LEMBAR CEKLIST VERIFIKASI FAKTUAL MEDIA MASSA</div>
        <div style="font-size: 11px; margin-top: 5px;">Sistem Informasi Verifikasi Kerjasama Media Massa (SIVEMAS)</div>
    </div>

    <table class="info-table">
        <tr>
            <td width="18%"><strong>Nama Media</strong></td>
            <td width="2%">:</td>
            <td>{{ $media->nama }}</td>
        </tr>
        <tr>
            <td><strong>Link / URL</strong></td>
            <td>:</td>
            <td>{{ $media->link_media }}</td>
        </tr>
        <tr>
            <td><strong>Periode</strong></td>
            <td>:</td>
            <td>{{ $media->periode ?? '2025-2026' }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="71%">Uraian Dokumen Persyaratan</th>
                <th width="12%">Ada</th>
                <th width="12%">Tidak</th>
            </tr>
        </thead>
        <tbody>
            @foreach($media->dokumen as $index => $doc)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $doc->nama_dokumen }}</td>
                <td class="text-center">
                    @if($doc->status === 'ada') <span class="checklist">&#10003;</span> @endif
                </td>
                <td class="text-center">
                    @if($doc->status === 'tidak') <span class="checklist">&#10003;</span> @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature-wrapper">
        <div class="signature-box">
            <p>Bengkulu, {{ $tanggal }}</p>
            <p><strong>Verifikator,</strong></p>
            <div class="space"></div>
            <p><strong><u>{{ strtoupper($verifikator) }}</u></strong></p>
            <p style="font-size: 10px; color: #333; text-transform: uppercase;">{{ $bidang }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>