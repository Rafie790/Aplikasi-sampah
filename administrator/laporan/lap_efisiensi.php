<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Efisiensi Pemeliharaan</title>
 <style>
        body {font-family: Arial, sans-serif;}

        @media print {
            body {margin:0; padding:0;}
            .container {margin: 10px auto; padding: 10px;}
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
            background: #fff;
        }

        .report-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .report-header img {
            width: 150px;
        }

        .header-text {text-align: center;}
        .header-text h1 {font-size: 20px; margin: 0;}
        .header-text h2 {margin: 6px 0 4px; font-size: 18px;}
        .header-text p {margin: 0; font-size: 13px;}

        .separator {height:2px;background:black;margin:15px 0;}

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border:1px solid black;
            padding: 7px;
        }

        th {text-align:center; background:#f2f2f2;}
        td {font-size:14px;}

        tr:nth-child(even){background:#fafafa;}

        .ttd {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-box {
            text-align: left;
            width: 260px;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <div class="report-header">
            <img src="laporan/bumn.png" alt="Logo">
            <div class="header-text">
                <h2>PT. PERTAMINA (Persero)</h2>
                <h1>PT Pertamina EP Tanjung Field</h1>
                <p>Jl. Murung Pudak No 1, Belimbing, Kec. Tj., Kabupaten Tabalong, Kalimantan Selatan 71571</p>
            </div>
            <img src="laporan/ptm.png" alt="Logo">
        </div>
        <hr class="separator">
        <h3 style="text-align:center;">Laporan Efisiensi Pemeliharaan</h3>
        <center><small>(Perbandingan Jadwal vs Realisasi)</small></center>

        <table class="table-container">
<thead>
<tr>
    <th>No</th>
    <th>Kode Perangkat</th>
    <th>Nama Perangkat</th>
    <th>Teknisi</th>
    <th>Tgl Dijadwalkan</th>
    <th>Tgl Selesai</th>
    <th>Selisih (Hari)</th>
    <th>Status Efisiensi</th>
</tr>
</thead>

<tbody>
<?php
include '../includes/db.php';
$no=1;

$query = "
SELECT 
    pr.kode_perangkat,
    pr.nama_perangkat,
    t.nama_teknisi,
    j.tanggal_dijadwalkan,
    pm.tanggal_selesai,
    DATEDIFF(pm.tanggal_selesai, j.tanggal_dijadwalkan) AS selisih
FROM penjadwalan j
JOIN pemeliharaan pm ON j.id_jadwal = pm.id_jadwal
JOIN perangkat pr ON j.id_perangkat = pr.id_perangkat
LEFT JOIN teknisi t ON pm.id_teknisi = t.id_teknisi
WHERE pm.status_penyelesaian = 'Selesai'
ORDER BY selisih DESC
";

$result = mysqli_query($db,$query);

while($d=mysqli_fetch_assoc($result)){
    
    // LOGIKA EFISIENSI
    if($d['selisih'] == 0){
        $status = "<span class='good'>Tepat Waktu</span>";
    }elseif($d['selisih'] < 0){
        $status = "<span class='good'>Lebih Cepat</span>";
    }else{
        $status = "<span class='bad'>Terlambat</span>";
    }
?>
<tr>
    <td class="text-center"><?= $no++; ?></td>
    <td><?= $d['kode_perangkat']; ?></td>
    <td><?= $d['nama_perangkat']; ?></td>
    <td><?= $d['nama_teknisi']; ?></td>
    <td class="text-center"><?= $d['tanggal_dijadwalkan']; ?></td>
    <td class="text-center"><?= $d['tanggal_selesai']; ?></td>
    <td class="text-center"><?= $d['selisih']; ?> hari</td>
    <td class="text-center"><?= $status; ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<br><br>
<strong>Catatan:</strong><br>
Laporan ini digunakan untuk mengevaluasi tingkat efisiensi pelaksanaan pemeliharaan
perangkat ICT berdasarkan kesesuaian antara jadwal yang direncanakan dengan realisasi
pelaksanaan di lapangan.

        <!-- ======= Bagian tanda tangan (TIDAK DIUBAH) ======= -->
        <div style="width:100%; margin-top:50px; display:flex; justify-content:flex-end;">
            <div style="text-align:left; width:300px;">
                <p>Mengetahui,</p>
                <p>Tabalong, <?= date("d F Y") ?></p>
                <p><b>Pimpinan</b></p>
                <br><br><br>
                <p>(...................)</p>
            </div>
        </div>

    </div>

</body>

<script>
    window.print();
</script>

</html>
