<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Feedback</h2>
              <p class="text-muted">Silahkan masukan data feedback.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Feedback Perangkat</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <div class="col-md-6">

                      <div class="form-group mb-3">
                                        <label>Kode Permintaan</label>
                                        <select name="id_permintaan" class="form-control" required>
                                            <option value="">-- Pilih Kode Permintaan --</option>
                                            <?php
                                            $kp = $db->query("SELECT * FROM permintaan");
                                            while($permintaan = $kp->fetch_assoc()){
                                                echo "<option value='{$permintaan['id_permintaan']}'>{$permintaan['kode_permintaan']}</option>";
                                            }
                                            ?>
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

                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Status Perangkat</label>
                        <select name="status_perangkat" class="form-control" required>
                          <option value="">-- Pilih Status --</option>
                          <option value="Normal">Normal</option>
                          <option value="Masih Bermasalah">Masih Bermasalah</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Rating Kepuasan (1–3)</label>
                        <select name="rating_kepuasan" class="form-control" required>
                          <option value="">-- Pilih Rating --</option>
                          <option value="1 (Baik)">1 (Baik)</option>
                          <option value="2 (Cukup baik)">2 (Cukup baik)</option>
                          <option value="3 (Sangat baik)">3 (Sangat baik)</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Komentar</label>
                        <textarea name="komentar" class="form-control"></textarea>
                      </div>

                    </div>

                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label>Hasil Tindak Lanjut</label>
                        <textarea name="hasil_tindak_lanjut" class="form-control" required></textarea>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label>Nama Karyawan</label>
                                        <select name="id_karyawan" class="form-control" required>
                                            <option value="">-- Pilih Nama karyawan --</option>
                                            <?php
                                            $nt = $db->query("SELECT * FROM karyawan");
                                            while($karyawan = $nt->fetch_assoc()){
                                                echo "<option value='{$karyawan['id_karyawan']}'>{$karyawan['nama_lengkap']}</option>";
                                            }
                                            ?>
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

    $id_permintaan      = $_POST['id_permintaan'];
    $id_perangkat       = $_POST['id_perangkat'];
    $id_teknisi         = $_POST['id_teknisi'];
    $hasil_tindak_lanjut = $_POST['hasil_tindak_lanjut'];
    $status_perangkat   = $_POST['status_perangkat'];
    $rating_kepuasan    = $_POST['rating_kepuasan'];
    $komentar           = $_POST['komentar'];
    $id_karyawan           = $_POST['id_karyawan'];

    $sql = "INSERT INTO feedback 
            (id_permintaan, id_perangkat, id_teknisi, hasil_tindak_lanjut, status_perangkat, rating_kepuasan, komentar, id_karyawan)
            VALUES 
            ('$id_permintaan', '$id_perangkat', '$id_teknisi', '$hasil_tindak_lanjut', '$status_perangkat', '$rating_kepuasan', '$komentar', '$id_karyawan')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_feedback';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>
