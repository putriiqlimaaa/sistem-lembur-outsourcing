<?php
session_start();
include_once('../connection.php');

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Perta Mandiri Sejahtera</title>
    <link href="../css/login.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100vh;
            margin: 0;
            padding: 0;
            overflow-y: auto;
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 20px;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        #dataLemburTable th,
        #dataLemburTable td {
            font-size: 12px;
            padding: 10px;
        }

        .dataTables_wrapper table.dataTable th,
        .dataTables_wrapper table.dataTable td {
            font-size: 12px !important;
            padding: 10px !important;
        }

        .btn-c {
            background-color: rgb(54, 123, 213);
            color: white;
            width: 60px;
            height: 30px;
            font-size: 10px;
            justify-content: center;
            align-items: center;
            text-align: center;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <header>
        <div class="container-1">
            <p class="site-title">PT. Perta Mandiri Sejahtera</p>
            <div class="btn-container">
                <button type="button" class="btn btn-warning" onclick="window.location.href='index.php'">
                    &#x21A9;
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="d-flex justify-content-end" style="margin-top: 10px;">
            <form method="GET" action="" class="d-flex">
                <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
                <button type="submit" class="btn-c mt-4">Cari</button>
            </form>
        </div>
        <table id="lemburTable" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pekerja</th>
                    <th>Bagian</th>
                    <th>Lokasi Kerja</th>
                    <th>Hari Lembur</th>
                    <th>Tanggal Lembur</th>
                    <th>Jam Mulai (Rencana)</th>
                    <th>Jam Selesai (Rencana)</th>
                    <th>Jam Mulai (Aktual)</th>
                    <th>Jam Selesai (Aktual)</th>
                    <th>Pekerjaan yang Dilemburkan</th>
                    <th>Status Pengajuan</th>
                    <th>Cetak</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_SESSION['username'])) {
                    $username = mysqli_real_escape_string($koneksi, $_SESSION['username']);
                    $query = "SELECT * FROM lembur WHERE username = '$username'";
                    if (!empty($tanggal)) {
                        $query .= " AND DATE_FORMAT(tgl_lembur, '%Y-%m-%d') = '$tanggal'";
                    }
                    $query .= " ORDER BY tgl_lembur ASC";

                    $result = mysqli_query($koneksi, $query);
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                            <td>" . $no++ . "</td>
                            <td>" . htmlspecialchars($row['nama_pegawai']) . "</td>
                            <td>" . htmlspecialchars($row['bagian']) . "</td>
                            <td>" . htmlspecialchars($row['lokasi_kerja']) . "</td>
                            <td>" . htmlspecialchars($row['hari_lembur']) . "</td>
                            <td>" . htmlspecialchars($row['tgl_lembur']) . "</td>
                            <td>" . htmlspecialchars($row['jam_mulai_lembur']) . "</td>
                            <td>" . htmlspecialchars($row['jam_selesai_lembur']) . "</td>
                            <td>" . htmlspecialchars($row['jam_mulai_aktual']) . "</td>
                            <td>" . htmlspecialchars($row['jam_selesai_aktual']) . "</td>
                            <td>" . htmlspecialchars($row['alasan']) . "</td>
                            <td>";

                            $flag = htmlspecialchars($row['flag']);
                            if ($flag == 'Menunggu') {
                                echo '<span style="color: blue;"><i>Menunggu...</i></span>';
                            } elseif ($flag == 'Setuju') {
                                echo '<span style="color: green;">Setuju</span>';
                            } elseif ($flag == 'Tolak') {
                                echo '<span style="color: red;">Tolak</span>';
                            } else {
                                echo $flag;
                            }
                            echo "</td>
                            <td>";
                            if ($flag == 'Setuju') {
                                echo '<a href="cetakulang.php?no_lembur=' . urlencode($row['no_lembur']) . '">
                                    <i class="bi bi-printer"></i> 
                                    </a>';
                            } elseif ($flag == 'Menunggu') {
                                echo '<span style="color: blue;"><i>Menunggu...<i></span>';
                            } elseif ($flag == 'Tolak') {
                                echo '<span style="color: red;">Ditolak</span>';
                            }

                            echo "
                        </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' style='text-align:center;'>Tidak ada data lembur untuk Anda.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='11' style='text-align:center;'>Anda belum login.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <footer class="copyright">
        <div>
            <p class="mb-0">Copyright © Pertamedika 2025</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#lemburTable').DataTable({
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

            });

            $('.dataTables_paginate a').css({
                'font-size': '14px',
                'color': '#333',
                'padding': '5px 10px'
            });

            $('.dataTables_paginate').css({
                'font-size': '14px',
                'color': '#333',
                'padding': '5px 10px'
            });

            $('#dateSearch').on('change', function() {
                var searchDate = this.value;
                table.column(5).search(searchDate).draw();
            });
        });
    </script>

</body>

</html>