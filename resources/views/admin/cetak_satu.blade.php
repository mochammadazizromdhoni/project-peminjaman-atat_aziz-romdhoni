<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Peminjaman - {{ $peminjaman->user->name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.6; color: #333; background-color: #fff; padding: 20px; }
        .invoice-box { max-width: 650px; margin: auto; padding: 30px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 24px; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #666; }

        .content-wrapper { display: flex; gap: 20px; margin-top: 20px; }
        
        /* Bagian Foto Alat */
        .foto-container { width: 180px; text-align: center; }
        .foto-alat { width: 100%; height: 180px; object-fit: cover; border: 2px solid #eee; border-radius: 8px; }
        .no-foto { width: 100%; height: 180px; background: #f9f9f9; border: 2px dashed #ccc; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #999; border-radius: 8px; }

        /* Tabel Detail */
        .detail-table { flex: 1; }
        table { width: 100%; border-collapse: collapse; }
        th { width: 40%; text-align: left; font-size: 13px; color: #555; padding: 12px 5px; border-bottom: 1px solid #eee; }
        td { text-align: left; font-size: 14px; font-weight: bold; padding: 12px 5px; border-bottom: 1px solid #eee; }

        /* Badge Warna Status */
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 11px; text-transform: uppercase; }
        .bg-menunggu { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .bg-disetujui { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .bg-kembali { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .bg-ditolak { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .footer { margin-top: 50px; display: flex; justify-content: flex-end; }
        .ttd { text-align: center; width: 200px; }
        
        @media print {
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; width: 100%; max-width: 100%; }
            .content-wrapper { display: flex !important; flex-direction: row !important; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-box">
        <div class="header">
            <h2>BUKTI PEMINJAMAN ALAT</h2>
            <p>ID Transaksi: #TRX-{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="content-wrapper">
            <div class="foto-container">
                {{-- LOGIKA BASE64 UNTUK FOTO SATUAN --}}
                @if($peminjaman->alat->foto && file_exists(public_path('storage/' . $peminjaman->alat->foto)))
                    @php
                        $path = public_path('storage/' . $peminjaman->alat->foto);
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    @endphp
                    <img src="{{ $base64 }}" class="foto-alat">
                @else
                    <div class="no-foto">FOTO ALAT TIDAK TERSEDIA</div>
                @endif
                <p style="font-size: 10px; margin-top: 10px; color: #666;">Preview Alat</p>
            </div>

            <div class="detail-table">
                <table>
                    <tr>
                        <th>Peminjam</th>
                        <td>: {{ $peminjaman->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Nama Alat</th>
                        <td>: {{ $peminjaman->alat->nama_alat }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Pinjam</th>
                        <td>: {{ $peminjaman->jumlah }} Unit</td>
                    </tr>
                    <tr>
                        <th>Tgl Pinjam</th>
                        <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tgl Kembali</th>
                        <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td>: 
                            @php
                                $statusClass = 'bg-' . strtolower($peminjaman->status);
                                $statusText = $peminjaman->status;
                                if($peminjaman->status == 'disetujui') $statusText = 'SEDANG DIPINJAM';
                                if($peminjaman->status == 'kembali') $statusText = 'SUDAH DIKEMBALIKAN';
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ strtoupper($statusText) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            <div class="ttd">
                <p>Cirebon, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p style="margin-top: -15px;">Petugas Operasional,</p>
                <br><br><br>
                <p><strong>( ________________ )</strong></p>
            </div>
        </div>
    </div>
</body>
</html>