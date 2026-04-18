<?php

include '../includes/db.php';

if (isset($_GET['id_monitoring'])) {
    // ambil id dari query string tabel monitoring 
    $id_monitoring = $_GET['id_monitoring'];

    // buat query hapus secara per id
    $sql = "DELETE FROM monitoring WHERE id_monitoring=$id_monitoring";

    // apakah query hapus berhasil menghapus data di tabel monitoring
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data monitoring
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_monitoring\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
