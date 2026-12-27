<?php
include_once('../connection.php');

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
            <h4>EDIT DATA ADMIN</h4>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <?php
                    if (isset($_GET['id_admin']) && is_numeric($_GET['id_admin'])) {
                        $id_admin = $_GET['id_admin'];

                        $stmt = $koneksi->prepare("SELECT * FROM admin WHERE id_admin = ?");
                        $stmt->bind_param("i", $id_admin);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($a = $result->fetch_array()) {
                    ?>
                            <form action="adminproses.php?proses=prosesubah&id_admin=<?php echo $a['id_admin']; ?>" method="post">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($a['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" value="<?php echo htmlspecialchars($a['email']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" name="password" class="form-control" value="<?php echo htmlspecialchars($a['password']); ?>" required>
                                </div>

                                <div class="modal-footer">
                                    <a href="index.php" class="btn btn-primary">Kembali</a>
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