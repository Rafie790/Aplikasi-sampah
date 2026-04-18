<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Perawatan Perangkat ICT</h2>
              <p class="text-muted">Silahkan masukan data </p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Perawatan Perangkat ICT</strong>
                </div>

                <form method="POST" enctype="multipart/form-data">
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
                                        <label>Judul Aktivitas Jadwal</label>
                                        <select name="id_jadwal" class="form-control" required>
                                            <option value="">-- Pilih Judul Aktivitas Jadwal --</option>
                                            <?php
                                            $jaj = $db->query("SELECT * FROM penjadwalan");
                                            while($jadwal = $jaj->fetch_assoc()){
                                                echo "<option value='{$jadwal['id_jadwal']}'>{$jadwal['judul_aktivitas']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Deskripsi Pekerjaan</label>
                        <textarea name="deskripsi_pekerjaan" class="form-control"></textarea>
                      </div>

                      <div class="form-group mb-3">
    <label>Foto Bukti Pemeliharaan</label>
    <input type="file" name="foto_bukti" class="form-control" accept="image/*" required>
    <small class="text-muted">Format JPG, PNG, maksimal 2MB</small>
</div>


                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Jenis Pemeliharaan</label>
                        <select name="jenis_pemeliharaan" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Upgrade">Upgrade</option>
                            <option value="Pembersihan">Pembersihan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status Penyelesaian</label>
                        <select name="status_penyelesaian" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Tunda">Tunda</option>
                            <option value="Gagal">Gagal</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Biaya</label>
                        <input type="number" step="0.01" name="biaya" class="form-control">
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

                      <div class="form-group mb-3">
                        <label>Solusi Perbaikan</label>
                        <textarea name="solusi_perbaikan" class="form-control" required></textarea>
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
    $id_jadwal = $_POST['id_jadwal'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $jenis_pemeliharaan = $_POST['jenis_pemeliharaan'];
    $deskripsi_pekerjaan = $_POST['deskripsi_pekerjaan'];
    $solusi_perbaikan = $_POST['solusi_perbaikan'];
    $status_penyelesaian = $_POST['status_penyelesaian'];
    $biaya = $_POST['biaya'];
    $id_teknisi = $_POST['id_teknisi'];

    $foto_bukti = $_FILES['foto_bukti']['name'];
    $tmp_foto   = $_FILES['foto_bukti']['tmp_name'];

    $folder = "../uploads/pemeliharaan/";
    $nama_foto_baru = date('YmdHis') . '_' . $foto_bukti;

    // Validasi upload
    if (!empty($foto_bukti)) {
        move_uploaded_file($tmp_foto, $folder . $nama_foto_baru);
    } else {
        $nama_foto_baru = NULL;
    }


    $sql = "INSERT INTO pemeliharaan 
        (id_perangkat, id_jadwal, tanggal_mulai, tanggal_selesai, jenis_pemeliharaan, 
         deskripsi_pekerjaan, solusi_perbaikan, foto_bukti, status_penyelesaian, biaya, id_teknisi)
        VALUES 
        ('$id_perangkat', '$id_jadwal', '$tanggal_mulai', '$tanggal_selesai', 
         '$jenis_pemeliharaan', '$deskripsi_pekerjaan', '$solusi_perbaikan', 
         '$nama_foto_baru', '$status_penyelesaian', '$biaya', '$id_teknisi')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_pemeliharaan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
