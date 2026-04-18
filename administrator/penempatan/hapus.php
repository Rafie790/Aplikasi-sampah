<?php

include '../includes/db.php';

if (isset($_GET['id_penempatan'])) {
    // ambil id dari query string tabel penempatan    
    $id_penempatan = $_GET['id_penempatan'];

    // buat query hapus secara per id
    $sql = "DELETE FROM penempatan WHERE id_penempatan=$id_penempatan";

    // apakah query hapus berhasil menghapus data di tabel penempatan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data penempatan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_penempatan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
