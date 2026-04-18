<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Penjadwalan Perawatan ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_penjadwalan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul Aktivitas</th>
                                            <th>Frekuensi</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Nama Lokasi</th>
                                            <th>Nama Teknisi</th>
                                            <th>Jenis Perawatan</th>
                                            <th>Tanggal Dijadwalkan</th>
                                            <th>Status Jadwal</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel penjadwalan
                                        $query = "SELECT  penjadwalan.*,
                                                                      perangkat.nama_perangkat,
                                                                      perangkat.kuantitas,
                                                                      lokasi.nama_lokasi,   
                                                                      teknisi.nama_teknisi
                                                    FROM 
                                                        penjadwalan
                                                    JOIN 
                                                        perangkat ON penjadwalan.id_perangkat = perangkat.id_perangkat
                                                    JOIN 
                                                        lokasi ON penjadwalan.id_lokasi = lokasi.id_lokasi
                                                    JOIN 
                                                        teknisi ON penjadwalan.id_teknisi = teknisi.id_teknisi";

                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['judul_aktivitas']; ?></td>
                                                <td><?= $data['frekuensi']; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['nama_lokasi']; ?></td>
                                                <td><?= $data['nama_teknisi']; ?></td>
                                                <td><?= $data['jenis_perawatan']; ?></td>
                                                <td><?= $data['tanggal_dijadwalkan']; ?></td>
                                                <td><?= $data['status_jadwal']; ?></td>

                                                <td>
                                                    <a href="home.php?page=edit_penjadwalan&id_jadwal=<?= $data['id_jadwal']; ?>"
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_penjadwalan&id_jadwal=<?= $data['id_jadwal']; ?>"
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
