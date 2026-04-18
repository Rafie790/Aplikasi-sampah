<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Karyawan</h2>

                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Tombol Aksi -->
                                <a href="?page=input_karyawan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Tabel -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Lengkap</th>
                                            <th>No HP</th>
                                            <th>Alamat</th>
                                            <th>Jabatan</th>
                                            <th>Divisi</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        $result = $db->query("SELECT * FROM karyawan");

                                        while ($row = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $row['nama_lengkap']; ?></td>
                                                <td><?= $row['no_hp']; ?></td>
                                                <td><?= $row['alamat']; ?></td>
                                                <td><?= $row['jabatan']; ?></td>
                                                <td><?= $row['divisi']; ?></td>
                                                <td><?= $row['email']; ?></td>
                                                <td><?= $row['status']; ?></td>
                                                <td>
                                                    <a href="home.php?page=edit_karyawan&id_karyawan=<?= $row['id_karyawan']; ?>" class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_karyawan&id_karyawan=<?= $row['id_karyawan']; ?>" class="btn btn-sm btn-danger">Hapus</a>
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
