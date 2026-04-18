<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Pembelian</h2>
              <p class="text-muted">Silahkan masukan data</p>
              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Pembelian</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                                        <label>Kode Permintaan</label>
                                        <select name="id_permintaan" class="form-control" required>
                                            <option value="">-- Pilih Kode Permintaan --</option>
                                            <?php
                                            $kp = $db->query("SELECT * FROM permintaan");
                                            while($permintaan = $kp->fetch_assoc()){
                                                echo "<option value='{$permintaan['id_permintaan']}'>{$permintaan['kode_permintaan']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                      <div class="form-group mb-3">
                        <label>Nomor PO</label>
                        <input type="text" name="nomor_po" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal PO</label>
                        <input type="date" name="tanggal_po" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status </label>
                        <select name="status_pembelian" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="PO Issued">PO Issued</option>
                            <option value="In Transit">In Transit</option>
                            <option value="Received Partial">Received Partial</option>
                            <option value="Received Full">Received Full</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Nama Vendor</label>
                        <input type="text" name="nama_vendor" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Nomor Kontrak</label>
                        <input type="text" name="nomor_kontrak" class="form-control">
                      </div>

                      <div class="form-group mb-3">
                        <label>Total Biaya Aktual</label>
                        <input type="number" step="0.01" name="total_biaya_aktual" class="form-control" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Pengiriman Dijadwalkan</label>
                        <input type="date" name="tanggal_pengiriman_dijadwalkan" class="form-control">
                      </div>
                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="simpan" type="submit">Simpan</button>
                </div>
                </form>

              </div> <!-- / .card -->
            </div>
        </div>
    </div>
</main>

<?php
include '../includes/db.php';

if (isset($_POST['simpan'])) {

    $id_permintaan = $_POST['id_permintaan'];
    $nomor_po = $_POST['nomor_po'];
    $tanggal_po = $_POST['tanggal_po'];
    $nama_vendor = $_POST['nama_vendor'];
    $nomor_kontrak = $_POST['nomor_kontrak'];
    $total_biaya_aktual = $_POST['total_biaya_aktual'];
    $tanggal_pengiriman_dijadwalkan = $_POST['tanggal_pengiriman_dijadwalkan'];
    $status_pembelian = $_POST['status_pembelian'];

    $sql = "INSERT INTO pembelian 
            (id_permintaan, nomor_po, tanggal_po, nama_vendor, nomor_kontrak, total_biaya_aktual, tanggal_pengiriman_dijadwalkan, status_pembelian)
            VALUES 
            ('$id_permintaan', '$nomor_po', '$tanggal_po', '$nama_vendor', '$nomor_kontrak', '$total_biaya_aktual', '$tanggal_pengiriman_dijadwalkan', '$status_pembelian')";

    if ($db->query($sql) === TRUE) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_pembelian';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>
