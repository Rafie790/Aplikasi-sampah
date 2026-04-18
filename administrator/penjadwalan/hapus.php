<?php

include '../includes/db.php';

if (isset($_GET['id_jadwal'])) {
    // ambil id dari query string tabel penjadwalan    
    $id_jadwal = $_GET['id_jadwal'];

    // buat query hapus secara per id
    $sql = "DELETE FROM penjadwalan WHERE id_jadwal=$id_jadwal";

    // apakah query hapus berhasil menghapus data di tabel penjadwalan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data penjadwalan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_penjadwalan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
