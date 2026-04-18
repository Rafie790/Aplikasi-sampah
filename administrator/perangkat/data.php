<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_perangkat" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Perangkat</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Kategori</th>
                                            <th>Merk</th>
                                            <th>Model</th>
                                            <th>Nomor Seri</th>
                                            <th>Kondisi</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel perangkat
                                        $query = "SELECT * FROM perangkat";
                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['kode_perangkat']; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['kategori']; ?></td>
                                                <td><?= $data['merk']; ?></td>
                                                <td><?= $data['model']; ?></td>
                                                <td><?= $data['nomor_seri']; ?></td>
                                                <td><?= $data['kondisi']; ?></td>
                                                <td><?= $data['status']; ?></td>

                                                <td>
                                                    <a href="home.php?page=edit_perangkat&id_perangkat=<?= $data['id_perangkat']; ?>"
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_perangkat&id_perangkat=<?= $data['id_perangkat']; ?>"
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Yakin ingin menghapus perangkat ini?');">
                                                       Hapus
                                                    </a>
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
