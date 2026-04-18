<?php

include '../includes/db.php';

if (isset($_GET['id_perangkat'])) {
    // ambil id dari query string tabel perangkat    
    $id_perangkat = $_GET['id_perangkat'];

    // buat query hapus secara per id
    $sql = "DELETE FROM perangkat WHERE id_perangkat=$id_perangkat";

    // apakah query hapus berhasil menghapus data di tabel perangkat
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data perangkat
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_perangkat\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
