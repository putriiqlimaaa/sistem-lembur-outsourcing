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
            <h4>EDIT DATA PEGAWAI</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <?php
                    if (isset($_GET['no_pegawai']) && is_numeric($_GET['no_pegawai'])) {
                        $no_pegawai = $_GET['no_pegawai'];

                        $stmt = $koneksi->prepare("SELECT * FROM pegawai WHERE no_pegawai = ?");
                        $stmt->bind_param("i", $no_pegawai);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($a = $result->fetch_array()) {
                    ?>
                            <form action="pegawaiproses.php?proses=prosesubah&no_pegawai=<?php echo $a['no_pegawai']; ?>" method="post">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama_pegawai" class="form-control" value="<?php echo htmlspecialchars($a['nama_pegawai']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($a['username']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control" value="<?php echo htmlspecialchars($a['password']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>No Pegawai/ No Kontrak</label>
                                    <input type="text" name="no_pegawai" class="form-control" value="<?php echo htmlspecialchars($a['no_pegawai']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin :</label><br>
                                    <input type="radio" name="jenis_kelamin" value="Pria" <?php echo (isset($a['jenis_kelamin']) && $a['jenis_kelamin'] == 'Pria') ? 'checked' : ''; ?> id="Pria" required>
                                    <label for="Pria">Pria</label>
                                    <input type="radio" name="jenis_kelamin" value="Wanita" <?php echo (isset($a['jenis_kelamin']) && $a['jenis_kelamin'] == 'Wanita') ? 'checked' : ''; ?> id="Wanita" required>
                                    <label for="Wanita">Wanita</label>
                                </div>
                                <div class="form-group">
                                    <label>Bagian</label>
                                    <input type="text" name="bagian" class="form-control" value="<?php echo htmlspecialchars($a['bagian']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Lokasi Kerja</label>
                                    <input type="text" name="lokasi_kerja" class="form-control" value="<?php echo htmlspecialchars($a['lokasi_kerja']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Status :</label><br>
                                    <input type="radio" name="status" value="Lajang" <?php echo (isset($a['status']) && $a['status'] == 'Lajang') ? 'checked' : ''; ?> id="Lajang" required>
                                    <label for="Lajang">Lajang</label>
                                    <input type="radio" name="status" value="Menikah" <?php echo (isset($a['status']) && $a['status'] == 'Menikah') ? 'checked' : ''; ?> id="Menikah" required>
                                    <label for="Menikah">Menikah</label>
                                </div>

                                <div class="form-group">
                                    <label>Jumlah Anak</label>
                                    <input type="text" name="jumlah_anak" class="form-control" value="<?php echo htmlspecialchars($a['jumlah_anak']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Golongan Darah :</label><br>
                                    <input type="radio" name="gol_darah" value="A" <?php echo (isset($a['gol_darah']) && $a['gol_darah'] == 'A') ? 'checked' : ''; ?> id="A" required>
                                    <label for="A">A</label>
                                    <input type="radio" name="gol_darah" value="B" <?php echo (isset($a['gol_darah']) && $a['gol_darah'] == 'B') ? 'checked' : ''; ?> id="B" required>
                                    <label for="B">B</label>
                                    <input type="radio" name="gol_darah" value="AB" <?php echo (isset($a['gol_darah']) && $a['gol_darah'] == 'AB') ? 'checked' : ''; ?> id="AB" required>
                                    <label for="AB">AB</label>
                                    <input type="radio" name="gol_darah" value="O" <?php echo (isset($a['gol_darah']) && $a['gol_darah'] == 'O') ? 'checked' : ''; ?> id="O" required>
                                    <label for="O">O</label>
                                </div>
                                <div class="form-group">
                                    <label>Nama Ibu Kandung</label>
                                    <input type="text" name="nama_ibu_kandung" class="form-control" value="<?php echo htmlspecialchars($a['nama_ibu_kandung']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" value="<?php echo htmlspecialchars($a['email']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control" value="<?php echo htmlspecialchars($a['tempat_lahir']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="text" name="tgl_lahir" class="form-control" value="<?php echo htmlspecialchars($a['tgl_lahir']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Umur</label>
                                    <input type="text" name="umur" class="form-control" value="<?php echo htmlspecialchars($a['umur']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Alamat Sekarang</label>
                                    <input type="text" name="alamat_sekarang" class="form-control" value="<?php echo htmlspecialchars($a['alamat_sekarang']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>No Telpon</label>
                                    <input type="text" name="no_telp" class="form-control" value="<?php echo htmlspecialchars($a['no_telp']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Nomor KTP</label>
                                    <input type="text" name="no_ktp" class="form-control" value="<?php echo htmlspecialchars($a['no_ktp']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Nomor NPWP</label>
                                    <input type="text" name="no_npwp" class="form-control" value="<?php echo htmlspecialchars($a['no_npwp']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Nomor BPJS Kesehatan</label>
                                    <input type="text" name="no_bpjs_kesehatan" class="form-control" value="<?php echo htmlspecialchars($a['no_bpjs_kesehatan']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Nomor BPJS Ketenagakerjaan</label>
                                    <input type="text" name="no_bpjs_ketenagakerjaan" class="form-control" value="<?php echo htmlspecialchars($a['no_bpjs_ketenagakerjaan']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Aktivasi:</label><br>
                                    <input type="radio" name="flag_blokir" value="Aktif" <?php echo (isset($a['flag_blokir']) && $a['flag_blokir'] == 'Aktif') ? 'checked' : ''; ?> id="Aktif" required>
                                    <label for="Aktif">Aktif</label>
                                    <input type="radio" name="flag_blokir" value="Tidak Aktif" <?php echo (isset($a['flag_blokir']) && $a['flag_blokir'] == 'Tidak Aktif') ? 'checked' : ''; ?> id="Tidak_Aktif" required>
                                    <label for="Tidak_Aktif">Tidak Aktif</label>
                                </div>
                                <div class="modal-footer">
                                    <a href="datapegawai.php" class="btn btn-primary">Kembali</a>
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