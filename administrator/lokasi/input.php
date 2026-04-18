<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">

                <h2 class="page-title">Form Data Lokasi Perangkat ICT</h2>
                <p class="text-muted">Silahkan masukan data.</p>

                <div class="card shadow mb-4">
                    <div class="card-header">
                        <strong class="card-title">Form Data Lokasi Perangkat ICT</strong>
                    </div>

                    <form method="POST">
                    <div class="card-body">

                           <div class="row">

                            <div class="col-md-6">

                            <div class="form-group mb-3">
                                <label>Nama Lokasi</label>
                                <input type="text" name="nama_lokasi" class="form-control" required>
                            </div>

                            </div>

                            <div class="col-md-6">

                            <div class="form-group mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"></textarea>
                            </div>

                            </div>

                    </div>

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

    $nama_lokasi = $_POST['nama_lokasi'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "INSERT INTO lokasi (nama_lokasi, deskripsi)
            VALUES ('$nama_lokasi', '$deskripsi')";

    if ($db->query($sql)) {
        echo "<script>alert('Berhasil'); 
              location.href='home.php?page=data_lokasi';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>


