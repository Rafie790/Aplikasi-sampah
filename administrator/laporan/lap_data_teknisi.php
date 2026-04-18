<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Teknisi</title>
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
        <h3 style="text-align:center;">Laporan Data Teknisi</h3>
        <table class="table-container">
            <thead>
                <tr>
                <tr>
                    <th>No</th>
                                            <th>Foto</th>
                                            <th>Nama Teknisi</th>
                                            <th>Bidang Keahlian</th>
                                            <th>No HP</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Tanggal Bergabung</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'db.php';
                $no = 1;
                $no = 1;

                                        // JOIN agar id_pengurus menampilkan nama pengurus
                                        $query = "SELECT * FROM teknisi
                                        ";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                ?>
                    <tr>
                                                <td><?= $no++; ?></td>

                                                <!-- Foto -->
                                                <td>
                                                    <?php if (!empty($data['foto'])) { ?>
                                                        <img src="../uploads/teknisi/<?= $data['foto']; ?>" width="50" class="img-thumbnail">
                                                    <?php } else { ?>
                                                        <span class="text-muted">Tidak Ada</span>
                                                    <?php } ?>
                                                </td>

                                                <td><?= $data['nama_teknisi']; ?></td>
                                                <td><?= $data['bidang_keahlian']; ?></td>
                                                <td><?= $data['no_hp']; ?></td>
                                                <td><?= $data['email']; ?></td>
                                                <td><?= $data['status']; ?></td>
                                                <td><?= $data['tanggal_bergabung']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
          <!-- ======= Tambahan bagian tanda tangan ======= -->
        <div style="width:100%; margin-top:50px; display:flex; justify-content:flex-end;">

            <div style="text-align:lift; width:300px;">
                <p>Mengetahui,</p>
                <p>Tabalong, <?= date("d F Y") ?></p>
                <p><b>Pimpinan</b></p>
                <br><br><br>
                <p>(...................)</p>
            </div>

        </div>
        <!-- ======= Akhir Tambahan ======= -->
    </div>
</body>

<script>
    window.print();
</script>

</html>