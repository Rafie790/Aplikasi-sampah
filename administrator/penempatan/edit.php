<?php
include '../includes/db.php';

$id_penempatan = $_GET['id_penempatan'];

$sql = "SELECT * FROM penempatan WHERE id_penempatan = $id_penempatan";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data penempatan tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Penempatan Perangkat ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Penempatan Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_penempatan" value="<?= $data['id_penempatan']; ?>">

                                                                                <!-- ID perangkat -->
                                    <div class="form-group mb-3">
                                        <label>Nama Perangkat</label>
                                        <select name="id_perangkat" class="form-control" required>
                                            <?php
                                            $perangkat = $db->query("SELECT * FROM perangkat");
                                            while($np = $perangkat->fetch_assoc()) {
                                                $selected = ($np['id_perangkat'] == $data['id_perangkat']) ? "selected" : "";
                                                echo "<option value='{$np['id_perangkat']}' $selected>{$np['nama_perangkat']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>


                                                                                <!-- ID perangkat -->
                                    <div class="form-group mb-3">
                                        <label>Nama lokasi</label>
                                        <select name="id_lokasi" class="form-control" required>
                                            <?php
                                            $lokasi = $db->query("SELECT * FROM lokasi");
                                            while($nl = $lokasi->fetch_assoc()) {
                                                $selected = ($nl['id_lokasi'] == $data['id_lokasi']) ? "selected" : "";
                                                echo "<option value='{$nl['id_lokasi']}' $selected>{$nl['nama_lokasi']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>


                      <div class="form-group mb-3">
                        <label>Kondisi Saat Serah Terima</label>
                        <textarea name="kondisi_saat_serah_terima" class="form-control" required><?= $data['kondisi_saat_serah_terima']; ?></textarea>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Tanggal Penempatan</label>
                        <input type="date" name="tanggal_penempatan" class="form-control"
                               value="<?= $data['tanggal_penempatan']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control"
                               value="<?= $data['tanggal_selesai']; ?>" required>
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

    $id_penempatan = $_POST['id_penempatan'];
    $id_perangkat = $_POST['id_perangkat'];
    $id_lokasi = $_POST['id_lokasi'];
    $tanggal_penempatan = $_POST['tanggal_penempatan'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $kondisi = $_POST['kondisi_saat_serah_terima'];

    $sql = "UPDATE penempatan SET
                id_perangkat = '$id_perangkat',
                id_lokasi = '$id_lokasi',
                tanggal_penempatan = '$tanggal_penempatan',
                tanggal_selesai = '$tanggal_selesai',
                kondisi_saat_serah_terima = '$kondisi'
            WHERE id_penempatan = '$id_penempatan'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_penempatan';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
