<?php
include '../includes/db.php';

$id = $_GET['id_monitoring'];
$sql = "SELECT * FROM monitoring WHERE id_monitoring = $id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan"); }
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

              <h2 class="page-title">Form Edit Data Monitoring</h2>
              <p class="text-muted">Silahkan edit data monitoring.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Data Monitoring</strong>
                </div>
                <div class="card-body">

                  <form method="POST">

                    <input type="hidden" name="id_monitoring" value="<?= $data['id_monitoring']; ?>">

                    <div class="row">

                      <div class="col-md-6">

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

                                    

                        <div class="form-group mb-3">
                          <label>Kondisi</label>
                          <select name="kondisi" class="form-control" required>
                            <option value="Aktif" <?= $data['kondisi']=='Aktif'?'selected':''; ?>>Aktif</option>
                            <option value="Rusak" <?= $data['kondisi']=='Rusak'?'selected':''; ?>>Rusak</option>
                            <option value="Dalam Perbaikan" <?= $data['kondisi']=='Dalam Perbaikan'?'selected':''; ?>>
                              Dalam Perbaikan
                            </option>
                          </select>
                        </div>

                      </div>

                      <div class="col-md-6">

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

    $id_monitoring = $_POST['id_monitoring'];
    $id_perangkat  = $_POST['id_perangkat'];
    $kondisi       = $_POST['kondisi'];
    $id_teknisi    = $_POST['id_teknisi'];

    $sql = "UPDATE monitoring SET
                id_perangkat = '$id_perangkat',
                kondisi = '$kondisi',
                id_teknisi = '$id_teknisi',
                update_terakhir = NOW()
            WHERE id_monitoring = '$id_monitoring'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil'); 
              location.href='home.php?page=data_monitoring';</script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>
