<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Seluruh Peminjaman</title>
    <style>
        body { font-family: sans-serif; padding: 10px; color: #333; }
        h1 { text-align: center; margin-bottom: 5px; text-transform: uppercase; font-size: 20px; }
        .info-cetak { text-align: center; font-size: 10px; color: #666; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        
        /* Ukuran foto agar pas di kertas */
        .img-alat { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; display: block; margin: 0 auto; }
        .no-img { font-size: 8px; color: #999; text-align: center; font-style: italic; }
        
        /* Warna Status */
        .status-menunggu { color: #b45309; font-weight: bold; }
        .status-disetujui { color: #1d4ed8; font-weight: bold; }
        .status-kembali { color: #15803d; font-weight: bold; }
        .status-ditolak { color: #b91c1c; font-weight: bold; }

        @media print {
            body { padding: 0; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <h1>LAPORAN RIWAYAT PEMINJAMAN ALAT</h1>
    <div class="info-cetak">Dicetak pada: {{ date('d-m-Y H:i') }}</div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 80px;">Foto</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th style="width: 40px;">Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $index => $p)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @if($p->alat->foto && file_exists(public_path('storage/' . $p->alat->foto)))
                        @php
                            // Mengubah foto menjadi Base64 agar pasti muncul saat diprint
                            $path = public_path('storage/' . $p->alat->foto);
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        @endphp
                        <img src="{{ $base64 }}" class="img-alat">
                    @else
                        <div class="no-img">Tidak ada foto</div>
                    @endif
                </td>
                <td>
                    <strong>{{ $p->user->name }}</strong><br>
                    <span style="font-size: 9px; color: #666;">{{ $p->user->email }}</span>
                </td>
                <td>{{ $p->alat->nama_alat }}</td>
                <td style="text-align: center;">{{ $p->jumlah }}</td>
                <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                <td style="text-align: center;">
                    @php
                        $statusClass = '';
                        $statusLabel = $p->status;
                        
                        if($p->status == 'menunggu') $statusClass = 'status-menunggu';
                        elseif($p->status == 'disetujui') { $statusClass = 'status-disetujui'; $statusLabel = 'DIPINJAM'; }
                        elseif($p->status == 'kembali') { $statusClass = 'status-kembali'; $statusLabel = 'SELESAI'; }
                        elseif($p->status == 'ditolak') $statusClass = 'status-ditolak';
                    @endphp
                    <span class="{{ $statusClass }}">{{ strtoupper($statusLabel) }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>