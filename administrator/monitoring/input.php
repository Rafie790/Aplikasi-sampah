<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Data Monitoring</h2>
              <p class="text-muted">Silahkan masukan data monitoring perangkat.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Monitoring</strong>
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
                        <label>Kondisi</label>
                        <select name="kondisi" class="form-control" required>
                          <option value="">-- Pilih Kondisi --</option>
                          <option value="Aktif">Aktif</option>
                          <option value="Rusak">Rusak</option>
                          <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                        </select>
                      </div>

                    </div>

                    <div class="col-md-6">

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
    $kondisi      = $_POST['kondisi'];
    $id_teknisi   = $_POST['id_teknisi'];

    $sql = "INSERT INTO monitoring (id_perangkat, kondisi, id_teknisi)
            VALUES ('$id_perangkat', '$kondisi', '$id_teknisi')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_monitoring';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
