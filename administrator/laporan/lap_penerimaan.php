<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penerimaan Barang</title>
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
        <h3 style="text-align:center;">Laporan Penerimaan Barang</h3>
        <table class="table-container">
            <thead>
                <tr>
                <tr>
                    <th>No</th>
                                            <th>Nomor PO Pembelian</th>
                                            <th>Kode Permintaan</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Catatan Kondisi</th>
                                            <th>Keterangan</th>
                                            <th>Tanggal Penerimaan</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'db.php';
                $no = 1;
                $no = 1;

                                        // JOIN agar id_pengurus menampilkan nama pengurus
                                        $query = "SELECT  penerimaan.*,
                                                                      permintaan.kode_permintaan,   
                                                                      pembelian.nomor_po
                                                    FROM 
                                                        penerimaan
                                                    JOIN 
                                                        permintaan ON penerimaan.id_permintaan = permintaan.id_permintaan
                                                    JOIN 
                                                        pembelian ON penerimaan.id_pembelian = pembelian.id_pembelian
                                        ";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                ?>
                    <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['nomor_po']; ?></td>
                                                <td><?= $data['kode_permintaan']; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['catatan_kondisi']; ?></td>
                                                <td><?= $data['keterangan']; ?></td>
                                                <td><?= $data['tanggal_penerimaan']; ?></td>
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