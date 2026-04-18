<?php
include '../includes/db.php';

$id_jadwal = $_GET['id_jadwal'];

$sql = "SELECT * FROM penjadwalan WHERE id_jadwal = $id_jadwal";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data jadwal tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Penjadwalan Perawatan ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Penjadwalan Perawatan ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal']; ?>">

                      <div class="form-group mb-3">
                        <label>Judul Aktivitas</label>
                        <input type="text" name="judul_aktivitas" class="form-control"
                               value="<?= $data['judul_aktivitas']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Deskripsi Aktivitas</label>
                        <input type="text" name="deskripsi_aktivitas" class="form-control"
                               value="<?= $data['deskripsi_aktivitas']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Frekuensi</label>
                        <select name="frekuensi" class="form-control" required>
                            <option value="<?= $data['frekuensi']; ?>">(Terpilih) <?= $data['frekuensi']; ?></option>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Tahunan">Tahunan</option>
                            <option value="Satu Kali">Satu Kali</option>
                        </select>
                      </div>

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

                      
                                                          <!-- ID teknisi -->
                                    <div class="form-group mb-3">
                                        <label>Nama Teknisi</label>
                                        <select name="id_teknisi" class="form-control" required>
                                            <?php
                                            $teknisi = $db->query("SELECT * FROM teknisi");
                                            while($nt = $teknisi->fetch_assoc()) {
                                                $selected = ($nt['id_teknisi'] == $data['id_teknisi']) ? "selected" : "";
                                                echo "<option value='{$nt['id_teknisi']}' $selected>{$nt['nama_teknisi']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Catatan</label>
                        <input type="text" name="catatan" class="form-control"
                               value="<?= $data['catatan']; ?>">
                      </div>




                      <div class="form-group mb-3">
                        <label>Jenis Perawatan</label>
                        <select name="jenis_perawatan" class="form-control" required>
                            <option value="<?= $data['jenis_perawatan']; ?>">(Terpilih) <?= $data['jenis_perawatan']; ?></option>
                            <option value="Preventive">Preventive</option>
                            <option value="Corrective">Corrective</option>
                            <option value="Upgrade">Upgrade</option>
                            <option value="Pembersihan">Pembersihan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Dijadwalkan</label>
                        <input type="date" name="tanggal_dijadwalkan" class="form-control"
                               value="<?= $data['tanggal_dijadwalkan']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Realisasi</label>
                        <input type="date" name="tanggal_realisasi" class="form-control"
                               value="<?= $data['tanggal_realisasi']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Status Jadwal</label>
                        <select name="status_jadwal" class="form-control" required>
                            <option value="<?= $data['status_jadwal']; ?>">(Terpilih) <?= $data['status_jadwal']; ?></option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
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

    $id_jadwal            = $_POST['id_jadwal'];
    $judul_aktivitas      = $_POST['judul_aktivitas'];
    $deskripsi_aktivitas  = $_POST['deskripsi_aktivitas'];
    $frekuensi            = $_POST['frekuensi'];
    $id_perangkat         = $_POST['id_perangkat'];
    $id_lokasi            = $_POST['id_lokasi'];
    $id_teknisi           = !empty($_POST['id_teknisi']) ? $_POST['id_teknisi'] : "NULL";
    $jenis_perawatan      = $_POST['jenis_perawatan'];
    $tanggal_dijadwalkan  = $_POST['tanggal_dijadwalkan'];
    $tanggal_realisasi    = !empty($_POST['tanggal_realisasi']) ? "'".$_POST['tanggal_realisasi']."'" : "NULL";
    $status_jadwal        = $_POST['status_jadwal'];
    $catatan              = $_POST['catatan'];

    $sql = "UPDATE penjadwalan SET
                judul_aktivitas = '$judul_aktivitas',
                deskripsi_aktivitas = '$deskripsi_aktivitas',
                frekuensi = '$frekuensi',
                id_perangkat = '$id_perangkat',
                id_lokasi = '$id_lokasi',
                id_teknisi = $id_teknisi,
                jenis_perawatan = '$jenis_perawatan',
                tanggal_dijadwalkan = '$tanggal_dijadwalkan',
                tanggal_realisasi = $tanggal_realisasi,
                status_jadwal = '$status_jadwal',
                catatan = '$catatan'
            WHERE id_jadwal = '$id_jadwal'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_penjadwalan';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
