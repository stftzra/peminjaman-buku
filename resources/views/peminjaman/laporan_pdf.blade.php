<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman Buku</title>
    <style>
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #333; 
            margin: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #444; 
            padding-bottom: 10px; 
        }
        .header h2 { 
            margin: 0; 
            text-transform: uppercase; 
            font-size: 18px;
        }
        .header p { 
            margin: 5px 0 0; 
            font-size: 12px; 
            color: #666;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }
        table th, table td { 
            border: 1px solid #bdc3c7; 
            padding: 10px 8px; 
            text-align: left; 
        }
        table th { 
            background-color: #f8f9fa; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 10px; 
            color: #2c3e50;
        }
        
        .status { 
            padding: 4px 8px; 
            border-radius: 3px; 
            font-size: 9px; 
            text-transform: uppercase; 
            font-weight: bold; 
            display: inline-block;
        }
        .status-kembali { 
            color: #27ae60; 
            background-color: #eafaf1; 
            border: 1px solid #27ae60;
        }
        .status-pinjam { 
            color: #f39c12; 
            background-color: #fef9e7; 
            border: 1px solid #f39c12;
        }
        
        .footer { 
            margin-top: 30px; 
            text-align: right;
        }
        
        .total-box { 
            background: #fdfefe; 
            padding: 15px; 
            border: 1px dashed #7f8c8d; 
            display: inline-block;
            min-width: 200px;
            text-align: center;
        }
        .total-label {
            font-size: 10px;
            color: #7f8c8d;
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }
        .total-amount {
            font-size: 16px; 
            font-weight: bold;
            color: #c0392b; 
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Peminjaman Buku</h2>
        <p>Sistem Informasi Perpustakaan Digital</p>
        <small>Generated at: {{ date('d M Y, H:i') }}</small>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" style="text-align: center;">No</th>
                <th width="20%">Nama Anggota</th>
                <th width="25%">Judul Buku</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="15%">Batas Kembali</th>
                <th width="10%" style="text-align: center;">Status</th>
                <th width="10%" style="text-align: right;">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $p)
            <tr>
                <td style="text-align: center; color: #7f8c8d;">{{ $key + 1 }}</td>
                <td style="font-weight: bold;">{{ $p->anggota->nama }}</td>
                <td>{{ $p->buku->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                <td style="text-align: center;">
                    <span class="status {{ in_array(strtolower($p->status), ['kembali', 'dikembalikan']) ? 'status-kembali' : 'status-pinjam' }}">
                        {{ $p->status }}
                    </span>
                </td>
                <td style="text-align: right; font-family: 'Courier', monospace;">
                    {{ $p->denda > 0 ? 'Rp '.number_format($p->denda, 0, ',', '.') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="total-box">
            <span class="total-label">Total Denda Terkumpul</span>
            <span class="total-amount">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
        </div>
    </div>

</body>
</html>