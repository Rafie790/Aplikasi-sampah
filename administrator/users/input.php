<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Users</h2>
              <p class="text-muted">Silahkan masukan data pengguna.</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Data Users</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                 <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Level</label>
                        <select name="level" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Administrator">Administrator</option>
                            <option value="Teknisi">Teknisi</option>
                            <option value="Pimpinan">Pimpinan</option>
                            <option value="Karyawan">Karyawan</option>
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

    $username  = $_POST['username'];
    $nama      = $_POST['nama'];
    $password  = $_POST['password'];
    $level     = $_POST['level'];

    $sql = "INSERT INTO users (nama, username, password, level)
            VALUES ( '$nama', '$username', '$password', '$level')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_users';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
