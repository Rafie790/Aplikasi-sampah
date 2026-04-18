<?php
include '../includes/db.php';

$id_pemeliharaan = $_GET['id_pemeliharaan'];

$sql = "SELECT * FROM pemeliharaan WHERE id_pemeliharaan = $id_pemeliharaan";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pemeliharaan tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Perawatan Perangkat ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Perawatan Perangkat ICT</strong>
                </div>

                <form method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_pemeliharaan" value="<?= $data['id_pemeliharaan']; ?>">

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

                                    <!-- ID penjadwalan -->
                                    <div class="form-group mb-3">
                                        <label>Judul Aktivitas Jadwal</label>
                                        <select name="id_jadwal" class="form-control" required>
                                            <?php
                                            $jadwal = $db->query("SELECT * FROM penjadwalan");
                                            while($np = $jadwal->fetch_assoc()) {
                                                $selected = ($np['id_jadwal'] == $data['id_jadwal']) ? "selected" : "";
                                                echo "<option value='{$np['id_jadwal']}' $selected>{$np['judul_aktivitas']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control"
                               value="<?= $data['tanggal_mulai']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control"
                               value="<?= $data['tanggal_selesai']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Deskripsi Pekerjaan</label>
                        <textarea name="deskripsi_pekerjaan" class="form-control"><?= $data['deskripsi_pekerjaan']; ?></textarea>
                      </div>

                      <div class="form-group mb-3">
    <label>Foto Bukti Pemeliharaan</label><br>

    <?php if (!empty($data['foto_bukti'])) { ?>
        <img src="../uploads/pemeliharaan/<?= $data['foto_bukti']; ?>" 
             width="200" class="img-thumbnail mb-2"><br>
        <small class="text-muted">Foto saat ini</small>
    <?php } else { ?>
        <small class="text-muted">Belum ada foto</small>
    <?php } ?>

    <input type="file" name="foto_bukti" class="form-control mt-2" accept="image/*">
    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
</div>


                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Jenis Pemeliharaan</label>
                        <select name="jenis_pemeliharaan" class="form-control" required>
                            <option value="<?= $data['jenis_pemeliharaan']; ?>">(Terpilih) <?= $data['jenis_pemeliharaan']; ?></option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Upgrade">Upgrade</option>
                            <option value="Pembersihan">Pembersihan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status Penyelesaian</label>
                        <select name="status_penyelesaian" class="form-control" required>
                            <option value="<?= $data['status_penyelesaian']; ?>">(Terpilih) <?= $data['status_penyelesaian']; ?></option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Tunda">Tunda</option>
                            <option value="Gagal">Gagal</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Biaya</label>
                        <input type="number" step="0.01" name="biaya" class="form-control"
                               value="<?= $data['biaya']; ?>">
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

                      <div class="form-group mb-3">
                        <label>Solusi Perbaikan</label>
                        <textarea name="solusi_perbaikan" class="form-control" required><?= $data['solusi_perbaikan']; ?></textarea>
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

    $id_pemeliharaan = $_POST['id_pemeliharaan'];
    $id_perangkat = $_POST['id_perangkat'];
    $id_jadwal = $_POST['id_jadwal'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $jenis_pemeliharaan = $_POST['jenis_pemeliharaan'];
    $deskripsi_pekerjaan = $_POST['deskripsi_pekerjaan'];
    $solusi_perbaikan = $_POST['solusi_perbaikan'];
    $status_penyelesaian = $_POST['status_penyelesaian'];
    $biaya = $_POST['biaya'];
    $id_teknisi = $_POST['id_teknisi'];

    $foto_bukti_lama = $data['foto_bukti'];
$folder = "../uploads/pemeliharaan/";

if (!empty($_FILES['foto_bukti']['name'])) {

    $foto_baru = date('YmdHis') . '_' . $_FILES['foto_bukti']['name'];
    $tmp_foto  = $_FILES['foto_bukti']['tmp_name'];

    move_uploaded_file($tmp_foto, $folder . $foto_baru);

    // hapus foto lama jika ada
    if (!empty($foto_bukti_lama) && file_exists($folder . $foto_bukti_lama)) {
        unlink($folder . $foto_bukti_lama);
    }

} else {
    // jika tidak upload foto baru
    $foto_baru = $foto_bukti_lama;
}


   $sql = "UPDATE pemeliharaan SET
            id_perangkat = '$id_perangkat',
            id_jadwal = '$id_jadwal',
            tanggal_mulai = '$tanggal_mulai',
            tanggal_selesai = '$tanggal_selesai',
            jenis_pemeliharaan = '$jenis_pemeliharaan',
            deskripsi_pekerjaan = '$deskripsi_pekerjaan',
            solusi_perbaikan = '$solusi_perbaikan',
            foto_bukti = '$foto_baru',
            status_penyelesaian = '$status_penyelesaian',
            biaya = '$biaya',
            id_teknisi = '$id_teknisi'
        WHERE id_pemeliharaan = '$id_pemeliharaan'";


    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_pemeliharaan';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
