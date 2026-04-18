<?php
include '../includes/db.php';

$id_penerimaan = $_GET['id_penerimaan'];

$sql = "SELECT * FROM penerimaan WHERE id_penerimaan = $id_penerimaan";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data penerimaan tidak ditemukan...");
}
?>
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
              <h2 class="page-title">Form Edit Penerimaan Perangkat ICT</h2>
              <p class="text-muted">Silahkan ubah data.</p>

              <div class="card shadow mb-4">
                <div class="card-header">
                  <strong class="card-title">Form Edit Penerimaan Perangkat ICT</strong>
                </div>

                <form method="POST">
                <div class="card-body">
                  <div class="row">

                    <!-- KOLOM KIRI -->
                    <div class="col-md-6">

                      <input type="hidden" name="id_penerimaan" value="<?= $data['id_penerimaan']; ?>">

                      <div class="form-group mb-3">
                                        <label>Nomor PO Pembelian</label>
                                        <select name="id_pembelian" class="form-control" required>
                                            <?php
                                            $pembelian = $db->query("SELECT * FROM pembelian");
                                            while($npp = $pembelian->fetch_assoc()) {
                                                $selected = ($npp['id_pembelian'] == $data['id_pembelian']) ? "selected" : "";
                                                echo "<option value='{$npp['id_pembelian']}' $selected>{$npp['nomor_po']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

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
                                        <label>Nama Perangkat</label>
                                        <select name="id_perangkat" class="form-control" required>
                                            <?php
                                            $perangkat = $db->query("SELECT * FROM perangkat");
                                            while($np = $perangkat->fetch_assoc()) {
                                                $selected = ($np['id_perangkat'] == $data['id_perangkat']) ? "selected" : "";
                                                echo "<option value='{$np['id_perangkat']}' $selected>{$np['nama_perangkat']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                      <div class="form-group mb-3">
                        <label>Tanggal Penerimaan</label>
                        <input type="date" name="tanggal_penerimaan" class="form-control"
                               value="<?= $data['tanggal_penerimaan']; ?>" required>
                      </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="col-md-6">

                      <div class="form-group mb-3">
                        <label>Kuantitas</label>
                        <input type="number" name="kuantitas" class="form-control"
                               value="<?= $data['kuantitas']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Catatan Kondisi</label>
                        <input type="text" name="catatan_kondisi" class="form-control"
                               value="<?= $data['catatan_kondisi']; ?>" required>
                      </div>

                      <div class="form-group mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" required><?= $data['keterangan']; ?></textarea>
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

    $id_penerimaan = $_POST['id_penerimaan'];
    $id_pembelian = $_POST['id_pembelian'];
    $id_permintaan = $_POST['id_permintaan'];
    $id_perangkat = $_POST['id_perangkat'];
    $kuantitas = $_POST['kuantitas'];
    $catatan_kondisi = $_POST['catatan_kondisi'];
    $keterangan = $_POST['keterangan'];
    $tanggal_penerimaan = $_POST['tanggal_penerimaan'];

    $sql = "UPDATE penerimaan SET
                id_pembelian = '$id_pembelian',
                id_permintaan = '$id_permintaan',
                id_perangkat = '$id_perangkat',
                kuantitas = '$kuantitas',
                catatan_kondisi = '$catatan_kondisi',
                keterangan = '$keterangan',
                tanggal_penerimaan = '$tanggal_penerimaan'
            WHERE id_penerimaan = '$id_penerimaan'";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Berhasil'); 
        location.href='home.php?page=data_penerimaan';</script>";
    } else {
        echo "<script>alert('Gagal Update Data');</script>";
    }
}
?>
