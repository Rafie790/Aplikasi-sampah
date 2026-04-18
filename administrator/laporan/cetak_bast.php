<?php
require 'db.php';

// ================== GET ID ==================
$id_penerimaan = $_GET['id_penerimaan'] ?? null;
if(!$id_penerimaan){ die("ID Penerimaan tidak ditemukan!"); }

// ================== Header Penerimaan ==================
$qHead = mysqli_query($db," SELECT p.*, per.nama_perangkat, pr.kode_permintaan, pb.nomor_po
    FROM penerimaan p
    JOIN perangkat per ON p.id_perangkat = per.id_perangkat
    JOIN permintaan pr ON p.id_permintaan = pr.id_permintaan
    JOIN pembelian pb ON p.id_pembelian = pb.id_pembelian
    WHERE p.id_penerimaan='$id_penerimaan'
    LIMIT 1
");
$head = mysqli_fetch_assoc($qHead);

// ================== Detail Barang multiple ==================
$qBarang = mysqli_query($db,"SELECT dp.*, per.nama_perangkat, per.kode_perangkat
    FROM detail_permintaan dp
    JOIN perangkat per ON dp.id_perangkat = per.id_perangkat
    WHERE dp.id_permintaan = '{$head['id_permintaan']}'
");

// ================== NOMOR BAST acak ==================
$nomor_bast = "BAST-" . strtoupper(substr(md5(time()),0,6));
$tgl_bast   = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>BERITA ACARA SERAH TERIMA (BAST)</title>

<style>
body{font-family:Arial;background:#fff;}
.info-text p{margin:3px 0;font-size:14px;}
.table-items table{width:100%;border-collapse:collapse;margin-top:10px}
.table-items th,.table-items td{border:1px solid #000;padding:7px;font-size:13px}
.table-items th{background:#ededed;text-align:center;}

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

<!-- ======================= HEADER TETAP ====================== -->
<div class="report-header">
    <img src="laporan/bumn.png" alt="Logo">
    <div class="header-text">
        <h2>PT. PERTAMINA (Persero)</h2>
        <h1>PT Pertamina EP Tanjung Field</h1>
        <p>Jl. Murung Pudak No.1, Belimbing, Tabalong, Kalsel</p>
    </div>
    <img src="laporan/ptm.png" alt="Logo">
</div>
<hr class="separator">

<!-- ======================= JUDUL ====================== -->
<h3 style="text-align:center;margin-bottom:0;">BERITA ACARA SERAH TERIMA (BAST)</h3>
<p style="text-align:center;margin-top:3px;">
    Nomor: <b><?= $nomor_bast ?></b>  &nbsp; | &nbsp;  Tanggal: <b><?= $tgl_bast ?></b>
</p>

<!-- ======================= CATATAN PEMBUKA ====================== -->
<div style="margin-top:30px; font-size:14px; text-align:justify;">
    <b>Catatan :</b>  
    Pada hari ini tanggal <b><?= date("d F Y") ?></b> telah dilakukan serah terima barang ICT
    yang diajukan melalui permintaan nomor <b><?= $head['kode_permintaan'] ?></b>,
    dengan rincian barang berikut ini:
</div>

<br><b>Rincian Barang:</b>

<!-- ======================= TABEL BARANG ====================== -->
<div class="table-items">
<table>
<thead>
<tr>
    <th>No</th>
    <th>Kode / Nama Perangkat</th>
    <th>Spesifikasi Diminta</th>
    <th>QTY</th>
    <th>Kondisi Saat Diterima</th>
</tr>
</thead>

<tbody>
<?php 
$no=1;
while($b=mysqli_fetch_assoc($qBarang)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $b['kode_perangkat']." / ".$b['nama_perangkat'] ?></td>
    <td><?= $b['spesifikasi_diminta'] ?></td>
    <td><?= $b['kuantitas'] ?></td>
    <td><?= $b['catatan_kondisi'] ?? "-" ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<!-- ======================= CATATAN PENUTUP ====================== -->
<div style="margin-top:30px; font-size:14px; text-align:justify;">
    Barang telah diperiksa dan diterima dalam kondisi: 
    <b><?= $head['catatan_kondisi'] ?? "Baik" ?></b>.
    Segala kerusakan atau kehilangan setelah dokumen ditandatangani
    menjadi tanggung jawab pihak penerima barang.
</div>

<br><br>

<!-- ======================= SIGNATURE ====================== -->
<div class="signatures" style="margin-top:45px; display:flex; justify-content:space-between; width:100%;">

    <div class="sign-box" style="width:45%; text-align:center;">
        <div class="sign-title"><b>Pihak Penyerah</b></div>
        <br><br><br><br>
        <div class="sign-role" style="font-weight:bold;">(................................)</div>
    </div>

    <div class="sign-box" style="width:45%; text-align:center;">
        <div class="sign-title"><b>Pihak Penerima</b></div>
        <br><br><br><br>
        <div class="sign-role" style="font-weight:bold;">(................................)</div>
    </div>

</div>

</div>
</body>
</html>
