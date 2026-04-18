<?php
include '../includes/db.php';

$id_teknisi = $_GET['id_teknisi'];

$sql = "SELECT * FROM teknisi WHERE id_teknisi = $id_teknisi";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data teknisi tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Data Teknisi</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Data eknisi</strong>
                </div>

                <form method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_teknisi" value="<?= $data['id_teknisi']; ?>">

                      <div class="form-group mb-3">
                        <label>Nama Teknisi</label>
                        <input type="text" name="nama_teknisi" class="form-control"
                               value="<?= $data['nama_teknisi']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Bidang Keahlian</label>
                        <select name="bidang_keahlian" class="form-control" required>
                            <option value="<?= $data['bidang_keahlian']; ?>">(Terpilih) <?= $data['bidang_keahlian']; ?></option>
                            <option>Jaringan</option>
                            <option>Hardware</option>
                            <option>Software</option>
                            <option>Server</option>
                            <option>Telekomunikasi</option>
                            <option>Lainnya</option>
                        </select>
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
                                            <div class="form-group mb-3">
                        <label>Foto (Biarkan kosong jika tidak diganti)</label><br>
                        <img src="../uploads/teknisi/<?= $data['foto']; ?>" width="90"><br><br>
                        <input type="file" name="foto" class="form-control">
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                                          <div class="form-group mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="<?= $data['no_hp']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= $data['email']; ?>">
                      </div>



                      <div class="form-group mb-3">
                        <label>Tanggal Bergabung</label>
                        <input type="date" name="tanggal_bergabung" class="form-control"
                               value="<?= $data['tanggal_bergabung']; ?>">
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

    $id_teknisi = $_POST['id_teknisi'];
    $nama_teknisi = $_POST['nama_teknisi'];
    $bidang_keahlian = $_POST['bidang_keahlian'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $status = $_POST['status'];
    $tanggal_bergabung = $_POST['tanggal_bergabung'];

    // Jika upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/teknisi/" . $foto);
    } else {
        $foto = $data['foto']; // tetap pakai yang lama
    }

    $sql = "UPDATE teknisi SET
                nama_teknisi = '$nama_teknisi',
                bidang_keahlian = '$bidang_keahlian',
                no_hp = '$no_hp',
                email = '$email',
                status = '$status',
                tanggal_bergabung = '$tanggal_bergabung',
                foto = '$foto'
            WHERE id_teknisi = '$id_teknisi'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_teknisi';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
