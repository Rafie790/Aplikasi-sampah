<?php

include '../includes/db.php';

if (isset($_GET['id_permintaan'])) {
    // ambil id dari query string tabel permintaan    
    $id_permintaan = $_GET['id_permintaan'];

    // buat query hapus secara per id
    $sql = "DELETE FROM permintaan WHERE id_permintaan=$id_permintaan";

    // apakah query hapus berhasil menghapus data di tabel permintaan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data permintaan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_permintaan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
