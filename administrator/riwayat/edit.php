<?php
include '../includes/db.php';

$id = $_GET['id_riwayat'];
$sql = "SELECT * FROM riwayat WHERE id_riwayat = $id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) { die("Data tidak ditemukan"); }
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

              <h2 class="page-title">Form Edit Data Riwayat Kerusakan</h2>
              <p class="text-muted">Silahkan edit data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Data Riwayat Kerusakan</strong>
                </div>
                <div class="card-body">

                  <form method="POST">

                    <input type="hidden" name="id_riwayat" value="<?= $data['id_riwayat']; ?>">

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
                          <label>Tanggal Kerusakan</label>
                          <input type="date" name="tanggal_kerusakan" class="form-control"
                                 value="<?= $data['tanggal_kerusakan']; ?>" required>
                        </div>

                      </div>

                      <div class="col-md-6">

                        <div class="form-group mb-3">
                          <label>Jenis Kerusakan</label>
                          <input type="text" name="jenis_kerusakan" class="form-control"
                                 value="<?= $data['jenis_kerusakan']; ?>">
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

    $id = $_POST['id_riwayat'];
    $id_perangkat = $_POST['id_perangkat'];
    $tanggal_kerusakan = $_POST['tanggal_kerusakan'];
    $jenis_kerusakan = $_POST['jenis_kerusakan'];
    $id_teknisi = $_POST['id_teknisi'];

    $sql = "UPDATE riwayat SET
                id_perangkat = '$id_perangkat',
                tanggal_kerusakan = '$tanggal_kerusakan',
                jenis_kerusakan = '$jenis_kerusakan',
                id_teknisi = '$id_teknisi'
            WHERE id_riwayat = '$id'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil'); 
              location.href='home.php?page=data_riwayat';</script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>
