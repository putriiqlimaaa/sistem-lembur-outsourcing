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

    <body>
        <div class="container mt-4">
            <div class="card p-4">
                <h4 class="mb-4">Edit Data Lembur</h4>
                <?php
                if (isset($_GET['no_lembur']) && is_numeric($_GET['no_lembur'])) {
                    $no_lembur = $_GET['no_lembur'];

                    $stmt = $koneksi->prepare("SELECT * FROM lembur WHERE no_lembur = ?");
                    $stmt->bind_param("i", $no_lembur);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($a = $result->fetch_array()) {
                ?>
                        <form action="pengajuanproses.php?proses=prosesubah&no_lembur=<?php echo $a['no_lembur']; ?>" method="post">
                            <div class="form-group mb-2">
                                <label>Nama Pegawai</label>
                                <input type="text" name="nama_pegawai" class="form-control" value="<?php echo htmlspecialchars($a['nama_pegawai']); ?>" readonly>
                            </div>

                            <div class="form-group mb-2">
                                <label>Bagian</label>
                                <input type="text" name="bagian" class="form-control" value="<?php echo htmlspecialchars($a['bagian']); ?>" readonly>
                            </div>

                            <div class="form-group mb-2">
                                <label>Lokasi Kerja</label>
                                <input type="text" name="lokasi_kerja" class="form-control" value="<?php echo htmlspecialchars($a['lokasi_kerja']); ?>" readonly>
                            </div>

                            <div class="form-group mb-2">
                                <label>Hari</label>
                                <input type="text" name="hari_lembur" class="form-control" value="<?php echo htmlspecialchars($a['hari_lembur']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Tanggal</label>
                                <input type="date" name="tgl_lembur" class="form-control" value="<?php echo htmlspecialchars($a['tgl_lembur']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Jam Mulai (Rencana)</label>
                                <input type="time" name="jam_mulai_lembur" class="form-control" value="<?php echo htmlspecialchars($a['jam_mulai_lembur']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Jam Selesai (Rencana)</label>
                                <input type="time" name="jam_selesai_lembur" class="form-control" value="<?php echo htmlspecialchars($a['jam_selesai_lembur']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Jam Mulai (Aktual)</label>
                                <input type="time" name="jam_mulai_aktual" class="form-control" value="<?php echo htmlspecialchars($a['jam_mulai_aktual']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Jam Selesai (Aktual)</label>
                                <input type="time" name="jam_selesai_aktual" class="form-control" value="<?php echo htmlspecialchars($a['jam_selesai_aktual']); ?>" required>
                            </div>

                            <div class="form-group mb-2">
                                <label>Pekerjaan yang Dilemburkan</label>
                                <input type="text" name="alasan" class="form-control" value="<?php echo htmlspecialchars($a['alasan']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Status</label><br>
                                <input type="radio" name="flag" value="Setuju" <?php echo (isset($a['flag']) && $a['flag'] == 'Setuju') ? 'checked' : ''; ?> id="Setuju" required>
                                <label for="Setuju">Setuju</label>
                                <input type="radio" name="flag" value="Tolak" <?php echo (isset($a['flag']) && $a['flag'] == 'Tolak') ? 'checked' : ''; ?> id="Tolak" required>
                                <label for="Tolak">Tolak</label>
                            </div>

                            <div class="text-end">
                                <a href="datapengajuan.php" class="btn btn-secondary">Kembali</a>
                                <input type="submit" class="btn btn-success" value="Ubah">
                            </div>
                        </form>
                <?php
                    } else {
                        echo "<div class='alert alert-warning'>Data tidak ditemukan.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Parameter tidak valid.</div>";
                }
                ?>
            </div>
        </div>
    </body>

    </html>
<?php
}
?>