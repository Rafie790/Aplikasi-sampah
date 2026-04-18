<?php
include '../includes/db.php';

$id_user = $_GET['id_user'];

$sql = "SELECT * FROM users WHERE id_user = $id_user";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data user tidak ditemukan...");
}
?>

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
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>"  required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>"  required>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" name="password" value="<?= $data['password']; ?>"  class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Level</label>
                        <select name="level" class="form-control" required>
                            <option value="<?= $data['level']; ?>">(Terpilih) <?= $data['level']; ?></option>
                            <option value="Administrator">Administrator</option>
                            <option value="Teknisi">Teknisi</option>
                            <option value="Pimpinan">Pimpinan</option>
                            <option value="Karyawan">Karyawan</option>
                        </select>
                      </div>
                      

                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="update" type="submit">Simpan</button>
                  <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
                </div>
                </form>

              </div>
            </div>
        </div>
    </div>
</main>




<?php
include '../includes/db.php';

if (isset($_POST['update'])) {

    $id_user  = $_POST['id_user'];
    $username = $_POST['username'];
    $nama     = $_POST['nama'];
    $password     = $_POST['password'];
    $level    = $_POST['level'];

    $sql = "UPDATE users SET
                username = '$username',
                nama = '$nama',
                password = '$password',
                level = '$level'
            WHERE id_user = '$id_user'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_users';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
