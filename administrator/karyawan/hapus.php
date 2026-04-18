<?php

include '../includes/db.php';

if (isset($_GET['id_karyawan'])) {
    // ambil id dari query string tabel karyawan 
    $id_karyawan = $_GET['id_karyawan'];

    // buat query hapus secara per id
    $sql = "DELETE FROM karyawan WHERE id_karyawan=$id_karyawan";

    // apakah query hapus berhasil menghapus data di tabel karyawan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data karyawan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_karyawan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
