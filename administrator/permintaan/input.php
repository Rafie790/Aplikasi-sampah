<?php
include '../includes/db.php';

/* ==============================
   GENERATE KODE PERMINTAAN
================================ */
$query = mysqli_query($db, "
    SELECT kode_permintaan 
    FROM permintaan 
    ORDER BY id_permintaan DESC 
    LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $lastNumber = (int) substr($data['kode_permintaan'], -4);
    $nextNumber = $lastNumber + 1;
} else {
    $nextNumber = 1;
}

$tahun = date('Y');
$kode_permintaan = "REQ-$tahun-" . str_pad($nextNumber, 4, "0", STR_PAD_LEFT);

/* ==============================
   SIMPAN DATA
================================ */
if (isset($_POST['simpan'])) {

    $kode_permintaan      = $_POST['kode_permintaan'];
    $tujuan_penggunaan    = $_POST['tujuan_penggunaan'];
    $estimasi_harga       = $_POST['estimasi_harga_satuan'];
    $kuantitas            = $_POST['kuantitas'];
    $total_estimasi       = $_POST['total_estimasi_biaya'];
    $tanggal_permintaan   = $_POST['tanggal_permintaan'];
    
    $kode_perangkat = $_POST['kode_perangkat'];
    $nama_perangkat = $_POST['nama_perangkat'];
    $kategori = $_POST['kategori'];
    $merk = $_POST['merk'];
    $model = $_POST['model'];
    $nomor_seri = $_POST['nomor_seri'];
    $spesifikasi = $_POST['spesifikasi'];

    $status_persetujuan   = 'Pending';

    $sql = "INSERT INTO permintaan 
            (kode_permintaan, tujuan_penggunaan, estimasi_harga_satuan, kuantitas, total_estimasi_biaya, status_persetujuan, tanggal_permintaan, kode_perangkat, nama_perangkat, kategori, merk, model, nomor_seri, spesifikasi)
            VALUES
            ('$kode_permintaan','$tujuan_penggunaan','$estimasi_harga','$kuantitas','$total_estimasi','$status_persetujuan','$tanggal_permintaan', '$kode_perangkat', '$nama_perangkat', '$kategori', '$merk', '$model', '$nomor_seri', '$spesifikasi')";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil');location.href='home.php?page=data_permintaan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>

<main class="main-content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-10">

<h2 class="page-title mb-3">Form Permintaan Perangkat ICT</h2>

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
       value="<?= $kode_permintaan ?>" readonly>
</div>

<div class="col-md-4 mb-3">
<label>Tanggal Permintaan</label>
<input type="date" class="form-control" name="tanggal_permintaan" required>
</div>

<div class="col-md-4 mb-3">
<label>Tujuan Penggunaan</label>
<input type="text" class="form-control" name="tujuan_penggunaan"
       placeholder="Contoh: Pengadaan Laptop Staff IT" required>
</div>

<div class="col-md-4 mb-3">
<label>Estimasi Harga Satuan</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" step="0.01" id="harga" name="estimasi_harga_satuan"
       class="form-control" required>
</div>
</div>

<div class="col-md-4 mb-3">
<label>Kuantitas</label>
<input type="number" id="qty" name="kuantitas" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Total Estimasi Biaya</label>
<div class="input-group">
<span class="input-group-text">Rp</span>
<input type="number" step="0.01" id="total" name="total_estimasi_biaya"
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
<input type="text" class="form-control" name="kode_perangkat" required>
</div>

<div class="col-md-4 mb-3">
<label>Nama Perangkat</label>
<input type="text" class="form-control" name="nama_perangkat" required>
</div>

<div class="col-md-4 mb-3">
<label>Kategori</label>
<select name="kategori" class="form-control" required>
<option value="">-- Pilih Kategori --</option>
<option>Komputer</option>
<option>Laptop</option>
<option>Printer</option>
<option>Server</option>
<option>Jaringan</option>
<option>Lainnya</option>
</select>
</div>



<div class="col-md-4 mb-3">
<label>Merk</label>
<input type="text" class="form-control" name="merk">
</div>

<div class="col-md-4 mb-3">
<label>Model</label>
<input type="text" class="form-control" name="model">
</div>

<div class="col-md-4 mb-3">
<label>Spesifikasi</label>
<input type="text" class="form-control" name="spesifikasi" required>
</div>

<div class="col-md-4 mb-3">
<label>Nomor Seri</label>
<input type="text" class="form-control" name="nomor_seri" required>
</div>


</div>
</div>
</div>

<!-- ================= TOMBOL ================= -->
<div class="text-end">
<button type="reset" class="btn btn-secondary">Batal</button>
<button type="submit" name="simpan" class="btn btn-primary">
💾 Simpan Permintaan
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
