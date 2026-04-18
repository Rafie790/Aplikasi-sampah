<?php

include '../includes/db.php';

if (isset($_GET['id_riwayat'])) {
    // ambil id dari query string tabel riwayat 
    $id_riwayat = $_GET['id_riwayat'];

    // buat query hapus secara per id
    $sql = "DELETE FROM riwayat WHERE id_riwayat=$id_riwayat";

    // apakah query hapus berhasil menghapus data di tabel riwayat
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data riwayat
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_riwayat\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
