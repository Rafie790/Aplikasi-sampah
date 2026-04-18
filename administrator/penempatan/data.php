<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Penempatan Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_penempatan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Perangkat</th>
                                            <th>Sisa Perangkat</th>
                                            <th>Nama Lokasi</th>
                                            <th>Tanggal Penempatan</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Kondisi Saat Serah Terima</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Sesuai tabel penempatan
                                        $query = "SELECT  penempatan.*,
                                                                      perangkat.nama_perangkat,
                                                                      perangkat.kuantitas,    
                                                                      lokasi.nama_lokasi
                                                    FROM 
                                                        penempatan
                                                    JOIN 
                                                        perangkat ON penempatan.id_perangkat = perangkat.id_perangkat
                                                    JOIN 
                                                        lokasi ON penempatan.id_lokasi = lokasi.id_lokasi";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['nama_lokasi']; ?></td>
                                                <td><?= $data['tanggal_penempatan']; ?></td>
                                                <td><?= $data['tanggal_selesai']; ?></td>
                                                <td><?= $data['kondisi_saat_serah_terima']; ?></td>

                                                <td>

                                                    <a href="home.php?page=hapus_penempatan&id_penempatan=<?= $data['id_penempatan']; ?>"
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
