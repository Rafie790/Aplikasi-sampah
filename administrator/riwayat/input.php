<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Data Riwayat Kerusakan</h2>
              <p class="text-muted">Silahkan masukan data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Riwayat Kerusakan</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <div class="col-md-6">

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
                        <label>Tanggal Kerusakan</label>
                        <input type="date" name="tanggal_kerusakan" class="form-control" required>
                      </div>

                    </div>

                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Jenis Kerusakan</label>
                        <input type="text" name="jenis_kerusakan" class="form-control">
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

    $id_perangkat = $_POST['id_perangkat'];
    $tanggal_kerusakan = $_POST['tanggal_kerusakan'];
    $jenis_kerusakan = $_POST['jenis_kerusakan'];
    $id_teknisi = $_POST['id_teknisi'];

    $sql = "INSERT INTO riwayat 
            (id_perangkat, tanggal_kerusakan, jenis_kerusakan, id_teknisi)
            VALUES 
            ('$id_perangkat', '$tanggal_kerusakan', '$jenis_kerusakan', '$id_teknisi')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_riwayat';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
