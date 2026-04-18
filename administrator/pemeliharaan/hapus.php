<?php

include '../includes/db.php';

if (isset($_GET['id_pemeliharaan'])) {
    // ambil id dari query string tabel pemeliharaan    
    $id_pemeliharaan = $_GET['id_pemeliharaan'];

    // buat query hapus secara per id
    $sql = "DELETE FROM pemeliharaan WHERE id_pemeliharaan=$id_pemeliharaan";

    // apakah query hapus berhasil menghapus data di tabel pemeliharaan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data pemeliharaan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_pemeliharaan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
