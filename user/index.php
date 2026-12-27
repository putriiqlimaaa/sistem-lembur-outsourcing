<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Perta Mandiri Sejahtera</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/user.css" rel="stylesheet">
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/checkout/">
</head>
<body>

    <header>
        <div class="container-1">
            <p class="site-title">PT. Perta Mandiri Sejahtera</p>
            <div class="text-end">
                <button type="button" class="btn btn-outline-light me-2" style="border: 2px solid #ffffff;" onclick="window.location.href='riwayat.php'">Riwayat</button>
                <button type="button" class="btn btn-warning" onclick="window.location.href='../index.php'">Keluar</button>
            </div>
        </div>
    </header>
    <div class="container">
        <main>
            <div class="text-center" style="margin-top: 40px;">
                <h2>PT. Perta Mandiri Sejahtera</h2>
                <p class="lead">Surat Perintah Kerja Lembur</p>
            </div>

            <div class="col-md-8 col-lg-8 mx-auto">
                <form action="submit.php?proses=prosestambah" method="post">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nama_pegawai" class="form-label">Nama Pekerja</label>
                            <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai"
                                value="<?php echo isset($_SESSION['nama_pegawai']) ? $_SESSION['nama_pegawai'] : ''; ?>"
                                placeholder="Nama Pekerja" readonly>
                        </div>

                        <div class="col-12" style="display: none;">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>"
                                placeholder="Username" readonly>
                        </div>

                        <div class="col-12">
                            <label for="bagian" class="form-label">Bagian</label>
                            <input type="text" class="form-control" id="bagian" name="bagian"
                                value="<?php echo isset($_SESSION['bagian']) ? $_SESSION['bagian'] : ''; ?>"
                                placeholder="Bagian" readonly>
                        </div>

                        <div class="col-12">
                            <label for="lokasi_kerja" class="form-label">Lokasi Kerja</label>
                            <input type="text" class="form-control" id="lokasi_kerja" name="lokasi_kerja"
                                value="<?php echo isset($_SESSION['lokasi_kerja']) ? $_SESSION['lokasi_kerja'] : ''; ?>"
                                placeholder="Lokasi Kerja" readonly>
                        </div>

                        <div class="col-12">
                            <label for="hari_lembur" class="form-label">Hari Lembur</label>
                            <input type="text" class="form-control" id="hari_lembur" name="hari_lembur" placeholder="Hari Lembur" required>
                        </div>

                        <div class="col-12">
                            <label for="tgl_lembur" class="form-label">Tanggal Lembur</label>
                            <input type="date" class="form-control" id="tgl_lembur" name="tgl_lembur" required>
                        </div>

                        <p class="mb-1">Jam Rencana Lembur</p>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="jam_mulai_lembur" class="form-label">Jam Mulai</label>
                                <input type="time" class="form-control" id="jam_mulai_lembur" name="jam_mulai_lembur" required>
                            </div>

                            <div class="col-sm-6">
                                <label for="jam_selesai_lembur" class="form-label">Jam Selesai</label>
                                <input type="time" class="form-control" id="jam_selesai_lembur" name="jam_selesai_lembur" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="alasan" class="form-label">Pekerjaan yang Dilemburkan</label>
                            <input type="text" class="form-control" id="alasan" name="alasan" placeholder="Pekerjaan yang Dilemburkan" required>
                        </div>

                        <hr class="my-4">
                        <button type="submit" class="w-100 btn btn-primary btn-lg">Submit</button>
                    </div>
                </form>
            </div>
        </main>

        <footer class="my-5 pt-5 text-muted text-center text-small">
            <p class="mb-1">Copyright © Pertamedika 2025</p>
        </footer>
    </div>
</body>

</html>