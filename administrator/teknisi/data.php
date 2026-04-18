<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Teknisi</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_teknisi" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                               <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Nama Teknisi</th>
                                            <th>Bidang Keahlian</th>
                                            <th>No HP</th>
                                            <th>Email</th>
                                            <th>Status Teknisi</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query untuk tabel teknisi
                                        $query = "SELECT * FROM teknisi";
                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>

                                                <!-- Foto -->
                                                <td>
                                                    <?php if (!empty($data['foto'])) { ?>
                                                        <img src="../uploads/teknisi/<?= $data['foto']; ?>" width="50" class="img-thumbnail">
                                                    <?php } else { ?>
                                                        <span class="text-muted">Tidak Ada</span>
                                                    <?php } ?>
                                                </td>

                                                <td><?= $data['nama_teknisi']; ?></td>
                                                <td><?= $data['bidang_keahlian']; ?></td>
                                                <td><?= $data['no_hp']; ?></td>
                                                <td><?= $data['email']; ?></td>
                                                <td><?= $data['status']; ?></td>
                                                <td><?= $data['tanggal_bergabung']; ?></td>

                                                <td>
                                                    <a href="home.php?page=edit_teknisi&id_teknisi=<?= $data['id_teknisi']; ?>"
                                                    class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_teknisi&id_teknisi=<?= $data['id_teknisi']; ?>"
                                                    class="btn btn-sm btn-danger">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </div> <!-- .col-md-12 -->
                </div> <!-- .row -->
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
</main> <!-- main -->

