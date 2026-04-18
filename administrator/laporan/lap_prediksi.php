<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Prediksi Kebutuhan Aset (Forecasting)</title>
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
        <h3 style="text-align:center;">Laporan Prediksi Kebutuhan Aset (Forecasting)</h3>

        <table class="table-container">
<thead>
<tr>
    <th>No</th>
    <th>Kode Perangkat</th>
    <th>Nama Perangkat</th>
    <th>Kategori</th>
    <th>Umur (Tahun)</th>
    <th>Kondisi</th>
    <th>Frekuensi Pemeliharaan</th>
    <th>Prediksi Kebutuhan</th>
</tr>
</thead>

<tbody>
<?php
include '../includes/db.php';
$no = 1;

$query = "SELECT 
    p.id_perangkat,
    p.kode_perangkat,
    p.nama_perangkat,
    p.kategori,
    p.kondisi,
    TIMESTAMPDIFF(YEAR, p.tanggal_perolehan, CURDATE()) AS umur,
    COUNT(pm.id_pemeliharaan) AS total_pm
FROM perangkat p
LEFT JOIN pemeliharaan pm ON p.id_perangkat = pm.id_perangkat
GROUP BY p.id_perangkat
ORDER BY umur DESC, total_pm DESC
";

$result = mysqli_query($db,$query);

while($d = mysqli_fetch_assoc($result)){

    // LOGIKA FORECASTING
    if($d['umur'] >= 4 || $d['kondisi'] == 'Rusak'){
        $prediksi = "<span class='bad'>Ganti Tahun Depan</span>";
    }
    elseif($d['umur'] >= 3 || $d['total_pm'] >= 3){
        $prediksi = "<span class='warn'>Rencana Pengadaan</span>";
    }
    else{
        $prediksi = "<span class='good'>Masih Layak</span>";
    }
?>
<tr>
    <td class="text-center"><?= $no++; ?></td>
    <td><?= $d['kode_perangkat']; ?></td>
    <td><?= $d['nama_perangkat']; ?></td>
    <td><?= $d['kategori']; ?></td>
    <td class="text-center"><?= $d['umur']; ?> Th</td>
    <td class="text-center"><?= $d['kondisi']; ?></td>
    <td class="text-center"><?= $d['total_pm']; ?> kali</td>
    <td class="text-center"><?= $prediksi; ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<br><br>
<strong>Catatan:</strong><br>
Laporan prediksi kebutuhan aset ini digunakan sebagai dasar perencanaan
pengadaan dan anggaran tahunan dengan mempertimbangkan umur perangkat,
kondisi, serta riwayat pemeliharaan yang telah dilakukan.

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
