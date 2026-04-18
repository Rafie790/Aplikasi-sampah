<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Perawatan Perangkat ICT</h2>
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Aksi -->
                                <a href="?page=input_pemeliharaan" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Table -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Judul Aktivitas Jadwal</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Jenis Pemeliharaan</th>
                                            <th>Status Penyelesaian</th>
                                            <th>Biaya</th>
                                            <th>Nama Teknisi</th>
                                            <th>Foto Bukti</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        // Query sesuai tabel pemeliharaan
                                        $query = "SELECT  pemeliharaan.*,
                                                                      perangkat.nama_perangkat,
                                                                      perangkat.kuantitas,     
                                                                      penjadwalan.judul_aktivitas,  
                                                                      teknisi.nama_teknisi
                                                    FROM 
                                                        pemeliharaan
                                                    JOIN 
                                                        perangkat ON pemeliharaan.id_perangkat = perangkat.id_perangkat
                                                    JOIN 
                                                        penjadwalan ON pemeliharaan.id_jadwal = penjadwalan.id_jadwal
                                                    JOIN 
                                                        teknisi ON pemeliharaan.id_teknisi = teknisi.id_teknisi";
                                                        
                                        $result = $db->query($query);

                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['nama_perangkat']; ?></td>
                                                <td><?= $data['kuantitas']; ?></td>
                                                <td><?= $data['judul_aktivitas']; ?></td>
                                                <td><?= $data['tanggal_mulai']; ?></td>
                                                <td><?= $data['tanggal_selesai']; ?></td>
                                                <td><?= $data['jenis_pemeliharaan']; ?></td>
                                                <td><?= $data['status_penyelesaian']; ?></td>
                                                <td>Rp <?= number_format($data['biaya'], 0, ',', '.'); ?></td>
                                                <td><?= $data['nama_teknisi']; ?></td>
                                                <td>
                                                    <?php if (!empty($data['foto_bukti'])) { ?>
                                                        <a href="../uploads/pemeliharaan/<?= $data['foto_bukti']; ?>" target="_blank">
                                                            <img src="../uploads/pemeliharaan/<?= $data['foto_bukti']; ?>"
                                                                width="60" height="60"
                                                                class="img-thumbnail"
                                                                style="object-fit:cover;">
                                                        </a>
                                                    <?php } else { ?>
                                                        <span class="text-muted">Tidak ada</span>
                                                    <?php } ?>
                                                </td>


                                                <td>
                                                    <a href="home.php?page=edit_pemeliharaan&id_pemeliharaan=<?= $data['id_pemeliharaan']; ?>"
                                                       class="btn btn-sm btn-primary">Edit</a>

                                                    <a href="home.php?page=hapus_pemeliharaan&id_pemeliharaan=<?= $data['id_pemeliharaan']; ?>"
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
