<?php

$pg = $_GET['page'];

//FOLDER detail
if ($pg == "data_detail") {
	include "detail/data.php";
}
if ($pg == "edit_detail") {
	include "detail/edit.php";
}
if ($pg == "hapus_detail") {
	include "detail/hapus.php";
}
if ($pg == "input_detail") {
	include "detail/input.php";
}

//FOLDER karyawan
if ($pg == "data_karyawan") {
	include "karyawan/data.php";
}
if ($pg == "edit_karyawan") {
	include "karyawan/edit.php";
}
if ($pg == "hapus_karyawan") {
	include "karyawan/hapus.php";
}
if ($pg == "input_karyawan") {
	include "karyawan/input.php";
}

//FOLDER feedback
if ($pg == "data_feedback") {
	include "feedback/data.php";
}
if ($pg == "edit_feedback") {
	include "feedback/edit.php";
}
if ($pg == "hapus_feedback") {
	include "feedback/hapus.php";
}
if ($pg == "input_feedback") {
	include "feedback/input.php";
}

//FOLDER monitoring
if ($pg == "data_monitoring") {
	include "monitoring/data.php";
}
if ($pg == "edit_monitoring") {
	include "monitoring/edit.php";
}
if ($pg == "hapus_monitoring") {
	include "monitoring/hapus.php";
}
if ($pg == "input_monitoring") {
	include "monitoring/input.php";
}

//FOLDER riwayat
if ($pg == "data_riwayat") {
	include "riwayat/data.php";
}
if ($pg == "edit_riwayat") {
	include "riwayat/edit.php";
}
if ($pg == "hapus_riwayat") {
	include "riwayat/hapus.php";
}
if ($pg == "input_riwayat") {
	include "riwayat/input.php";
}

//FOLDER lokasi
if ($pg == "data_lokasi") {
	include "lokasi/data.php";
}
if ($pg == "edit_lokasi") {
	include "lokasi/edit.php";
}
if ($pg == "hapus_lokasi") {
	include "lokasi/hapus.php";
}
if ($pg == "input_lokasi") {
	include "lokasi/input.php";
}

//FOLDER pembelian
if ($pg == "data_pembelian") {
	include "pembelian/data.php";
}
if ($pg == "edit_pembelian") {
	include "pembelian/edit.php";
}
if ($pg == "hapus_pembelian") {
	include "pembelian/hapus.php";
}
if ($pg == "input_pembelian") {
	include "pembelian/input.php";
}

//FOLDER pemeliharaan
if ($pg == "data_pemeliharaan") {
	include "pemeliharaan/data.php";
}
if ($pg == "edit_pemeliharaan") {
	include "pemeliharaan/edit.php";
}
if ($pg == "hapus_pemeliharaan") {
	include "pemeliharaan/hapus.php";
}
if ($pg == "input_pemeliharaan") {
	include "pemeliharaan/input.php";
}

//FOLDER penempatan
if ($pg == "data_penempatan") {
	include "penempatan/data.php";
}
if ($pg == "edit_penempatan") {
	include "penempatan/edit.php";
}
if ($pg == "hapus_penempatan") {
	include "penempatan/hapus.php";
}
if ($pg == "input_penempatan") {
	include "penempatan/input.php";
}



//FOLDER penerimaan
if ($pg == "data_penerimaan") {
	include "penerimaan/data.php";
}
if ($pg == "edit_penerimaan") {
	include "penerimaan/edit.php";
}
if ($pg == "hapus_penerimaan") {
	include "penerimaan/hapus.php";
}
if ($pg == "input_penerimaan") {
	include "penerimaan/input.php";
}


//FOLDER penjadwalan
if ($pg == "data_penjadwalan") {
	include "penjadwalan/data.php";
}
if ($pg == "edit_penjadwalan") {
	include "penjadwalan/edit.php";
}
if ($pg == "hapus_penjadwalan") {
	include "penjadwalan/hapus.php";
}
if ($pg == "input_penjadwalan") {
	include "penjadwalan/input.php";
}


//FOLDER perangkat
if ($pg == "data_perangkat") {
	include "perangkat/data.php";
}
if ($pg == "edit_perangkat") {
	include "perangkat/edit.php";
}
if ($pg == "hapus_perangkat") {
	include "perangkat/hapus.php";
}
if ($pg == "input_perangkat") {
	include "perangkat/input.php";
}


//FOLDER permintaan
if ($pg == "data_permintaan") {
	include "permintaan/data.php";
}
if ($pg == "edit_permintaan") {
	include "permintaan/edit.php";
}
if ($pg == "hapus_permintaan") {
	include "permintaan/hapus.php";
}
if ($pg == "input_permintaan") {
	include "permintaan/input.php";
}


//FOLDER teknisi
if ($pg == "data_teknisi") {
	include "teknisi/data.php";
}
if ($pg == "edit_teknisi") {
	include "teknisi/edit.php";
}
if ($pg == "hapus_teknisi") {
	include "teknisi/hapus.php";
}
if ($pg == "input_teknisi") {
	include "teknisi/input.php";
}


//FOLDER users
if ($pg == "data_users") {
	include "users/data.php";
}
if ($pg == "edit_users") {
	include "users/edit.php";
}
if ($pg == "hapus_users") {
	include "users/hapus.php";
}
if ($pg == "input_users") {
	include "users/input.php";
}




//FOLDER laporan
if ($pg == "dashboard_laporan") {
	include "laporan/dashboard_laporan.php";
}

//FOLDER lap_data_teknisi
if ($pg == "lap_data_teknisi") {
	include "laporan/lap_data_teknisi.php";
}
//FOLDER lap_data_karyawan
if ($pg == "lap_data_karyawan") {
	include "laporan/lap_data_karyawan.php";
}
//FOLDER lap_data_perangkat
if ($pg == "lap_data_perangkat") {
	include "laporan/lap_data_perangkat.php";
}
//FOLDER lap_mutasi
if ($pg == "lap_mutasi") {
	include "laporan/lap_mutasi.php";
}
//FOLDER lap_jadwal
if ($pg == "lap_jadwal") {
	include "laporan/lap_jadwal.php";
}
//FOLDER lap_permintaan
if ($pg == "lap_permintaan") {
	include "laporan/lap_permintaan.php";
}
//FOLDER lap_pembelian
if ($pg == "lap_pembelian") {
	include "laporan/lap_pembelian.php";
}
//FOLDER lap_penerimaan
if ($pg == "lap_penerimaan") {
	include "laporan/lap_penerimaan.php";
}
//FOLDER lap_riwayat
if ($pg == "lap_riwayat") {
	include "laporan/lap_riwayat.php";
}
//FOLDER lap_kinerja
if ($pg == "lap_kinerja") {
	include "laporan/lap_kinerja.php";
}

//FOLDER lap_analisis
if ($pg == "lap_analisis") {
	include "laporan/lap_analisis.php";
}

//FOLDER lap_tren
if ($pg == "lap_tren") {
	include "laporan/lap_tren.php";
}

//FOLDER lap_efisiensi
if ($pg == "lap_efisiensi") {
	include "laporan/lap_efisiensi.php";
}

//FOLDER lap_prediksi
if ($pg == "lap_prediksi") {
	include "laporan/lap_prediksi.php";
}

//FOLDER cetak_spb
if ($pg == "cetak_spb") {
	include "laporan/cetak_spb.php";
}

//FOLDER cetak_bast
if ($pg == "cetak_bast") {
	include "laporan/cetak_bast.php";
}

