<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Penerimaan Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_penerimaan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor PO Pembelian</th>
                                            <th>Kode Permintaan</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Catatan Kondisi</th>
                                            <th>Keterangan</th>
                                            <th>Tanggal Penerimaan</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel penerimaan
                                        $query = "SELECT  penerimaan.*,
                                                                      permintaan.kode_permintaan,   
                                                                      pembelian.nomor_po
                                                    FROM 
                                                        penerimaan
                                                    JOIN 
                                                        permintaan ON penerimaan.id_permintaan = permintaan.id_permintaan
                                                    JOIN 
                                                        pembelian ON penerimaan.id_pembelian = pembelian.id_pembelian";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['nomor_po']; ?></td>
                                                <td><?= $data['kode_permintaan']; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['catatan_kondisi']; ?></td>
                                                <td><?= $data['keterangan']; ?></td>
                                                <td><?= $data['tanggal_penerimaan']; ?></td>

                                                <td>

                                                    <a href="home.php?page=hapus_penerimaan&id_penerimaan=<?= $data['id_penerimaan']; ?>"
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
