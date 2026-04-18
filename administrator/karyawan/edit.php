<?php
include '../includes/db.php';

$id = $_GET['id_karyawan'];
$sql = "SELECT * FROM karyawan WHERE id_karyawan = $id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan"); }
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

              <h2 class="page-title">Form Edit Data Karyawan</h2>
              <p class="text-muted">Silahkan edit data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Data Karyawan</strong>
                </div>
                <div class="card-body">

                  <form method="POST">

                    <input type="hidden" name="id_karyawan" value="<?= $data['id_karyawan']; ?>">

                    <div class="row">

                      <div class="col-md-6">

                        <div class="form-group mb-3">
                          <label>Nama Lengkap</label>
                          <input type="text" name="nama_lengkap" class="form-control"
                                 value="<?= $data['nama_lengkap']; ?>" required>
                        </div>

                        <div class="form-group mb-3">
                          <label>No HP</label>
                          <input type="text" name="no_hp" class="form-control"
                                 value="<?= $data['no_hp']; ?>">
                        </div>

                        <div class="form-group mb-3">
                          <label>Alamat</label>
                          <textarea name="alamat" class="form-control"><?= $data['alamat']; ?></textarea>
                        </div>

                      </div>

                      <div class="col-md-6">

                        <div class="form-group mb-3">
                          <label>Jabatan</label>
                          <input type="text" name="jabatan" class="form-control"
                                 value="<?= $data['jabatan']; ?>">
                        </div>

                        <div class="form-group mb-3">
                          <label>Divisi</label>
                          <input type="text" name="divisi" class="form-control"
                                 value="<?= $data['divisi']; ?>">
                        </div>

                        <div class="form-group mb-3">
                          <label>Email</label>
                          <input type="email" name="email" class="form-control"
                                 value="<?= $data['email']; ?>">
                        </div>
                        
                        <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="<?= $data['status']; ?>">(Terpilih) <?= $data['status']; ?></option>
                            <option value="TKJP (Tenaga kerja jasa penunjang)">TKJP (Tenaga kerja jasa penunjang)</option>
                            <option value="Pekerja (staff Pertamina)">Pekerja (staff Pertamina)</option>
                            <option value="Mitra Kerja">Mitra Kerja</option>
                        </select>
                      </div>

                      </div>

                    </div>
                    <br>
                    <button class="btn btn-dark" name="update">Simpan</button>

                  </form>

                </div>
              </div>

        </div>
    </div>
</main>

<?php
if (isset($_POST['update'])) {

    $id = $_POST['id_karyawan'];
    $nama = $_POST['nama_lengkap'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];
    $divisi = $_POST['divisi'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $sql = "UPDATE karyawan SET
                nama_lengkap = '$nama',
                no_hp = '$no_hp',
                alamat = '$alamat',
                jabatan = '$jabatan',
                divisi = '$divisi',
                email = '$email',
                status = '$status'
            WHERE id_karyawan = '$id'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil'); 
              location.href='home.php?page=data_karyawan';</script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>
