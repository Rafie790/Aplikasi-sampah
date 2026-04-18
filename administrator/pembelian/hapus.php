<?php

include '../includes/db.php';

if (isset($_GET['id_pembelian'])) {
    // ambil id dari query string tabel pembelian    
    $id_pembelian = $_GET['id_pembelian'];

    // buat query hapus secara per id
    $sql = "DELETE FROM pembelian WHERE id_pembelian=$id_pembelian";

    // apakah query hapus berhasil menghapus data di tabel pembelian
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data pembelian
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_pembelian\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
