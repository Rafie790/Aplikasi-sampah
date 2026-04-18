<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Data Perangkat ICT</h2>
              <p class="text-muted">Silahkan masukan data.</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Kode Perangkat</label>
                        <input type="text" name="kode_perangkat" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Komputer">Komputer</option>
                            <option value="Printer">Printer</option>
                            <option value="Jaringan">Jaringan</option>
                            <option value="Server">Server</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Telepon">Telepon</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Merk</label>
                        <input type="text" name="merk" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Model</label>
                        <input type="text" name="model" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-control">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Rusak">Rusak</option>
                            <option value="Perlu Perawatan">Perlu Perawatan</option>
                            <option value="Dihapus">Dihapus</option>
                        </select>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Nomor Seri</label>
                        <input type="text" name="nomor_seri" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Spesifikasi</label>
                        <input type="text" name="spesifikasi" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Kuantitas</label>
                        <input type="number" name="kuantitas" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Garansi Berakhir</label>
                        <input type="date" name="garansi_berakhir" class="form-control">
                      </div>

                      

                      <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Digunakan">Digunakan</option>
                            <option value="Dalam Perawatan">Dalam Perawatan</option>
                            <option value="Dimusnahkan">Dimusnahkan</option>
                        </select>
                      </div>

                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="simpan" type="submit">Simpan</button>
                </div>
                </form>

              </div> 
            </div>
        </div>
    </div>
</main>
<?php
include '../includes/db.php';

if (isset($_POST['simpan'])) {

    $kode_perangkat = $_POST['kode_perangkat'];
    $nama_perangkat = $_POST['nama_perangkat'];
    $kategori = $_POST['kategori'];
    $merk = $_POST['merk'];
    $model = $_POST['model'];
    $nomor_seri = $_POST['nomor_seri'];
    $spesifikasi = $_POST['spesifikasi'];
    $kuantitas = $_POST['kuantitas'];
    $tanggal_perolehan = $_POST['tanggal_perolehan'];
    $garansi_berakhir = $_POST['garansi_berakhir'];
    $kondisi = $_POST['kondisi'];
    $status = $_POST['status'];

    $sql = "INSERT INTO perangkat 
            (kode_perangkat, nama_perangkat, kategori, merk, model, nomor_seri, spesifikasi, kuantitas, tanggal_perolehan, garansi_berakhir, kondisi, status)
            VALUES 
            ('$kode_perangkat', '$nama_perangkat', '$kategori', '$merk', '$model', '$nomor_seri', '$spesifikasi', '$kuantitas', '$tanggal_perolehan', '$garansi_berakhir', '$kondisi', '$status')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_perangkat';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
