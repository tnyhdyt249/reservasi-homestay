<!DOCTYPE html>
<html>
<head>
    <title>Laporan Okupansi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Laporan Okupansi Hotel/Homestay</h2>
    <p>Periode: {{ $bulan }}/{{ $tahun }} | Total Kamar Aktif: {{ $totalKamar }} | Tingkat Okupansi: <strong>{{ $tingkatOkupansi }}%</strong></p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Malam</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $t)
            <tr>
                <td>{{ $t->kode_booking }}</td>
                <td>{{ $t->user->name }}</td>
                <td>{{ $t->room->nomor_kamar }}</td>
                <td>{{ $t->check_in_date }}</td>
                <td>{{ $t->check_out_date }}</td>
                <td>{{ $t->total_malam }}</td>
                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top: 15px;"><strong>Total Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></p>
</body>
</html>