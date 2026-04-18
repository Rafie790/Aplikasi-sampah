<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Data Teknisi</h2>
              <p class="text-muted">Silahkan masukan data.</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Teknisi</strong>
                </div>

                <form method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Nama Teknisi</label>
                        <input type="text" name="nama_teknisi" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Bidang Keahlian</label>
                        <select name="bidang_keahlian" class="form-control" required>
                            <option value="">-- Pilih Bidang --</option>
                            <option>Jaringan</option>
                            <option>Hardware</option>
                            <option>Software</option>
                            <option>Server</option>
                            <option>Telekomunikasi</option>
                            <option>Lainnya</option>
                        </select>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="TKJP (Tenaga kerja jasa penunjang)">TKJP (Tenaga kerja jasa penunjang)</option>
                            <option value="Pekerja (staff Pertamina)">Pekerja (staff Pertamina)</option>
                            <option value="Mitra Kerja">Mitra Kerja</option>
                        </select>
                      </div>

                     <div class="form-group mb-3">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                      </div>



                      <div class="form-group mb-3">
                        <label>Tanggal Bergabung</label>
                        <input type="date" name="tanggal_bergabung" class="form-control">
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

    $nama_teknisi      = $_POST['nama_teknisi'];
    $bidang_keahlian   = $_POST['bidang_keahlian'];
    $no_hp             = $_POST['no_hp'];
    $email             = $_POST['email'];
    $status            = $_POST['status'];
    $tanggal_bergabung = $_POST['tanggal_bergabung'];

    // Upload foto
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/teknisi/" . $foto);
    }

    $sql = "INSERT INTO teknisi 
            (foto, nama_teknisi, bidang_keahlian, no_hp, email, status, tanggal_bergabung)
            VALUES 
            ('$foto', '$nama_teknisi', '$bidang_keahlian', '$no_hp', '$email', '$status', '$tanggal_bergabung')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_teknisi';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
