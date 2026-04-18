<?php
include '../includes/db.php';

/* =====================================
   AJAX: AMBIL DATA PERMINTAAN
===================================== */
if (isset($_GET['ajax']) && $_GET['ajax'] == 'permintaan') {
    $kode = $_GET['kode_perangkat'];

    $q = $db->query("
        SELECT nama_perangkat, kategori, merk, model, spesifikasi, nomor_seri, kuantitas
        FROM permintaan
        WHERE kode_perangkat = '$kode'
        LIMIT 1
    ");

    echo json_encode($q->fetch_assoc());
    exit;
}

/* =====================================
   SIMPAN DATA PENERIMAAN
===================================== */
if (isset($_POST['simpan'])) {

    $sql = $db->query("
        INSERT INTO penerimaan SET
            id_pembelian        = '$_POST[id_pembelian]',
            id_permintaan       = '$_POST[id_permintaan]',
            kode_perangkat      = '$_POST[kode_perangkat]',
            nama_perangkat      = '$_POST[nama_perangkat]',
            kategori            = '$_POST[kategori]',
            merk                = '$_POST[merk]',
            model               = '$_POST[model]',
            nomor_seri          = '$_POST[nomor_seri]',
            spesifikasi         = '$_POST[spesifikasi]',
            kuantitas           = '$_POST[kuantitas]',
            tanggal_perolehan   = '$_POST[tanggal_perolehan]',
            garansi_berakhir    = '$_POST[garansi_berakhir]',
            catatan_kondisi     = '$_POST[catatan_kondisi]',
            keterangan          = '$_POST[keterangan]',
            tanggal_penerimaan  = '$_POST[tanggal_penerimaan]'
    ");

    if ($sql) {
        echo "<script>alert('Data berhasil disimpan');location='home.php?page=data_penerimaan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>

<!-- ================= FORM ================= -->
<main class="main-content">
<div class="container-fluid">
<div class="row justify-content-center">
<div class="col-lg-10">

<h2 class="mb-3">Form Penerimaan Perangkat ICT</h2>

<form method="POST">

<!-- ===== DATA PENERIMAAN ===== -->
<div class="card mb-4 shadow">
<div class="card-header bg-primary text-white"><strong>📄 Data Penerimaan</strong></div>
<div class="card-body">
<div class="row">

<div class="col-md-4 mb-3">
<label>Nomor PO</label>
<select name="id_pembelian" class="form-control" required>
<option value="">-- Pilih PO --</option>
<?php
$q = $db->query("SELECT * FROM pembelian");
while($r = $q->fetch_assoc()){
    echo "<option value='$r[id_pembelian]'>$r[nomor_po]</option>";
}
?>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Kode Permintaan</label>
<select name="id_permintaan" class="form-control" required>
<option value="">-- Pilih Kode Permintaan --</option>
<?php
$q = $db->query("SELECT * FROM permintaan");
while($r = $q->fetch_assoc()){
    echo "<option value='$r[id_permintaan]'>$r[kode_permintaan]</option>";
}
?>
</select>
</div>

<div class="col-md-4 mb-3">
<label>Tanggal Penerimaan</label>
<input type="date" name="tanggal_penerimaan" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Catatan Kondisi</label>
<input type="text" name="catatan_kondisi" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control"></textarea>
</div>

</div>
</div>
</div>

<!-- ===== DATA PERANGKAT ===== -->
<div class="card mb-4 shadow">
<div class="card-header bg-danger text-white"><strong>💻 Data Perangkat</strong></div>
<div class="card-body">
<div class="row">

<div class="col-md-4 mb-3">
<label>Kode Perangkat</label>
<select name="kode_perangkat" id="kode_perangkat" class="form-control" required>
<option value="">-- Pilih Kode Perangkat --</option>

<?php
$q = $db->query("SELECT * FROM permintaan");
while ($r = $q->fetch_assoc()) {
    echo "
    <option value='{$r['kode_perangkat']}'
        data-nama='{$r['nama_perangkat']}'
        data-kategori='{$r['kategori']}'
        data-merk='{$r['merk']}'
        data-model='{$r['model']}'
        data-spesifikasi='{$r['spesifikasi']}'
        data-nomor_seri='{$r['nomor_seri']}'
        data-kuantitas='{$r['kuantitas']}'>
        {$r['kode_perangkat']}
    </option>";
}
?>
</select>
</div>


<div class="col-md-4 mb-3">
<label>Nama Perangkat</label>
<input type="text" name="nama_perangkat" id="nama_perangkat" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Kategori</label>
<input type="text" name="kategori" id="kategori" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Merk</label>
<input type="text" name="merk" id="merk" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Model</label>
<input type="text" name="model" id="model" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Spesifikasi</label>
<input type="text" name="spesifikasi" id="spesifikasi" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Nomor Seri</label>
<input type="text" name="nomor_seri" id="nomor_seri" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Kuantitas</label>
<input type="number" name="kuantitas" id="kuantitas" class="form-control">
</div>



<div class="col-md-4 mb-3">
<label>Tanggal Perolehan</label>
<input type="date" name="tanggal_perolehan" class="form-control">
</div>

<div class="col-md-4 mb-3">
<label>Garansi Berakhir</label>
<input type="date" name="garansi_berakhir" class="form-control">
</div>

</div>
</div>
</div>

<div class="text-end">
<button type="reset" class="btn btn-secondary">Batal</button>
<button type="submit" name="simpan" class="btn btn-primary">💾 Simpan</button>
</div>

</form>
</div>
</div>
</div>
</main>

<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const kodeSelect = document.getElementById("kode_perangkat");

    kodeSelect.addEventListener("change", function () {
        const opt = this.options[this.selectedIndex];

        document.getElementById("nama_perangkat").value = opt.getAttribute("data-nama") || "";
        document.getElementById("kategori").value = opt.getAttribute("data-kategori") || "";
        document.getElementById("merk").value = opt.getAttribute("data-merk") || "";
        document.getElementById("model").value = opt.getAttribute("data-model") || "";
        document.getElementById("spesifikasi").value = opt.getAttribute("data-spesifikasi") || "";
        document.getElementById("nomor_seri").value = opt.getAttribute("data-nomor_seri") || "";
        document.getElementById("kuantitas").value = opt.getAttribute("data-kuantitas") || "";
    });
});
</script>


