<style>
    /* === GLOBAL LIGHT MODE === */
    body {
        background: #f5f6fa;
        color: #2d3436;
    }

    .page-title {
        font-weight: 700;
        color: #2c3e50;
    }

    .report-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        padding: 18px;
        transition: all .25s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .report-card:hover {
        transform: translateY(-5px);
        border-color: #0d6efd;
        box-shadow: 0 10px 24px rgba(0,0,0,0.08);
    }

    .icon-badge {
        width: 42px;
        height: 42px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        font-size: 18px;
        color: white;
        font-weight: bold;
    }

    .label-text a {
        font-size: 15px;
        color: #2c3e50;
        text-decoration: none;
        font-weight: 600;
    }

    .label-text a:hover {
        color: #0d6efd;
        text-decoration: underline;
    }
</style>

<main role="main" class="main-content">
<div class="container-fluid">

    <!-- HEADER -->
    <div class="row justify-content-center mb-3">
        <div class="col-12 text-left">
            <h2 class="h5 page-title">📄 Info Laporan</h2>
            <p class="text-muted">Pilih jenis laporan yang ingin dicetak atau dilihat.</p>
        </div>
    </div>

    <!-- LIST KATEGORI LAPORAN -->
    <div class="row">

        <!-- === TEMPLATE CARD ===
            gunakan warna berbeda agar lebih mudah dibedakan
            bg-primary, bg-success, bg-warning, bg-danger, bg-info, bg-dark
        -->

        <!-- Laporan Teknisi -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-primary">
                            <i class="fe fe-users"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_data_teknisi">Laporan Data Teknisi</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Data Karyawan -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-info">
                            <i class="fe fe-user-check"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_data_karyawan">Laporan Data Karyawan</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Data Perangkat -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-success">
                            <i class="fe fe-monitor"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_data_perangkat">Laporan Data Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mutasi / Penempatan -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-warning">
                            <i class="fe fe-map-pin"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_mutasi">Laporan Mutasi / Penempatan Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Pemeliharaan -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-danger">
                            <i class="fe fe-tool"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_jadwal">Laporan Jadwal Pemeliharaan Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permintaan Pembelian -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-secondary">
                            <i class="fe fe-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_permintaan">Laporan Permintaan Pembelian Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pembelian Perangkat -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-dark">
                            <i class="fe fe-credit-card"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_pembelian">Laporan Pembelian Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penerimaan Barang -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-primary">
                            <i class="fe fe-package"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_penerimaan">Laporan Penerimaan Barang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Pemeliharaan -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-success">
                            <i class="fe fe-refresh-cw"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_riwayat">Laporan Riwayat Pemeliharaan Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kinerja Teknisi -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-info">
                            <i class="fe fe-trending-up"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_kinerja">Laporan Kinerja Teknisi</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analisis Umur & Kondisi -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-danger">
                            <i class="fe fe-alert-circle"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_analisis">Laporan Analisis Umur & Kondisi Perangkat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tren Permintaan Time-Series -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-warning">
                            <i class="fe fe-pie-chart"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_tren">Laporan Tren Permintaan Aset (Time-Series)</a>
                    </div>
                </div>
            </div>
        </div>

                <!-- Laporan Efisiensi Pemeliharaan -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-warning">
                            <i class="fe fe-archive"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_efisiensi">Laporan Efisiensi Pemeliharaan</a>
                    </div>
                </div>
            </div>
        </div>


                        <!-- Laporan Prediksi Kebutuhan Aset (Forecasting) -->
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="report-card">
                <div class="row align-items-center">
                    <div class="col-3">
                        <div class="icon-badge bg-warning">
                            <i class="fe fe-book"></i>
                        </div>
                    </div>
                    <div class="col label-text">
                        <a target="_blank" href="?page=lap_prediksi">Laporan Prediksi Kebutuhan Aset (Forecasting)</a>
                    </div>
                </div>
            </div>
        </div>


    </div> <!-- end row -->
</div>
</main>
