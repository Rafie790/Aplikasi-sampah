<?php

include '../includes/db.php';

if (isset($_GET['id_feedback'])) {
    // ambil id dari query string tabel feedback 
    $id_feedback = $_GET['id_feedback'];

    // buat query hapus secara per id
    $sql = "DELETE FROM feedback WHERE id_feedback=$id_feedback";

    // apakah query hapus berhasil menghapus data di tabel feedback
    if ($db->query($sql) === TRUE) {

        // jika berhasil menghapus data maka akan langsung ke halaman data feedback
        echo "<script type='text/javascript'>alert('Berhasil'); location.href=\"home.php?page=data_feedback\";</script>";
    } else {

        echo "Error: " . $sql . "<br>" . $db->error;
    }
}
