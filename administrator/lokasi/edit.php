<?php
include '../includes/db.php';

$id = $_GET['id_lokasi'];

$sql = "SELECT * FROM lokasi WHERE id_lokasi = $id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

                <h2 class="page-title">Form Edit Data Lokasi Perangkat ICT</h2>
                <p class="text-muted">Silahkan ubah data.</p>

                <div class="card shadow mb-4">
                    <div class="card-header">
                        <strong class="card-title">Form Edit Data Lokasi Perangkat ICT</strong>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="id_lokasi" value="<?= $data['id_lokasi']; ?>">
                    <div class="card-body">

                           <div class="row">

                            <div class="col-md-6">

                            <div class="form-group mb-3">
                                <label>Nama Lokasi</label>
                                <input type="text" name="nama_lokasi" class="form-control" value="<?= $data['nama_lokasi']; ?>" required>
                            </div>

                            </div>

                            <div class="col-md-6">

                            <div class="form-group mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"><?= $data['deskripsi']; ?></textarea>
                            </div>

                            </div>

                    </div>

                            <button class="btn btn-dark" name="update" type="submit">Simpan</button>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>

<?php
if (isset($_POST['update'])) {

    $id = $_POST['id_lokasi'];
    $nama = $_POST['nama_lokasi'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "UPDATE lokasi SET
                nama_lokasi = '$nama',
                deskripsi = '$deskripsi'
            WHERE id_lokasi = '$id'";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil');
              location.href='home.php?page=data_lokasi';</script>";
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>
