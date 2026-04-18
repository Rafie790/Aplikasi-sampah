<?php
include '../includes/db.php';

$id_pembelian = $_GET['id_pembelian'];

$sql = "SELECT * FROM pembelian WHERE id_pembelian = $id_pembelian";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pembelian tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Pembelian Perangkat ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Pembelian Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_pembelian" value="<?= $data['id_pembelian']; ?>">

                      <!-- ID permintaan -->
                                    <div class="form-group mb-3">
                                        <label>Kode Permintaan</label>
                                        <select name="id_permintaan" class="form-control" required>
                                            <?php
                                            $permintaan = $db->query("SELECT * FROM permintaan");
                                            while($kp = $permintaan->fetch_assoc()) {
                                                $selected = ($kp['id_permintaan'] == $data['id_permintaan']) ? "selected" : "";
                                                echo "<option value='{$kp['id_permintaan']}' $selected>{$kp['kode_permintaan']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                      <div class="form-group mb-3">
                        <label>Nomor PO</label>
                        <input type="text" name="nomor_po" class="form-control"
                               value="<?= $data['nomor_po']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal PO</label>
                        <input type="date" name="tanggal_po" class="form-control"
                               value="<?= $data['tanggal_po']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Status </label>
                        <select name="status_pembelian" class="form-control" required>
                            <option value="<?= $data['status_pembelian']; ?>">(Terpilih) <?= $data['status_pembelian']; ?></option>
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
                        <input type="text" name="nama_vendor" class="form-control"
                               value="<?= $data['nama_vendor']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Nomor Kontrak</label>
                        <input type="text" name="nomor_kontrak" class="form-control"
                               value="<?= $data['nomor_kontrak']; ?>">
                      </div>

                      <div class="form-group mb-3">
                        <label>Total Biaya Aktual</label>
                        <input type="number" step="0.01" name="total_biaya_aktual" class="form-control"
                               value="<?= $data['total_biaya_aktual']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Pengiriman Dijadwalkan</label>
                        <input type="date" name="tanggal_pengiriman_dijadwalkan" class="form-control"
                               value="<?= $data['tanggal_pengiriman_dijadwalkan']; ?>">
                      </div>

                    </div>
                  </div>

                  <br>
                  <button class="btn btn-dark" name="update" type="submit">Simpan</button>
                </div>
                </form>

              </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../includes/db.php';

if (isset($_POST['update'])) {

    $id_pembelian = $_POST['id_pembelian'];
    $id_permintaan = $_POST['id_permintaan'];
    $nomor_po = $_POST['nomor_po'];
    $tanggal_po = $_POST['tanggal_po'];
    $nama_vendor = $_POST['nama_vendor'];
    $nomor_kontrak = $_POST['nomor_kontrak'];
    $total_biaya_aktual = $_POST['total_biaya_aktual'];
    $tanggal_pengiriman_dijadwalkan = $_POST['tanggal_pengiriman_dijadwalkan'];
    $status_pembelian = $_POST['status_pembelian'];

    $sql = "UPDATE pembelian SET
                id_permintaan = '$id_permintaan',
                nomor_po = '$nomor_po',
                tanggal_po = '$tanggal_po',
                nama_vendor = '$nama_vendor',
                nomor_kontrak = '$nomor_kontrak',
                total_biaya_aktual = '$total_biaya_aktual',
                tanggal_pengiriman_dijadwalkan = '$tanggal_pengiriman_dijadwalkan',
                status_pembelian = '$status_pembelian'
            WHERE id_pembelian = '$id_pembelian'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_pembelian';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
