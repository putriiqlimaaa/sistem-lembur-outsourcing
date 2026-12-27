<?php
include_once('../../connection.php');

if ($_GET['aksi'] == 'ubah') {
?>
     <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PT. Perta Mandiri Sejahtera - Edit Lembur</title>
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/edit.css" rel="stylesheet">
    </head>
    <div class="container">
        <div class="card p-3">
            <h4>EDIT DATA PERHITUNGAN</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <?php
                    if (isset($_GET['no_perhitungan']) && is_numeric($_GET['no_perhitungan'])) {
                        $no_perhitungan = $_GET['no_perhitungan'];

                        $stmt = $koneksi->prepare("SELECT * FROM perhitungan WHERE no_perhitungan = ?");
                        $stmt->bind_param("i", $no_perhitungan);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($a = $result->fetch_array()) {
                    ?>
                            <form action="perhitunganproses.php?proses=prosesubah&no_perhitungan=<?php echo $a['no_perhitungan']; ?>" method="post">
                                <div class="form-group">
                                    <label>Pembagian Pada Upah/Bulan</label>
                                    <input type="number" name="bagi_upah" class="form-control" value="<?php echo htmlspecialchars($a['bagi_upah']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Perkalian Pada Jam Ke 1</label>
                                    <input type="number" name="kali_jam1" class="form-control" value="<?php echo htmlspecialchars($a['kali_jam1']); ?>" step="0.1" required>
                                </div>
                                <div class="form-group">
                                    <label>Perkalian Pada Jam Ke 2</label>
                                    <input type="number" name="kali_jam2_3" class="form-control" value="<?php echo htmlspecialchars($a['kali_jam2_3']); ?>" step="0.1" required>
                                </div>
                                <div class="form-group">
                                    <label>Perkalian Pada Jam Ke 1-8</label>
                                    <input type="number" name="kali_jam1_8" class="form-control" value="<?php echo htmlspecialchars($a['kali_jam1_8']); ?>" step="0.1" required>
                                </div>
                                <div class="modal-footer">
                                    <a href="dataperhitungan.php" class="btn btn-primary">Kembali</a>
                                    <input type="submit" class="btn btn-success" value="Ubah">
                                </div>
                            </form>
                    <?php
                        } else {
                            echo "Data tidak ditemukan.";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    </html>
<?php
}
?>