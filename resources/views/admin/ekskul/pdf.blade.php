<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Kegiatan Ekstrakurikuler</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background-color: #0f172a; color: #ffffff; font-weight: bold; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Kegiatan Ekstrakurikuler</h2>
        <p>Program Studi Sistem Informasi S-1 — Universitas Pamulang</p>
        <p>Mahasiswa: Ahmad Surya Pratama (NIM: 251011701082)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">ID</th>
                <th width="15%">Gambar</th>
                <th width="27%">Nama Kegiatan</th>
                <th width="12%">Hari</th>
                <th width="16%">Waktu</th>
                <th width="22%">Pembina</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskuls as $item)
                <tr>
                    <td>#{{ $item->id_kegiatan }}</td>
                    <td>
                        @if($item->gambar && file_exists(public_path($item->gambar)))
                            <img src="{{ public_path($item->gambar) }}" width="60" height="45" style="object-fit: cover;">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $item->nama_kegiatan }}</strong></td>
                    <td>{{ $item->hari }}</td>
                    <td>{{ $item->waktu }}</td>
                    <td>{{ $item->pembina }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y H:i') }} WIB</p>
    </div>
</body>
</html>