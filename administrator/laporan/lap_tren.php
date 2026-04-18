<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tren Permintaan Aset (Time-Series)</title>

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

    .report-header img {width: 150px;}

    .header-text {text-align:center;}
    .header-text h1 {margin:0;font-size:20px;}
    .header-text h2 {margin:4px 0;font-size:18px;}
    .header-text p {font-size:13px;margin:0;}

    .separator {height:2px;background:black;margin:15px 0;}

    .ttd {margin-top:40px;width:100%;display:flex;justify-content:flex-end;}
    .ttd-box {width:260px;text-align:left;}
</style>

<!-- ❗ Tambahkan Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>



<body onload="window.print()">
<div class="container">

    <div class="report-header">
        <img src="laporan/bumn.png">
        <div class="header-text">
            <h2>PT. PERTAMINA (Persero)</h2>
            <h1>PT Pertamina EP Tanjung Field</h1>
            <p>Jl. Murung Pudak No 1, Belimbing, Tabalong – Kalimantan Selatan</p>
        </div>
        <img src="laporan/ptm.png">
    </div>

    <hr class="separator">

    <h3 style="text-align:center;">Laporan Tren Permintaan Aset (Time-Series)</h3>


<?php
include 'db.php';

$query = "SELECT DATE_FORMAT(tanggal_permintaan,'%Y-%m') AS periode,
       COUNT(id_permintaan) AS total_permintaan,
       SUM(total_estimasi_biaya) AS total_biaya
FROM permintaan
GROUP BY periode
ORDER BY periode ASC
";

$result = $db->query($query);

$label=[]; 
$jumlah=[]; 

while($d=$result->fetch_assoc()){
    $label[]="'".$d['periode']."'";
    $jumlah[]=$d['total_permintaan'];
}
?>

<!-- ====== GRAFIK GARIS MENGGANTIKAN TABEL ====== -->
<canvas id="grafikPermintaan" height="120"></canvas>

<script>
const ctx = document.getElementById("grafikPermintaan");

new Chart(ctx, {
    type: "line",
    data: {
        labels: [<?= implode(",", $label); ?>],
        datasets: [{
            label: "Jumlah Permintaan",
            data: [<?= implode(",", $jumlah); ?>],
            borderWidth: 3,
            borderColor: "blue",
            tension: 0.3,
            fill: true,
            backgroundColor: "rgba(0,0,255,.08)"
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:true}},
        scales:{y:{beginAtZero:true}}
    }
});
</script>



<!-- ====================== Tanda tangan (TIDAK DIUBAH) ====================== -->
<div class="ttd">
    <div class="ttd-box">
        <p>Mengetahui,</p>
        <p>Tabalong, <?= date("d F Y") ?></p>
        <p><b>Pimpinan</b></p>
        <br><br><br>
        <p>(.....................)</p>
    </div>
</div>

</div>
</body>

<script> window.print(); </script>
</html>
