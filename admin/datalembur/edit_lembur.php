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
            <h4>EDIT DATA LEMBUR</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <?php
                    if (isset($_GET['no_lembur']) && is_numeric($_GET['no_lembur'])) {
                        $no_lembur = $_GET['no_lembur'];

                        $stmt_bagi = $koneksi->prepare("SELECT * FROM perhitungan");
                        $stmt_bagi->execute();
                        $result_bagi = $stmt_bagi->get_result();

                        $bagi_upah = 0;
                        $kali_jam1 = 0;
                        $kali_jam2_3 = 0;
                        $kali_jam1_8 = 0;

                        if ($bagi_kali = $result_bagi->fetch_array()) {
                            $bagi_upah = isset($bagi_kali['bagi_upah']) ? $bagi_kali['bagi_upah'] : 0;
                            $kali_jam1 = isset($bagi_kali['kali_jam1']) ? $bagi_kali['kali_jam1'] : 0;
                            $kali_jam2_3 = isset($bagi_kali['kali_jam2_3']) ? $bagi_kali['kali_jam2_3'] : 0;
                            $kali_jam1_8 = isset($bagi_kali['kali_jam1_8']) ? $bagi_kali['kali_jam1_8'] : 0;
                        }

                        $stmt = $koneksi->prepare("SELECT * FROM lembur WHERE no_lembur = ?");
                        $stmt->bind_param("i", $no_lembur);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($a = $result->fetch_array()) {
                    ?>
                            <form action="lemburproses.php?proses=prosesubah&no_lembur=<?php echo $a['no_lembur']; ?>" method="post">
                                <div class="form-group">
                                    <label>Nama Pegawai</label>
                                    <input type="text" name="nama_pegawai" class="form-control" value="<?php echo htmlspecialchars($a['nama_pegawai']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($a['username']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Bagian</label>
                                    <input type="text" name="bagian" class="form-control" value="<?php echo htmlspecialchars($a['bagian']); ?>" readonly>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="form-group mb-0 me-2">
                                        <label>Upah / Bulan</label>
                                        <input type="number" id="upah_perbulan" name="upah_perbulan" class="form-control" value="<?php echo htmlspecialchars($a['upah_perbulan']); ?>" required>
                                    </div>
                                    <p class="mb-0">/</p>
                                    <div class="form-group mb-0 ms-2">
                                        <label>Pembagian</label>
                                        <input type="number" id="bagi_upah" name="bagi_upah" class="form-control" value="<?php echo htmlspecialchars($bagi_upah); ?>" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Tarif Lembur / Jam</label>
                                    <input type="text" name="tarif_lembur" class="form-control" value="<?php echo htmlspecialchars($a['tarif_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Hari</label>
                                    <input type="text" name="hari_lembur" class="form-control" value="<?php echo htmlspecialchars($a['hari_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="text" name="tgl_lembur" class="form-control" value="<?php echo htmlspecialchars($a['tgl_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Jam Lembur Mulai</label>
                                    <input type="text" name="jam_mulai_lembur" class="form-control" value="<?php echo htmlspecialchars($a['jam_mulai_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Jam Selesai Lembur</label>
                                    <input type="text" name="jam_selesai_lembur" class="form-control" value="<?php echo htmlspecialchars($a['jam_selesai_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Durasi Lembur</label>
                                    <input type="text" name="durasi_lembur" class="form-control" value="<?php echo htmlspecialchars($a['durasi_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Jam Real</label>
                                    <input type="text" name="jam_real" class="form-control" value="<?php echo htmlspecialchars($a['jam_real']); ?>" required>
                                </div>


                                <div class="d-flex align-items-center">
                                    <div class="form-group">
                                        <label>Jam Ke 1</label>
                                        <?php $jam_ke1_dibagi = ($kali_jam1 != 0) ? ($a['jam_ke1'] / $kali_jam1) : 0;  ?>
                                        <input type="text" name="jam_ke1" class="form-control" value="<?php echo htmlspecialchars($jam_ke1_dibagi); ?>" required>
                                    </div>
                                    <p class="mb-0" style="margin-left: 5px;">x</p>
                                    <div class="form-group mb-0 ms-2">
                                        <label>Perkalian</label>
                                        <input type="number" id="kali_jam1" name="kali_jam1" class="form-control" value="<?php echo htmlspecialchars($kali_jam1); ?>" readonly>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="form-group">
                                        <label>Jam Ke 2-3</label>
                                        <?php $jam_ke2_3_dibagi = ($kali_jam2_3 != 0) ? ($a['jam_ke2_3'] / $kali_jam2_3) : 0;  ?>
                                        <input type="text" name="jam_ke2_3" class="form-control" value="<?php echo htmlspecialchars($jam_ke2_3_dibagi); ?>" required>
                                    </div>
                                    <p class="mb-0" style="margin-left: 5px;">x</p>
                                    <div class="form-group mb-0 ms-2">
                                        <label>Perkalian</label>
                                        <input type="number" id="kali_jam2_3" name="kali_jam2_3" class="form-control" value="<?php echo htmlspecialchars($kali_jam2_3); ?>" readonly>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <div class="form-group">
                                        <label>Jam Ke 1-8</label>
                                        <?php $jam_ke1_8_dibagi = ($kali_jam1_8 != 0) ? $a['jam_ke1_8'] / $bagi_kali['kali_jam1_8'] : 0; ?>
                                        <input type="text" name="jam_ke1_8" class="form-control" value="<?php echo htmlspecialchars($jam_ke1_8_dibagi); ?>" required>
                                    </div>
                                    <p class="mb-0" style="margin-left: 5px;">x</p>
                                    <div class="form-group mb-0 ms-2">
                                        <label>Perkalian</label>
                                        <input type="number" id="kali_jam1_8" name="kali_jam1_8" class="form-control" value="<?php echo htmlspecialchars($kali_jam1_8); ?>" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Total Jam Lembur</label>
                                    <input type="text" name="total_jam_lembur" class="form-control" value="<?php echo htmlspecialchars($a['total_jam_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Upah Lembur</label>
                                    <input type="text" name="upah_lembur" class="form-control" value="<?php echo htmlspecialchars($a['upah_lembur']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Upah Lembur Per Orang</label>
                                    <input type="text" name="upah_lembur" class="form-control" value="<?php echo htmlspecialchars($a['upah_lembur']); ?>" readonly>
                                </div>
                                <div class="modal-footer">
                                    <a href="datalembur.php" class="btn btn-primary">Kembali</a>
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