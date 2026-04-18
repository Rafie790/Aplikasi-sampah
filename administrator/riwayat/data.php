<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Riwayat Kerusakan</h2>

                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Tombol Aksi -->
                                <a href="?page=input_riwayat" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Tabel -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Tanggal Kerusakan</th>
                                            <th>Jenis Kerusakan</th>
                                            <th>Nama Teknisi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        $result = $db->query("SELECT  riwayat.*,
                                                                      perangkat.nama_perangkat,  
                                                                      perangkat.kuantitas,    
                                                                      teknisi.nama_teknisi
                                                    FROM 
                                                        riwayat
                                                    JOIN 
                                                        perangkat ON riwayat.id_perangkat = perangkat.id_perangkat
                                                    JOIN 
                                                        teknisi ON riwayat.id_teknisi = teknisi.id_teknisi");

                                        while ($row = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $row['nama_perangkat']; ?></td>
                                                <td><?= $row['kuantitas']; ?></td>
                                                <td><?= date('d-m-Y', strtotime($row['tanggal_kerusakan'])); ?></td>
                                                <td><?= $row['jenis_kerusakan']; ?></td>
                                                <td><?= $row['nama_teknisi']; ?></td>
                                                <td>
                                                    <a href="home.php?page=edit_riwayat&id_riwayat=<?= $row['id_riwayat']; ?>" class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_riwayat&id_riwayat=<?= $row['id_riwayat']; ?>" class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                       Hapus
                                                    </a>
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
