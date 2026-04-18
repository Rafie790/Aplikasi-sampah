<?php

include '../includes/db.php';

if (isset($_GET['id_user'])) {
    // ambil id_user dari query string tabel user    
    $id_user = $_GET['id_user'];

    // buat query hapus secara per id_user
    $sql = "DELETE FROM users WHERE id_user=$id_user";

    // apakah query hapus berhasil menghapus data di tabel user
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data user
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_users\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
