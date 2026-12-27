<?php
session_start();

include_once('../connection.php');
if (!isset($_SESSION['name'])) {
    header("Location: loginadmin.php");
    exit;
}

$query = "SELECT COUNT(*) AS jumlah_pengajuan FROM lembur";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);
$jumlah_pengajuan = $row['jumlah_pengajuan'];

$query = "SELECT COUNT(*) AS jumlah_lembur FROM lembur WHERE flag = 'Setuju'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);
$jumlah_lembur = $row['jumlah_lembur'];

$query_pegawai = "SELECT COUNT(*) AS jumlah_pegawai FROM pegawai";
$result_pegawai = mysqli_query($koneksi, $query_pegawai);
$row_pegawai = mysqli_fetch_assoc($result_pegawai);
$jumlah_pegawai = $row_pegawai['jumlah_pegawai'];


$queryMenunggu = "SELECT COUNT(*) AS menunggu FROM lembur WHERE flag = 'Menunggu'";
$resultMenunggu = mysqli_query($koneksi, $queryMenunggu);
$rowMenunggu = mysqli_fetch_assoc($resultMenunggu);
$menunggu = $rowMenunggu['menunggu'];

$queryDisetujui = "SELECT COUNT(*) AS Setuju FROM lembur WHERE flag = 'Setuju'";
$resultDisetujui = mysqli_query($koneksi, $queryDisetujui);
$rowDisetujui = mysqli_fetch_assoc($resultDisetujui);
$disetujui = $rowDisetujui['Setuju'];

$queryDitolak = "SELECT COUNT(*) AS Tolak FROM lembur WHERE flag = 'Tolak'";
$resultDitolak = mysqli_query($koneksi, $queryDitolak);
$rowDitolak = mysqli_fetch_assoc($resultDitolak);
$ditolak = $rowDitolak['Tolak'];

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Perta Mandiri Sejahtera</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/sidebars/">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/admin.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        input[type="text"] {
            width: 550px;
            margin-right: 10px;
        }

        @media only screen and (max-width: 768px) {
            input[type="text"] {
                width: 370px;
                margin-right: 10px;
            }

            .btn-primary {
                font-size: 12px;
                width: 20x;
                height: 35px;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .cards-container {
                overflow-x: auto;
            }

            .card-title {
                font-size: 14px;
            }

            .card-text {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="home" viewBox="0 0 16 16">
            <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z" />
        </symbol>
        <symbol id="speedometer2" viewBox="0 0 16 16">
            <path d="M8 4a.5.5 0 0 1 .5.5V6a.5.5 0 0 1-1 0V4.5A.5.5 0 0 1 8 4zM3.732 5.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 10a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 10zm9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5zm.754-4.246a.389.389 0 0 0-.527-.02L7.547 9.31a.91.91 0 1 0 1.302 1.258l3.434-4.297a.389.389 0 0 0-.029-.518z" />
            <path fill-rule="evenodd" d="M0 10a8 8 0 1 1 15.547 2.661c-.442 1.253-1.845 1.602-2.932 1.25C11.309 13.488 9.475 13 8 13c-1.474 0-3.31.488-4.615.911-1.087.352-2.49.003-2.932-1.25A7.988 7.988 0 0 1 0 10zm8-7a7 7 0 0 0-6.603 9.329c.203.575.923.876 1.68.63C4.397 12.533 6.358 12 8 12s3.604.532 4.923.96c.757.245 1.477-.056 1.68-.631A7 7 0 0 0 8 3z" />
        </symbol>
        <symbol id="table" viewBox="0 0 16 16">
            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2zm15 2h-4v3h4V4zm0 4h-4v3h4V8zm0 4h-4v3h3a1 1 0 0 0 1-1v-2zm-5 3v-3H6v3h4zm-5 0v-3H1v2a1 1 0 0 0 1 1h3zm-4-4h4V8H1v3zm0-4h4V4H1v3zm5-3v3h4V4H6zm4 4H6v3h4V8z" />
        </symbol>
        <symbol id="people-circle" viewBox="0 0 16 16">
            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
        </symbol>
        <symbol id="grid" viewBox="0 0 16 16">
            <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z" />
        </symbol>
        <symbol id="collection" viewBox="0 0 16 16">
            <path d="M2.5 3.5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11zm2-2a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1h-7zM0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6v7zm1.5.5A.5.5 0 0 1 1 13V6a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-13z" />
        </symbol>
        <symbol id="logout" viewBox="0 0 24 24">
            <path d="M16.59 7.41L15.17 8.83L18.34 12L15.17 15.17L16.59 16.59L21.17 12L16.59 7.41Z"></path>
            <path d="M19 3H10C8.9 3 8 3.9 8 5V9H10V5H19V19H10V15H8V19C8 20.1 8.9 21 10 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3Z"></path>
        </symbol>
        <symbol id="trash" viewBox="0 0 16 16">
            <path d="M11 1.5a.5.5 0 0 0-.5-.5H5.5a.5.5 0 0 0-.5.5V2h6V1.5zM12 2H4V1.5A1.5 1.5 0 0 1 5.5 0h5A1.5 1.5 0 0 1 12 1.5V2zM2 2h12v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2z" />
        </symbol>
        <symbol id="book" viewBox="0 0 16 16">
            <path d="M1 2.828c.885-.37 2.154-.678 3.5-.678 1.38 0 2.63.316 3.5.781 0.87-.465 2.12-.781 3.5-.781 1.346 0 2.615.308 3.5.678V13.5a.5.5 0 0 1-.5.5h-2A3.5 3.5 0 0 0 8 17a3.5 3.5 0 0 0-4.5-3h-2a.5.5 0 0 1-.5-.5V2.828zM8 15a2.5 2.5 0 0 1 2.5-2.5H13V3.812a7.13 7.13 0 0 0-3.5-.812c-1.35 0-2.6.315-3.5.812v9.188c.318-.162.734-.3 1.152-.396.594-.14 1.247-.222 1.848-.222z" />
        </symbol>
        <symbol id="file" viewBox="0 0 16 16">
            <path d="M3 1h9a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM3 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H3zm3 1h5v4H6V1z" />
        </symbol>
        <symbol id="calculator" viewBox="0 0 16 16">
            <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2zm0 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3zm2 2h6v2H5V3zm0 3h6v2H5V6zm-2 3h2v2H3V9zm3 0h2v2H6V9zm3 0h2v2H9V9zm-6 3h2v2H3v-2zm3 0h2v2H6v-2zm3 0h2v2H9v-2z" />
        </symbol>
    </svg>

    <header>
        <div class="container-1" style="display: flex; align-items: center; margin-left: 10px;">
            <button class="sidebar-toggler btn btn-outline-light" onclick="toggleSidebar()" style="border: none; padding: 0; background: transparent; width: auto; height: auto; margin-right: 10px;">
                <i class="bi bi-list" style="font-size: 30px; color: white;" id="openSidebar"></i>
            </button>
            <p class="site-title" style="margin: 0;">Dashboard</p>
        </div>
    </header>



    <div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" id="sidebar" style="width: 280px;">
        <a class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <img src="../images/logo.png" alt="Logo" width="20" height="20" class="me-2">
            <span class="nama">PT. Perta Mandiri Sejahtera</span>
            <button class="btn btn-outline-light" onclick="toggleSidebar()" style="border: none; padding: 0; background: transparent; width: auto; height: auto; margin-bottom: 30px; margin-left:10px">
                <i class="bi bi-x-circle" style="font-size: 20px;" id="closeSidebar"></i>
            </button>
        </a>
        <hr class="hr">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="#" class="nav-link active" aria-current="page">
                    <svg class="bi me-2" width="16" height="16">
                        <use xlink:href="#home" />
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="../admin/datapengajuan/datapengajuan.php" class="nav-link text-white">
                    <svg class="bi me-2" width="16" height="16">
                        <use xlink:href="#file" />
                    </svg>
                    Data Pengajuan Lembur
                </a>
            </li>
            <li>
                <a href="../admin/datalembur/datalembur.php" class="nav-link text-white">
                    <svg class="bi me-2" width="16" height="16">
                        <use xlink:href="#table" />
                    </svg>
                    Data Lembur
                </a>
            </li>
            <li>
                <a href="../admin/datapegawai/datapegawai.php" class="nav-link text-white">
                    <svg class="bi me-2" width="16" height="16">
                        <use xlink:href="#people-circle" />
                    </svg>
                    Data Pegawai
                </a>
            </li>
            <li>
                <a href="../admin/dataperhitungan/dataperhitungan.php" class="nav-link text-white">
                    <svg class="bi me-2" width="16" height="16">
                        <use xlink:href="#calculator" />
                    </svg>
                    Data Perhitungan
                </a>
            </li>
        </ul>
        <hr>
        <div class="d-flex justify-content-end">
            <a href="../index.php" class="d-flex align-items-center text-white text-decoration-none" style="margin-right: 20px;">
                <span style="font-size: 1.25rem; margin-right: 10px;">Logout</span>
                <svg class="bi" width="20" height="20">
                    <use xlink:href="#logout" />
                </svg>
            </a>
        </div>
    </div>

    <div class="container">
        <div class="cards-container" style="margin-top: 50px;">
            <div class="col-md-4">
                <div class="card1">
                    <div class="card-body">
                        <h5 class="card-title">Data Pengajuan</h5>
                        <p class="card-text">Jumlah Data Pengajuan : <?php echo $jumlah_pengajuan; ?> Data</p>
                        <a href="../admin/datapengajuan/datapengajuan.php" class="btn btn-primary">More Info</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card1">
                    <div class="card-body">
                        <h5 class="card-title">Data Lembur</h5>
                        <p class="card-text">Jumlah Data Lembur : <?php echo $jumlah_lembur; ?> Data</p>
                        <a href="../admin/datalembur/datalembur.php" class="btn btn-primary">More Info</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card1">
                    <div class="card-body">
                        <h5 class="card-title">Data Pegawai</h5>
                        <p class="card-text">Jumlah Data Pegawai : <?php echo $jumlah_pegawai; ?> Data</p>
                        <a href="../admin/datapegawai/datapegawai.php" class="btn btn-primary">More Info</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="cards-container">
            <div class="col-4 col-md-4 px-1">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Pengajuan Menunggu</h5>
                        <p class="card-text"><?= $menunggu ?> Menunggu</p>
                    </div>
                </div>
            </div>

            <div class="col-4 col-md-4 px-1">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Pengajuan Disetujui</h5>
                        <p class="card-text"><?= $disetujui ?> Disetujui</p>
                    </div>
                </div>
            </div>

            <div class="col-4 col-md-4 px-1">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h5 class="card-title">Pengajuan Ditolak</h5>
                        <p class="card-text"><?= $ditolak ?> Ditolak</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-bottom" style="margin-top: 30px;"></div>
        <div class="row justify-content-center" style="margin-top: 30px;">
            <div class="col-md-6">
                <div class="login-box">
                    <form name="login-form" action="../addadmin.php" method="post" class="login-form" onsubmit="return validateForm()">
                        <h2 class="text-center">Register Admin</h2>
                        <div class="form-group">
                            <label class="form-label" for="name"> Nama</label>
                            <input type="nama" id="name" class="form-control" name="name" autocomplete="off" placeholder="Masukkan nama Anda" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" class="form-control" name="email" autocomplete="off" placeholder="Masukkan email Anda" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" class="form-control" name="password" autocomplete="off" placeholder="Masukkan password Anda" />
                        </div>
                        <div class="form-group">
                            <button type="submit" name="register" class="btn btn-login">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>Data Admin</span>
            </div>
            <div class="scrollable-table">
                <div class="card-body">
                    <table id="regisTable">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA</th>
                                <th>EMAIL</th>
                                <th>PASSWORD</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $user_flag = isset($_SESSION['flag']) ? $_SESSION['flag'] : 0;
                            $search = isset($_GET['search']) ? $_GET['search'] : '';
                            $query = "SELECT * FROM admin WHERE name LIKE '%$search%'";
                            $data = mysqli_query($koneksi, $query);
                            $no = 1;
                            while ($a = mysqli_fetch_array($data)) {
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td style="<?php echo ($a['flag'] == 1 && $user_flag != 1) ? 'color: red; font-style: italic;' : ''; ?>">
                                        <?php echo ($a['flag'] == 1 && $user_flag != 1) ? "Rahasia" : htmlspecialchars($a['name']); ?>
                                    </td>

                                    <td style="<?php echo ($a['flag'] == 1 && $user_flag != 1) ? 'color: red; font-style: italic;' : ''; ?>">
                                        <?php echo ($a['flag'] == 1 && $user_flag != 1) ? "Rahasia" : htmlspecialchars($a['email']); ?>
                                    </td>

                                    <td style="<?php echo ($a['flag'] == 1 && $user_flag != 1) ? 'color: red; font-style: italic;' : ''; ?>">
                                        <?php echo ($a['flag'] == 1 && $user_flag != 1) ? "Rahasia" : htmlspecialchars($a['password']); ?>
                                    </td>

                                    <td style="display: flex; justify-content: center; align-items: center; gap: 10px; font-size: 12px;">
                                        <?php
                                        if ($user_flag == 1 || ($user_flag != 1 && $a['flag'] != 1)) {
                                        ?>
                                            <a href="edit_admin.php?id_admin=<?php echo urlencode($a['id_admin']); ?>&aksi=ubah">
                                                <i class="bi bi-pencil-square" style="margin-left: 5px;"></i>
                                            </a>
                                        <?php } else { ?>
                                            <i class="bi bi-pencil-square" style="margin-left: 5px; color: gray; cursor: not-allowed;" title="Tidak bisa diedit"></i>
                                        <?php } ?>

                                        <a href="adminproses.php?id_admin=<?php echo urlencode($a['id_admin']); ?>&proses=proseshapus"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            <i class="bi bi-trash" width="9" height="9" style="color: red; margin-right: 5px;"></i>
                                        </a>
                                    </td>

                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>



    <script src="../js/sidebar.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#regisTable').DataTable({
                "searching": false,
                "lengthChange": false,
                "language": {
                    "sEmptyTable": "Tidak ada data yang tersedia di tabel",
                    "sInfo": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                    "sInfoEmpty": "Menampilkan 0 hingga 0 dari 0 data",
                    "sInfoFiltered": "(disaring dari _MAX_ total data)",
                    "sLengthMenu": "Tampilkan _MENU_ data",
                    "sLoadingRecords": "Sedang memuat...",
                    "sProcessing": "Sedang diproses...",
                    "sSearch": "Cari:",
                    "sZeroRecords": "Tidak ada data yang cocok ditemukan",
                    "oPaginate": {
                        "sFirst": "Pertama",
                        "sPrevious": "Sebelumnya",
                        "sNext": "Selanjutnya",
                        "sLast": "Terakhir"
                    },
                    "oAria": {
                        "sSortAscending": ": aktifkan untuk mengurutkan kolom ini secara menaik",
                        "sSortDescending": ": aktifkan untuk mengurutkan kolom ini secara menurun"
                    }
                },
                "initComplete": function() {
                    $('.dataTables_info').css({
                        'font-size': '12px',
                        'color': '#333',
                        'padding': '5px 10px'
                    });



                    $('.dataTables_paginate a').css({
                        'font-size': '12px',
                        'color': '#333',
                        'padding': '5px 10px'
                    });

                    $('.dataTables_paginate').css({
                        'font-size': '12px',
                        'color': '#333',
                        'padding': '5px 10px'
                    });
                }
            });

            $('#dateSearch').on('change', function() {
                var searchDate = this.value;
                table.column(5).search(searchDate).draw();
            });
        });
    </script>


</body>

</html>