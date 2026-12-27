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
            <h4>TAMBAH DATA PERHITUNGAN</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <form action="perhitunganproses.php?proses=prosestambah" method="post">
                        <div class="form-group">
                            <label>Pembagian Pada Upah/Bulan :</label>
                            <input type="number" name="bagi_upah" class="form-control" placeholder="Pembagian Pada Upah/Bulan" required>
                        </div>
                        <div class="form-group">
                            <label>Perkalian Pada Jam Ke 1 :</label>
                            <input type="number" name="kali_jam1" class="form-control" placeholder="Perkalian Pada Jam Ke 1" step="0.1" required>
                        </div>
                        <div class="form-group">
                            <label>Perkalian Pada Jam Ke 2 :</label>
                            <input type="number" name="kali_jam2_3" class="form-control" placeholder="Perkalian Pada Jam Ke 2 :" step="0.1" required>
                        </div>
                        <div class="form-group">
                            <label>Perkalian Pada Jam Ke 1-8 :</label>
                            <input type="number" name="kali_jam1_8" class="form-control" placeholder="Perkalian Pada Jam Ke 1-8" step="0.1" required>
                        </div>
                        <div class="modal-footer">
                            <a href="dataperhitungan.php" class="btn btn-primary">Kembali</a>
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