<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Data Karyawan</h2>
              <p class="text-muted">Silahkan masukan data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Karyawan</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                      </div>

                    </div>

                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Divisi</label>
                        <input type="text" name="divisi" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="TKJP (Tenaga kerja jasa penunjang)">TKJP (Tenaga kerja jasa penunjang)</option>
                            <option value="Pekerja (staff Pertamina)">Pekerja (staff Pertamina)</option>
                            <option value="Mitra Kerja">Mitra Kerja</option>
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

    $nama_lengkap = $_POST['nama_lengkap'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];
    $divisi = $_POST['divisi'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $sql = "INSERT INTO karyawan (nama_lengkap, no_hp, alamat, jabatan, divisi, email, status)
            VALUES ('$nama_lengkap', '$no_hp', '$alamat', '$jabatan', '$divisi', '$email', '$status')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_karyawan';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
