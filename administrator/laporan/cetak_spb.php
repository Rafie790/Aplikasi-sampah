<?php
require 'db.php';

// ================== GET ID ==================
$id_permintaan = $_GET['id_permintaan'] ?? null;
if(!$id_permintaan){ die("ID Permintaan tidak ditemukan!"); }

// ================== Header Permintaan ==================
$qHead = mysqli_query($db,"SELECT * FROM permintaan WHERE id_permintaan='$id_permintaan' LIMIT 1");
$head = mysqli_fetch_assoc($qHead);

// ================== Detail Barang ==================
$qBarang = mysqli_query($db,
    "SELECT * FROM permintaan WHERE id_permintaan='$id_permintaan'"
);

// ================== NOMOR SPB ==================
$kode = "SPB";
$tahun = date("Y");
$cek = mysqli_query($db,"SELECT id_permintaan FROM permintaan ORDER BY id_permintaan DESC LIMIT 1");
$last = mysqli_fetch_assoc($cek);
$next = $last ? intval($last['id_permintaan'])+1 : 1;

$nomor_spb = sprintf("%s-%s-%05d",$kode,$tahun,$next);
$tgl_spb   = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SPB - SURAT PERMINTAAN BARANG</title>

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

<!-- ======================= HEADER TETAP PUNYA ANDA ====================== -->
<div class="report-header">
    <img src="laporan/bumn.png" alt="Logo">
    <div class="header-text">
        <h2>PT. PERTAMINA (Persero)</h2>
        <h1>PT Pertamina EP Tanjung Field</h1>
        <p>Jl. Murung Pudak No 1, Belimbing, Kec. Tanjung, Tabalong, Kalimantan Selatan</p>
    </div>
    <img src="laporan/ptm.png" alt="Logo">
</div>
<hr class="separator">

<!-- ======================= JUDUL DOKUMEN ====================== -->
<h3 style="text-align:center;margin-bottom:0;">SURAT PERMINTAAN BARANG (SPB)</h3>
<p style="text-align:center;margin-top:3px;">
    Nomor: <b><?= $nomor_spb ?></b> &nbsp; | &nbsp; Tanggal: <b><?= $tgl_spb ?></b>
</p>

<!-- ======================= INFORMASI PERMINTAAN (NO TABLE) ====================== -->
<div class="info-text" style="margin-top:15px;">
    <p><b>Kode Permintaan :</b> <?= $head['kode_permintaan'] ?></p>
    <p><b>Tanggal Permintaan :</b> <?= date("d-m-Y",strtotime($head['tanggal_permintaan'])) ?></p>
    <p><b>Status Persetujuan :</b> <?= $head['status_persetujuan'] ?></p>
</div>

<br><b>Rincian Barang:</b>

<!-- ======================= TABEL BARANG ====================== -->
<div class="table-items">
<table>
<thead>
<tr>
    <th>No</th>
    <th>Kode / Nama Perangkat</th>
    <th>Nama Perangkat</th>
    <th>QTY</th>
    <th>Estimasi Harga</th>
    <th>Subtotal</th>
</tr>
</thead>

<tbody>
<?php 
$no=1; 
$total=0;
while($b=mysqli_fetch_assoc($qBarang)){ 
$sub=$b['kuantitas']*$b['estimasi_harga_satuan'];
$total += $sub;
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $b['kode_perangkat']." / ".$b['nama_perangkat'] ?></td>
    <td><?= $b['nama_perangkat'] ?></td>
    <td><?= $b['kuantitas'] ?></td>
    <td>Rp <?= number_format($b['estimasi_harga_satuan'],0,",",".") ?></td>
    <td>Rp <?= number_format($sub,0,",",".") ?></td>
</tr>
<?php } ?>
</tbody>

<tfoot>
<tr>
    <th colspan="5" style="text-align:right;">Total Pengajuan</th>
    <th><b>Rp <?= number_format($total,0,",",".") ?></b></th>
</tr>
</tfoot>

</table>
</div>

<!-- ======================= CATATAN DOKUMEN ======================= -->
<div style="margin-top:35px; font-size:13px; line-height:1.5; text-align:justify;">
    <strong>Catatan :</strong>  
    Mohon lampirkan spesifikasi teknis lengkap apabila permintaan merupakan perangkat baru
    atau upgrade. Permintaan yang telah disetujui wajib dilengkapi proses pengadaan serta
    Berita Acara Serah Terima (BAST) pada saat penerimaan barang.
</div>



<br><br>

<!-- SIGNATURE -->
<div class="signatures" style="margin-top:45px; display:flex; justify-content:space-between; width:100%;">
    
    <div class="sign-box" style="width:45%; text-align:center;">
        <div class="sign-title" style="font-weight:bold;">Diajukan oleh,</div>
        <div class="sign-role">Administrator</div>
        <br><br><br> <!-- ruang tanda tangan -->
        <div class="sign-name" style="font-weight:bold; text-decoration:underline;">
            
        </div>
        <div class="sign-role">(..............................)</div>
    </div>

    <div class="sign-box" style="width:45%; text-align:center;">
        <div class="sign-title" style="font-weight:bold; margin-bottom:6px;">Disetujui oleh,</div>
        


        <div class="sign-role">Pimpinan </div>
        <br><br><br> <!-- ruang tanda tangan -->
        <div class="sign-name" style="font-weight:bold; text-decoration:underline;">
            
        </div>
        <div class="sign-role">(..............................)</div>
    </div>

</div>





</div>
</body>
</html>
