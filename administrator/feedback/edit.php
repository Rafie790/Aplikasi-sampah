<?php
include '../includes/db.php';

$id = $_GET['id_feedback'];
$sql = "SELECT * FROM feedback WHERE id_feedback = $id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan"); }
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

              <h2 class="page-title">Form Edit Feedback</h2>
              <p class="text-muted">Silahkan edit data feedback.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Feedback</strong>
                </div>
                <div class="card-body">

                  <form method="POST">

                    <input type="hidden" name="id_feedback" value="<?= $data['id_feedback']; ?>">

                    <div class="row">

                      <div class="col-md-6">

                        <div class="form-group mb-3">
                                        <label>Kode Permintaan</label>
                                        <select name="id_permintaan" class="form-control" required>
                                            <?php
                                            $permintaan = $db->query("SELECT * FROM permintaan");
                                            while($kp = $permintaan->fetch_assoc()) {
                                                $selected = ($kp['id_permintaan'] == $data['id_permintaan']) ? "selected" : "";
                                                echo "<option value='{$kp['id_permintaan']}' $selected>{$kp['kode_permintaan']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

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

                      <div class="col-md-6">

                        <div class="form-group mb-3">
                          <label>Status Perangkat</label>
                          <select name="status_perangkat" class="form-control" required>
                            <option value="Normal" <?= $data['status_perangkat']=='Normal'?'selected':''; ?>>
                              Normal
                            </option>
                            <option value="Masih Bermasalah" <?= $data['status_perangkat']=='Masih Bermasalah'?'selected':''; ?>>
                              Masih Bermasalah
                            </option>
                          </select>
                        </div>

                        <div class="form-group mb-3">
                          <input type="number" name="rating_kepuasan" min="1" max="5"
                                 class="form-control"
                                 value="<?= $data['rating_kepuasan']; ?>">
                        </div>

                        <div class="form-group mb-3">
                          <label>Rating Kepuasan</label>
                          <select name="rating_kepuasan" class="form-control" required>
                            <option value="1 (Baik)" <?= $data['rating_kepuasan']=='1 (Baik)'?'selected':''; ?>>
                              1 (Baik)
                            </option>
                            <option value="2 (Cukup baik)" <?= $data['rating_kepuasan']=='2 (Cukup baik)'?'selected':''; ?>>
                              2 (Cukup baik)
                            </option>
                            <option value="3 (Sangat baik)" <?= $data['rating_kepuasan']=='3 (Sangat baik)'?'selected':''; ?>>
                              3 (Sangat baik)
                            </option>
                          </select>
                        </div>

                        <div class="form-group mb-3">
                          <label>Komentar</label>
                          <textarea name="komentar" class="form-control"><?= $data['komentar']; ?></textarea>
                        </div>

                      </div>

                      <div class="col-md-6">
                        <div class="form-group mb-3">
                          <label>Hasil Tindak Lanjut</label>
                          <textarea name="hasil_tindak_lanjut" class="form-control" required><?= $data['hasil_tindak_lanjut']; ?></textarea>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group mb-3">
                          <label>Nama Karyawan</label>
                                        <select name="id_karyawan" class="form-control" required>
                                            <?php
                                            $karyawan = $db->query("SELECT * FROM karyawan");
                                            while($nt = $karyawan->fetch_assoc()) {
                                                $selected = ($nt['id_karyawan'] == $data['id_karyawan']) ? "selected" : "";
                                                echo "<option value='{$nt['id_karyawan']}' $selected>{$nt['nama_lengkap']}</option>";
                                            }
                                            ?>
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

    $id_feedback        = $_POST['id_feedback'];
    $id_permintaan      = $_POST['id_permintaan'];
    $id_perangkat       = $_POST['id_perangkat'];
    $id_teknisi         = $_POST['id_teknisi'];
    $hasil_tindak_lanjut = $_POST['hasil_tindak_lanjut'];
    $status_perangkat   = $_POST['status_perangkat'];
    $rating_kepuasan    = $_POST['rating_kepuasan'];
    $komentar           = $_POST['komentar'];
    $id_karyawan           = $_POST['id_karyawan'];

    $sql = "UPDATE feedback SET
                id_permintaan = '$id_permintaan',
                id_perangkat = '$id_perangkat',
                id_teknisi = '$id_teknisi',
                hasil_tindak_lanjut = '$hasil_tindak_lanjut',
                status_perangkat = '$status_perangkat',
                rating_kepuasan = '$rating_kepuasan',
                komentar = '$komentar',
                id_karyawan = '$id_karyawan'
            WHERE id_feedback = '$id_feedback'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil'); 
              location.href='home.php?page=data_feedback';</script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>
