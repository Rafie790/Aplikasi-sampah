<?php

include '../includes/db.php';

if (isset($_GET['id_teknisi'])) {
    // ambil id dari query string tabel teknisi    
    $id_teknisi = $_GET['id_teknisi'];

    // buat query hapus secara per id
    $sql = "DELETE FROM teknisi WHERE id_teknisi=$id_teknisi";

    // apakah query hapus berhasil menghapus data di tabel teknisi
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data teknisi
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_teknisi\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
