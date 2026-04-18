<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Feedback Pemeliharaan</h2>

                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">

                                <!-- Tombol Aksi -->
                                <a href="?page=input_feedback" class="btn btn-sm btn-dark">
                                    Tambahkan Data <i class="fe fe-plus-square fe-16 mx-2"></i>
                                </a>
                                <br><br>

                                <!-- Tabel -->
                                <table class="table datatables" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Permintaan</th>
                                            <th>Nama Perangkat</th>
                                            <th>Kuantitas</th>
                                            <th>Nama Teknisi</th>
                                            <th>Hasil Tindak Lanjut</th>
                                            <th>Status Perangkat</th>
                                            <th>Rating</th>
                                            <th>Komentar</th>
                                            <th>Nama Karyawan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $no = 1;

                                        $result = $db->query("SELECT  feedback.*,
                                                                      perangkat.nama_perangkat,
                                                                      perangkat.kuantitas,
                                                                      permintaan.kode_permintaan,   
                                                                      teknisi.nama_teknisi,
                                                                      karyawan.nama_lengkap
                                                    FROM 
                                                        feedback
                                                    JOIN 
                                                        perangkat ON feedback.id_perangkat = perangkat.id_perangkat
                                                    JOIN 
                                                        permintaan ON feedback.id_permintaan = permintaan.id_permintaan
                                                    JOIN 
                                                        karyawan ON feedback.id_karyawan = karyawan.id_karyawan
                                                    JOIN 
                                                        teknisi ON feedback.id_teknisi = teknisi.id_teknisi");

                                        while ($row = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $row['kode_permintaan']; ?></td>
                                                <td><?= $row['nama_perangkat']; ?></td>
                                                <td><?= $row['kuantitas']; ?></td>
                                                <td><?= $row['nama_teknisi']; ?></td>
                                                <td><?= $row['hasil_tindak_lanjut']; ?></td>
                                                <td>
                                                    <span class="badge <?= $row['status_perangkat'] == 'Normal' ? 'badge-success' : 'badge-danger'; ?>">
                                                        <?= $row['status_perangkat']; ?>
                                                    </span>
                                                </td>
                                                <td><?= $row['rating_kepuasan']; ?></td>
                                                <td><?= $row['komentar']; ?></td>
                                                <td><?= $row['nama_lengkap']; ?></td>
                                                <td>
                                                    <a href="home.php?page=edit_feedback&id_feedback=<?= $row['id_feedback']; ?>" class="btn btn-sm btn-primary">
                                                        Edit
                                                    </a>

                                                    <a href="home.php?page=hapus_feedback&id_feedback=<?= $row['id_feedback']; ?>" class="btn btn-sm btn-danger">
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
