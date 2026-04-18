<?php require_once "../includes/db.php"; ?>

<style>
    body {
        background: #f5f6fa !important;
        color: #333 !important;
    }

    /* ======== CARD LIGHT ======== */
    .card-light {
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 1px solid rgba(0,0,0,0.06) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: .25s ease;
    }

    .card-light:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: rgba(0,123,255,0.25);
    }

    /* Stats Icon */
    .stats-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef3ff;
    }

    /* Section Title */
    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        margin-top: 25px;
    }

    /* Chart Card */
    .chart-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        padding: 20px;
        margin-top: 30px;
        transition: .25s ease;
    }

    .chart-card:hover {
        border-color: #0d6efd;
        box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    }

    h5.chart-title {
        color: #2d3436;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .chart-card {
    max-width: 2000px;       /* LEBIH KECIL & RAPI */
    margin: 30px auto;      /* TENGAH */
    padding: 18px;
}

.chart-card canvas {
    max-height: 320px !important; /* UKURAN SEDANG */
}

</style>

<main role="main" class="main-content">
    <div class="container-fluid">

        <!-- WELCOME MESSAGE -->
        <div class="row justify-content-center mt-3">
            <div class="col-12">
                <h2 class="section-title">
                    Selamat Datang,
                    <span style="color:#0d6efd;"><u><?php echo $_SESSION['nama']; ?></u></span><br>
                    di Aplikasi <span style="color:#ff4d4d;">Manajemen Perangkat ICT</span><br>
                    PT Pertamina EP Tanjung Field
                </h2>
                <hr style="border-color: rgba(0,0,0,0.1);">
            </div>
        </div>

        <!-- STATISTIC WIDGETS -->
        <div class="row g-4 mt-2">

            <!-- Karyawan -->
            <div class="col-md-4">
                <div class="card card-light p-3">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <div class="stats-icon">
                                <i class="fe fe-users text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="col">
                            <?php $total = mysqli_num_rows(mysqli_query($db, "SELECT * FROM karyawan")); ?>
                            <p class="small mb-1 text-muted">Total Karyawan</p>
                            <h3 class="mb-0 fw-bold text-primary"><?php echo $total; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemeliharaan -->
            <div class="col-md-4">
                <div class="card card-light p-3">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <div class="stats-icon">
                                <i class="fe fe-tool text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="col">
                            <?php $pm = mysqli_num_rows(mysqli_query($db, "SELECT * FROM pemeliharaan")); ?>
                            <p class="small mb-1 text-muted">Total Pemeliharaan</p>
                            <h3 class="mb-0 fw-bold text-warning"><?php echo $pm; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penempatan -->
            <div class="col-md-4">
                <div class="card card-light p-3">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <div class="stats-icon">
                                <i class="fe fe-map-pin text-danger fs-4"></i>
                            </div>
                        </div>
                        <div class="col">
                            <?php $ds = mysqli_num_rows(mysqli_query($db, "SELECT * FROM penempatan")); ?>
                            <p class="small mb-1 text-muted">Total Penempatan</p>
                            <h3 class="mb-0 fw-bold text-danger"><?php echo $ds; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- END WIDGET ROW -->

        <!-- ========== GRAFIK 1 ========== -->
        <div class="chart-card mt-5">
            <h5 class="chart-title">📊 Grafik Pemeliharaan ICT</h5>
            <canvas id="grafikPemeliharaan" height="50"></canvas>
        </div>

        <!-- ========== GRAFIK 2 ========== -->
        <div class="chart-card mt-4">
            <h5 class="chart-title">📈 Grafik Permintaan ICT</h5>
            <canvas id="grafikPermintaan" height="50"></canvas>
        </div>

    </div>
</main>



<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<?php
require_once "../includes/db.php";
/* ======  GRAFIK PEMELIHARAAN ====== */

$q1 = mysqli_query($db,"SELECT DATE_FORMAT(tanggal_selesai,'%Y-%m') AS bulan, COUNT(*) AS total
    FROM pemeliharaan
    GROUP BY DATE_FORMAT(tanggal_selesai,'%Y-%m')
    ORDER BY bulan ASC
");

$labelPemeliharaan = [];
$dataPemeliharaan  = [];

while($r = mysqli_fetch_assoc($q1)){
    $labelPemeliharaan[] = $r['bulan'];
    $dataPemeliharaan[]  = $r['total'];
}


/* ======  GRAFIK PERMINTAAN ====== */

$q2 = mysqli_query($db,"SELECT DATE_FORMAT(tanggal_persetujuan,'%Y-%m') AS bulan, COUNT(*) AS total
    FROM permintaan
    WHERE status_persetujuan='Approved'
    GROUP BY DATE_FORMAT(tanggal_persetujuan,'%Y-%m')
    ORDER BY bulan ASC
");

$labelPermintaan = [];
$dataPermintaan  = [];

while($r = mysqli_fetch_assoc($q2)){
    $labelPermintaan[] = $r['bulan'];
    $dataPermintaan[]  = $r['total'];
}
?>

<script>
    /* ========= GRAFIK PEMELIHARAAN ========= */
new Chart(document.getElementById('grafikPemeliharaan'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labelPemeliharaan) ?>,
        datasets: [{
            label: 'Total Pemeliharaan',
            data: <?= json_encode($dataPemeliharaan) ?>,
            borderColor: '#0d6efd',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    }
});

/* ========= GRAFIK PERMINTAAN ========= */
new Chart(document.getElementById('grafikPermintaan'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labelPermintaan) ?>,
        datasets: [{
            label: 'Total Permintaan ICT',
            data: <?= json_encode($dataPermintaan) ?>,
            borderColor: '#ff4d4d',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    }
});

</script>