
<?php
include '../includes/db.php';

$id_perangkat = $_GET['id_perangkat'];

$sql = "SELECT * FROM perangkat WHERE id_perangkat = $id_perangkat";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data perangkat tidak ditemukan...");
}
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Data Perangkat ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Data Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_perangkat" value="<?= $data['id_perangkat']; ?>">

                      <div class="form-group mb-3">
                        <label>Kode Perangkat</label>
                        <input type="text" name="kode_perangkat" class="form-control"
                               value="<?= $data['kode_perangkat']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" class="form-control"
                               value="<?= $data['nama_perangkat']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="<?= $data['kategori']; ?>">(Terpilih) <?= $data['kategori']; ?></option>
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
                        <input type="text" name="merk" class="form-control"
                               value="<?= $data['merk']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Model</label>
                        <input type="text" name="model" class="form-control"
                               value="<?= $data['model']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-control">
                            <option value="<?= $data['kondisi']; ?>">(Terpilih) <?= $data['kondisi']; ?></option>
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
                        <input type="text" name="nomor_seri" class="form-control"
                               value="<?= $data['nomor_seri']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Spesifikasi</label>
                        <input type="text" name="spesifikasi" class="form-control"
                               value="<?= $data['spesifikasi']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Kuantitas</label>
                        <input type="number" name="kuantitas" class="form-control"
                               value="<?= $data['kuantitas']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" class="form-control"
                               value="<?= $data['tanggal_perolehan']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Garansi Berakhir</label>
                        <input type="date" name="garansi_berakhir" class="form-control"
                               value="<?= $data['garansi_berakhir']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="<?= $data['status']; ?>">(Terpilih) <?= $data['status']; ?></option>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Digunakan">Digunakan</option>
                            <option value="Dalam Perawatan">Dalam Perawatan</option>
                            <option value="Dimusnahkan">Dimusnahkan</option>
                        </select>
                      </div>

                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="update" type="submit">Simpan</button>
                </div>
                </form>

              </div>
            </div>
        </div>
    </div>
</main>
<?php
include '../includes/db.php';

if (isset($_POST['update'])) {

    $id_perangkat = $_POST['id_perangkat'];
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

    $sql = "UPDATE perangkat SET
                kode_perangkat = '$kode_perangkat',
                nama_perangkat = '$nama_perangkat',
                kategori = '$kategori',
                merk = '$merk',
                model = '$model',
                nomor_seri = '$nomor_seri',
                spesifikasi = '$spesifikasi',
                kuantitas = '$kuantitas',
                tanggal_perolehan = '$tanggal_perolehan',
                garansi_berakhir = '$garansi_berakhir',
                kondisi = '$kondisi',
                status = '$status'
            WHERE id_perangkat = '$id_perangkat'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_perangkat';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
