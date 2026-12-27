<?php
include_once('../../connection.php');

if ($_GET['aksi'] == 'tambah') {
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
            <h4>TAMBAH DATA PEGAWAI</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <form action="pegawaiproses.php?proses=prosestambah" method="post">
                        <div class="form-group">
                            <label>Nama :</label>
                            <input type="text" name="nama_pegawai" class="form-control" placeholder="Nama" required>
                        </div>
                        <div class="form-group">
                            <label>Username :</label>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                            <label>Password :</label>
                            <input type="text" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="form-group">
                            <label>No Pegawai/No Kontrak :</label>
                            <input type="number" name="no_pegawai" class="form-control" placeholder="No Pegawai/No Kontrak" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin :</label><br>
                            <input type="radio" name="jenis_kelamin" value="Pria" id="Pria" required>
                            <label for="Pria">Pria</label>
                            <input type="radio" name="jenis_kelamin" value="Wanita" id="Wanita" required>
                            <label for="Wanita">Wanita</label>
                        </div>
                        <div class="form-group">
                            <label>Bagian :</label>
                            <input type="text" name="bagian" class="form-control" placeholder="Bagian" required>
                        </div>
                        <div class="form-group">
                            <label>Lokasi Kerja :</label>
                            <input type="text" name="lokasi_kerja" class="form-control" placeholder="Lokasi Kerja" required>
                        </div>
                        <div class="form-group">
                            <label>Status :</label><br>
                            <input type="radio" name="status" value="Lajang" id="Lajang" required>
                            <label for="Lajang">Lajang</label>
                            <input type="radio" name="status" value="Menikah" id="Menikah" required>
                            <label for="Menikah">Menikah</label>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Anak :</label>
                            <input type="number" name="jumlah_anak" class="form-control" placeholder="Jumlah Anak" required>
                        </div>
                        <div class="form-group">
                            <label>Golongan Darah :</label><br>
                            <input type="radio" name="gol_darah" value="A" id="A" required>
                            <label for="A">A</label>
                            <input type="radio" name="gol_darah" value="B" id="B" required>
                            <label for="B">B</label>
                            <input type="radio" name="gol_darah" value="AB" id="AB" required>
                            <label for="AB">AB</label>
                            <input type="radio" name="gol_darah" value="O" id="O" required>
                            <label for="O">O</label>
                        </div>
                        <div class="form-group">
                            <label>Nama Ibu Kandung :</label>
                            <input type="text" name="nama_ibu_kandung" class="form-control" placeholder="Nama Ibu Kandung" required>
                        </div>
                        <div class="form-group">
                            <label>Email :</label>
                            <input type="text" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir :</label>
                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Tempat Lahir" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir :</label>
                            <input type="date" name="tgl_lahir" class="form-control" placeholder="Tanggal Lahir" required>
                        </div>
                        <div class="form-group">
                            <label>Umur :</label>
                            <input type="number" name="umur" class="form-control" placeholder="Umur" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat Sekarang :</label>
                            <input type="text" name="alamat_sekarang" class="form-control" placeholder="Alamat Sekarang" required>
                        </div>
                        <div class="form-group">
                            <label>No Telpon :</label>
                            <input type="text" name="no_telp" class="form-control" placeholder="No Telpon" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor KTP :</label>
                            <input type="number" name="no_ktp" class="form-control" placeholder="Nomor KTP" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor NPWP :</label>
                            <input type="text" name="no_npwp" class="form-control" placeholder="Nomor NPWP" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor BPJS Kesehatan :</label>
                            <input type="number" name="no_bpjs_kesehatan" class="form-control" placeholder="Nomor BPJS Kesehatan" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor BPJS Ketenagakerjaan :</label>
                            <input type="number" name="no_bpjs_ketenagakerjaan" class="form-control" placeholder="Nomor BPJS Ketenagakerjaan" required>
                        </div>
                        <div class="form-group">
                            <label>Aktivasi:</label><br>
                            <input type="radio" name="flag_blokir" value="Aktif" id="Aktif" required>
                            <label for="Aktif">Aktif</label>
                            <input type="radio" name="flag_blokir" value="Tidak Aktif" id="Tidak_Aktif" required>
                            <label for="Tidak_Aktif">Tidak Aktif</label>
                        </div>
                        <div class="modal-footer">
                            <a href="datapegawai.php" class="btn btn-primary">Kembali</a>
                            <input type="submit" class="btn btn-success" value="Simpan">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </html>
<?php
}
?>