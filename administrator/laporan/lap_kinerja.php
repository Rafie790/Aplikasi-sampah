<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kinerja Teknisi</title>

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
        <img src="laporan/bumn.png">
        <div class="header-text">
            <h2>PT. PERTAMINA (Persero)</h2>
            <h1>PT PERTAMINA EP TANJUNG FIELD</h1>
            <p>Jl. Murung Pudak No 1, Belimbing, Kec. Tj., Kabupaten Tabalong, Kalimantan Selatan 71571</p>
        </div>
        <img src="laporan/ptm.png">
    </div>

    <hr class="separator">

    <h3 style="text-align:center;margin-top:10px;">Laporan Kinerja Teknisi</h3>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Teknisi</th>
            <th>Jumlah Tugas</th>
            <th>Jumlah Selesai</th>
            <th>Total Biaya</th>
            <th>Rata-rata Durasi (hari)</th>
        </tr>
        </thead>

        <tbody>
        <?php
        include 'db.php';
        $no = 1;

        // 📌 Query Laporan Kinerja Teknisi sudah benar & diperluas
        $query = "SELECT 
            t.id_teknisi,
            t.nama_teknisi,
            t.foto,
            COUNT(pm.id_pemeliharaan) AS total_tugas,
            SUM(CASE WHEN pm.status_penyelesaian='Selesai' THEN 1 END) AS selesai,
            SUM(pm.biaya) AS total_biaya,
            AVG(DATEDIFF(pm.tanggal_selesai, pm.tanggal_mulai)) AS rata_durasi
        FROM teknisi t
        LEFT JOIN pemeliharaan pm ON t.id_teknisi = pm.id_teknisi
        GROUP BY t.id_teknisi
        ORDER BY selesai DESC
        ";

        $result = $db->query($query);

        while ($d = $result->fetch_assoc()) {
        ?>
        <tr>
            <td style="text-align:center"><?= $no++; ?></td>
            <td style="text-align:center;">
                <?php if($d['foto']){ ?>
                    <img src="../uploads/teknisi/<?= $d['foto']; ?>" width="45" style="border-radius:5px;">
                <?php } else { echo "—"; } ?>
            </td>
            <td><?= $d['nama_teknisi']; ?></td>
            <td style="text-align:center;"><?= $d['total_tugas'] ?: 0; ?></td>
            <td style="text-align:center;"><?= $d['selesai'] ?: 0; ?></td>
            <td>Rp <?= number_format($d['total_biaya'],0,',','.'); ?></td>
            <td style="text-align:center;"><?= number_format($d['rata_durasi'],1); ?> hari</td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- ==================== Tanda Tangan ==================== -->
    <div class="ttd">
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <p>Tabalong, <?= date("d F Y"); ?></p>
            <p><b>Pimpinan</b></p>
            <br><br><br>
            <p>(.....................................)</p>
        </div>
    </div>

</div>

</body>
</html>
