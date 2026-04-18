<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Permintaan Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_permintaan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Permintaan</th>
                                            <th>Tujuan Penggunaan</th>
                                            <th>Kode Perangkat</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Kategori</th>
                                            <th>Status Persetujuan</th>
                                            <th>Tanggal Permintaan</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel permintaan
                                        $query = "SELECT * FROM permintaan";
                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['kode_permintaan']; ?></td>
                                                <td><?= $data['tujuan_penggunaan']; ?></td>
                                                <td><?= $data['kode_perangkat']; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['kategori']; ?></td>
                                               <!--<td><?php if ($data['status_persetujuan'] == 'Approved') { ?>
                                                            <a target="_blank" href="?page=cetak_spb&id_permintaan=<?php echo $data['id_permintaan']; ?>" class=" btn btn-sm btn-success">Cetak SPB</a>
                                                        <?php } else {
                                                            echo $data['status_persetujuan'];
                                                        } ?>
                                                </td>-->
                                                <td><?= $data['status_persetujuan']; ?></td>
                                                <td><?= $data['tanggal_permintaan']; ?></td>
                                                <td>
                                                    <a href="home.php?page=edit_permintaan&id_permintaan=<?= $data['id_permintaan']; ?>"
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                       &nbsp;

                                                    <a href="home.php?page=hapus_permintaan&id_permintaan=<?= $data['id_permintaan']; ?>"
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
