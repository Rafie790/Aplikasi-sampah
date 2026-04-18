<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="mb-2 page-title">Data Users</h2>
                <div class="row my-4">
                    <!-- Small table -->
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">
                                <!-- table -->
                                <table class="table datatables" id="dataTable-1">
                                    <a href="?page=input_users" class="btn btn-sm btn-dark">Tambahkan Data <i class="fe fe-plus-square fe-16 fe-12 mx-2"></i></a>
                                    <br>
                                    <br>
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Level</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Sertakan file koneksi ke database
                                        include '../includes/db.php';

                                        // membuat nomor pada tabel dengan urut no-1
                                        $no = 1;

                                        // membuat query untuk menampilkan data pada tabel bidang
                                        $result = $db->query("SELECT * FROM users");

                                        // Memeriksa apakah data ditemukan
                                        if ($result->num_rows > 0);
                                        while ($data = $result->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $data['nama']; ?></td>
                                                <td><?php echo $data['username']; ?></td>
                                                <td><?php echo $data['level']; ?></td>
                                                <td>
                                                    <a class="btn btn-sm btn-primary" href="home.php?page=edit_users&id_user=<?php echo $data['id_user']; ?>">Edit</a>
                                                    <a class="btn btn-sm btn-danger" href="home.php?page=hapus_users&id_user=<?php echo $data['id_user']; ?>">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- simple table -->
                </div> <!-- end section -->
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
</main> <!-- main -->