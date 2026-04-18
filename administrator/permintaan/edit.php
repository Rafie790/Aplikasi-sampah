<?php
include '../includes/db.php';

/* ==============================
   AMBIL DATA UNTUK EDIT
================================ */
$id_permintaan = $_GET['id_permintaan'];

$query = mysqli_query($db, "
    SELECT * FROM permintaan 
    WHERE id_permintaan = '$id_permintaan'
");

$data = mysqli_fetch_assoc($query);

/* ==============================
   UPDATE DATA
================================ */
if (isset($_POST['update'])) {

    $kode_permintaan      = $_POST['kode_permintaan'];
    $tujuan_penggunaan    = $_POST['tujuan_penggunaan'];
    $estimasi_harga       = $_POST['estimasi_harga_satuan'];
    $kuantitas            = $_POST['kuantitas'];
    $total_estimasi       = $_POST['total_estimasi_biaya'];
    $tanggal_permintaan   = $_POST['tanggal_permintaan'];

    $kode_perangkat = $_POST['kode_perangkat'];
    $nama_perangkat = $_POST['nama_perangkat'];
    $kategori       = $_POST['kategori'];
    $merk           = $_POST['merk'];
    $model          = $_POST['model'];
    $nomor_seri     = $_POST['nomor_seri'];
    $spesifikasi    = $_POST['spesifikasi'];

    $sql = "UPDATE permintaan SET
            tujuan_penggunaan      = '$tujuan_penggunaan',
            estimasi_harga_satuan  = '$estimasi_harga',
            kuantitas              = '$kuantitas',
            total_estimasi_biaya   = '$total_estimasi',
            tanggal_permintaan    = '$tanggal_permintaan',
            kode_perangkat         = '$kode_perangkat',
            nama_perangkat         = '$nama_perangkat',
            kategori               = '$kategori',
            merk                   = '$merk',
            model                  = '$model',
            nomor_seri             = '$nomor_seri',
            spesifikasi            = '$spesifikasi'
            WHERE id_permintaan    = '$id_permintaan'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil');location.href='home.php?page=data_permintaan';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<main class="main-content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-10">

<h2 class="page-title mb-3">Edit Permintaan Perangkat ICT</h2>

<form method="POST">

<!-- ================= DATA PERMINTAAN ================= -->
<div class="card shadow mb-4">
<div class="card-header bg-primary text-white">
<strong>📄 Data Permintaan</strong>
</div>
<div class="card-body">

<div class="row">
<div class="col-md-4 mb-3">
<label>Kode Permintaan</label>
<input type="text" class="form-control" name="kode_permintaan"
       value="<?= $data['kode_permintaan']; ?>" readonly>
</div>

<div class="col-md-4 mb-3">
<label>Tanggal Permintaan</label>
<input type="date" class="form-control" name="tanggal_permintaan"
       value="<?= $data['tanggal_permintaan']; ?>" required>
</div>

<div class="col-md-4 mb-3">
<label>Tujuan Penggunaan</label>
<input type="text" class="form-control" name="tujuan_penggunaan"
       value="<?= $data['tujuan_penggunaan']; ?>" required>
</div>

<div class="col-md-4 mb-3">
<label>Estimasi Harga Satuan</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" step="0.01" id="harga"
       name="estimasi_harga_satuan"
       value="<?= $data['estimasi_harga_satuan']; ?>"
       class="form-control" required>
</div>
</div>

<div class="col-md-4 mb-3">
<label>Kuantitas</label>
<input type="number" id="qty" name="kuantitas"
       value="<?= $data['kuantitas']; ?>"
       class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Total Estimasi Biaya</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" step="0.01" id="total"
       name="total_estimasi_biaya"
       value="<?= $data['total_estimasi_biaya']; ?>"
       class="form-control" readonly>
</div>
</div>
</div>

</div>
</div>

<!-- ================= DATA PERANGKAT ================= -->
<div class="card shadow mb-4">
<div class="card-header bg-success text-white">
<strong>💻 Data Perangkat</strong>
</div>
<div class="card-body">

<div class="row">

<div class="col-md-4 mb-3">
<label>Kode Perangkat</label>
<input type="text" class="form-control" name="kode_perangkat"
       value="<?= $data['kode_perangkat']; ?>" required>
</div>

<div class="col-md-4 mb-3">
<label>Nama Perangkat</label>
<input type="text" class="form-control" name="nama_perangkat"
       value="<?= $data['nama_perangkat']; ?>" required>
</div>

<div class="col-md-4 mb-3">
<label>Kategori</label>
<select name="kategori" class="form-control" required>
<option value="">-- Pilih Kategori --</option>
<option <?= ($data['kategori']=='Komputer')?'selected':''; ?>>Komputer</option>
<option <?= ($data['kategori']=='Laptop')?'selected':''; ?>>Laptop</option>
<option <?= ($data['kategori']=='Printer')?'selected':''; ?>>Printer</option>
<option <?= ($data['kategori']=='Server')?'selected':''; ?>>Server</option>
<option <?= ($data['kategori']=='Jaringan')?'selected':''; ?>>Jaringan</option>
<option <?= ($data['kategori']=='Lainnya')?'selected':''; ?>>Lainnya</option>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Merk</label>
<input type="text" class="form-control" name="merk"
       value="<?= $data['merk']; ?>">
</div>

<div class="col-md-4 mb-3">
<label>Model</label>
<input type="text" class="form-control" name="model"
       value="<?= $data['model']; ?>">
</div>

<div class="col-md-4 mb-3">
<label>Spesifikasi</label>
<input type="text" class="form-control" name="spesifikasi"
       value="<?= $data['spesifikasi']; ?>" required>
</div>

<div class="col-md-4 mb-3">
<label>Nomor Seri</label>
<input type="text" class="form-control" name="nomor_seri"
       value="<?= $data['nomor_seri']; ?>" required>
</div>

</div>
</div>
</div>

<!-- ================= TOMBOL ================= -->
<div class="text-end">
<a href="home.php?page=data_permintaan" class="btn btn-secondary">Kembali</a>
<button type="submit" name="update" class="btn btn-warning">
✏️ Simpan
</button>
</div>

</form>
</div>
</div>
</div>
</main>

<script>
function hitungTotal() {
    let harga = document.getElementById('harga').value || 0;
    let qty   = document.getElementById('qty').value || 0;
    document.getElementById('total').value = harga * qty;
}
document.getElementById('harga').addEventListener('input', hitungTotal);
document.getElementById('qty').addEventListener('input', hitungTotal);
</script>
