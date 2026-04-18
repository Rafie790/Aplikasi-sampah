<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Penempatan Perangkat ICT</h2>
              <p class="text-muted">Silahkan masukan data.</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Penempatan Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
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
                        <label>Kondisi Saat Serah Terima</label>
                        <textarea name="kondisi_saat_serah_terima" class="form-control" required></textarea>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Masukan Kuantitas Perangkat</label>
                        <input type="text" name="kuantitas" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Penempatan</label>
                        <input type="date" name="tanggal_penempatan" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                      </div>

                      

                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="simpan" type="submit">Simpan</button>
                </div>
                </form>

              </div> <!-- / .card -->
            </div>
        </div>
    </div>
</main>

<?php
include '../includes/db.php';

if (isset($_POST['simpan'])) {


    $id_perangkat = $_POST['id_perangkat'];
    $id_lokasi = $_POST['id_lokasi'];
    $kuantitas = $_POST['kuantitas'];
    $tanggal_penempatan = $_POST['tanggal_penempatan'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $kondisi_saat_serah_terima = $_POST['kondisi_saat_serah_terima'];

    $sql = "INSERT INTO penempatan 
            (id_perangkat, id_lokasi, kuantitas, tanggal_penempatan, tanggal_selesai, kondisi_saat_serah_terima)
            VALUES 
            ('$id_perangkat', '$id_lokasi', '$kuantitas', '$tanggal_penempatan', '$tanggal_selesai', '$kondisi_saat_serah_terima')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_penempatan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
    
?>
