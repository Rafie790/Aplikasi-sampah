<?php

include '../includes/db.php';

if (isset($_GET['id_lokasi'])) {
    // ambil id dari query string tabel lokasi    
    $id_lokasi = $_GET['id_lokasi'];

    // buat query hapus secara per id
    $sql = "DELETE FROM lokasi WHERE id_lokasi=$id_lokasi";

    // apakah query hapus berhasil menghapus data di tabel lokasi
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data lokasi
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_lokasi\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
