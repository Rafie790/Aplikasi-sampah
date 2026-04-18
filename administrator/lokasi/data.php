<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Lokasi Perangkat ICT</h2>

                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <a href="?page=input_lokasi" class="btn btn-sm btn-dark">
                                    Tambah Lokasi <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>

                                <br><br>

                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Lokasi</th>
                                            <th>Deskripsi</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        $sql = "SELECT * FROM lokasi";
                                        $result = $db->query($sql);

                                        while ($row = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $row['nama_lokasi']; ?></td>
                                                <td><?= $row['deskripsi']; ?></td>

                                                <td>
                                                    <a href="home.php?page=edit_lokasi&id_lokasi=<?= $row['id_lokasi']; ?>" 
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_lokasi&id_lokasi=<?= $row['id_lokasi']; ?>" 
                                                       class="btn btn-sm btn-danger">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
