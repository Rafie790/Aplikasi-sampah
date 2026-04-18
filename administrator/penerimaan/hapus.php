<?php

include '../includes/db.php';

if (isset($_GET['id_penerimaan'])) {
    // ambil id dari query string tabel penerimaan    
    $id_penerimaan = $_GET['id_penerimaan'];

    // buat query hapus secara per id
    $sql = "DELETE FROM penerimaan WHERE id_penerimaan=$id_penerimaan";

    // apakah query hapus berhasil menghapus data di tabel penerimaan
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data penerimaan
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_penerimaan\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
