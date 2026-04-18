<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Penjadwalan Perawatan ICT</h2>
              <p class="text-muted">Silahkan masukan data.</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Penjadwalan Perawatan ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Judul Aktivitas</label>
                        <input type="text" name="judul_aktivitas" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Deskripsi Aktivitas</label>
                        <input type="text" name="deskripsi_aktivitas" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Frekuensi</label>
                        <select name="frekuensi" class="form-control" required>
                            <option value="">-- Pilih Frekuensi --</option>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Tahunan">Tahunan</option>
                            <option value="Satu Kali">Satu Kali</option>
                        </select>
                      </div>

                                  <div class="form-group mb-3">
                                        <label>Nama Perangkat</label>
                                        <select name="id_perangkat" class="form-control" required>
                                            <option value="">-- Pilih Nama Perangkat --</option>
                                            <?php
                                            $np = $db->query("SELECT * FROM perangkat");
                                            while($perangkat = $np->fetch_assoc()){
                                                echo "<option value='{$perangkat['id_perangkat']}'>{$perangkat['nama_perangkat']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Nama Lokasi</label>
                                        <select name="id_lokasi" class="form-control" required>
                                            <option value="">-- Pilih Nama Lokasi --</option>
                                            <?php
                                            $nl = $db->query("SELECT * FROM lokasi");
                                            while($lokasi = $nl->fetch_assoc()){
                                                echo "<option value='{$lokasi['id_lokasi']}'>{$lokasi['nama_lokasi']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Nama Teknisi</label>
                                        <select name="id_teknisi" class="form-control" required>
                                            <option value="">-- Pilih Nama Teknisi --</option>
                                            <?php
                                            $nt = $db->query("SELECT * FROM teknisi");
                                            while($teknisi = $nt->fetch_assoc()){
                                                echo "<option value='{$teknisi['id_teknisi']}'>{$teknisi['nama_teknisi']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Catatan</label>
                        <input type="text" name="catatan" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Jenis Perawatan</label>
                        <select name="jenis_perawatan" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Preventive">Preventive</option>
                            <option value="Corrective">Corrective</option>
                            <option value="Upgrade">Upgrade</option>
                            <option value="Pembersihan">Pembersihan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Dijadwalkan</label>
                        <input type="date" name="tanggal_dijadwalkan" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Realisasi</label>
                        <input type="date" name="tanggal_realisasi" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status Jadwal</label>
                        <select name="status_jadwal" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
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

    $judul_aktivitas = $_POST['judul_aktivitas'];
    $deskripsi_aktivitas = $_POST['deskripsi_aktivitas'];
    $frekuensi = $_POST['frekuensi'];
    $id_perangkat = $_POST['id_perangkat'];
    $id_lokasi = $_POST['id_lokasi'];
    $id_teknisi = !empty($_POST['id_teknisi']) ? $_POST['id_teknisi'] : "NULL";
    $jenis_perawatan = $_POST['jenis_perawatan'];
    $tanggal_dijadwalkan = $_POST['tanggal_dijadwalkan'];
    $tanggal_realisasi = $_POST['tanggal_realisasi'];
    $catatan = $_POST['catatan'];

    $sql = "INSERT INTO penjadwalan 
            (judul_aktivitas, deskripsi_aktivitas, frekuensi, id_perangkat, id_lokasi, id_teknisi, 
             jenis_perawatan, tanggal_dijadwalkan, status_jadwal, tanggal_realisasi, catatan)
            VALUES 
            ('$judul_aktivitas', '$deskripsi_aktivitas', '$frekuensi', '$id_perangkat', '$id_lokasi', $id_teknisi,
             '$jenis_perawatan', '$tanggal_dijadwalkan', 'Scheduled', '$tanggal_realisasi', '$catatan')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_penjadwalan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
