<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Pembelian Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_pembelian" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Permintaan</th>
                                            <th>Nomor PO</th>
                                            <th>Tanggal PO</th>
                                            <th>Nama Vendor</th>
                                            <th>Nomor Kontrak</th>
                                            <th>Total Biaya Aktual</th>
                                            <th>Tanggal Pengiriman Dijadwalkan</th>
                                            <th>Status Pembelian</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel pembelian
                                        $query = "SELECT  pembelian.*, 
                                                                      permintaan.kode_permintaan
                                                    FROM 
                                                        pembelian
                                                    JOIN 
                                                        permintaan ON pembelian.id_permintaan = permintaan.id_permintaan";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['kode_permintaan']; ?></td>
                                                <td><?= $data['nomor_po']; ?></td>
                                                <td><?= $data['tanggal_po']; ?></td>
                                                <td><?= $data['nama_vendor']; ?></td>
                                                <td><?= $data['nomor_kontrak']; ?></td>
                                                <td>Rp <?= number_format($data['total_biaya_aktual'], 0, ',', '.'); ?></td>
                                                <td><?= $data['tanggal_pengiriman_dijadwalkan']; ?></td>
                                                <td><?= $data['status_pembelian']; ?></td>

                                                <td>
                                                    <a href="home.php?page=edit_pembelian&id_pembelian=<?= $data['id_pembelian']; ?>"
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_pembelian&id_pembelian=<?= $data['id_pembelian']; ?>"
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
</main>
