<?php
include_once('../../connection.php');

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosestambah') {
        $bagi_upah = mysqli_real_escape_string($koneksi, $_POST['bagi_upah']);
        $kali_jam1 = mysqli_real_escape_string($koneksi, $_POST['kali_jam1']);
        $kali_jam2_3 = mysqli_real_escape_string($koneksi, $_POST['kali_jam2_3']);
        $kali_jam1_8 = mysqli_real_escape_string($koneksi, $_POST['kali_jam1_8']);

        $delete_query = "DELETE FROM perhitungan";
        mysqli_query($koneksi, $delete_query);

        $insert_query = "INSERT INTO perhitungan (bagi_upah, kali_jam1, kali_jam2_3, kali_jam1_8) 
                             VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $insert_query);
        mysqli_stmt_bind_param($stmt, "ssss", $bagi_upah, $kali_jam1, $kali_jam2_3, $kali_jam1_8);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: dataperhitungan.php?status=success");
            exit();
        } else {
            echo "Gagal menambah data: " . mysqli_error($koneksi);
        }
    } elseif ($_GET['proses'] == 'prosesubah' && isset($_GET['no_perhitungan'])) {
        $no_perhitungan = mysqli_real_escape_string($koneksi, $_GET['no_perhitungan']);
        $bagi_upah = mysqli_real_escape_string($koneksi, $_POST['bagi_upah']);
        $kali_jam1 = mysqli_real_escape_string($koneksi, $_POST['kali_jam1']);
        $kali_jam2_3 = mysqli_real_escape_string($koneksi, $_POST['kali_jam2_3']);
        $kali_jam1_8 = mysqli_real_escape_string($koneksi, $_POST['kali_jam1_8']);

        $query = "UPDATE perhitungan 
                  SET bagi_upah = '$bagi_upah', kali_jam1 = '$kali_jam1', 
                  kali_jam2_3 = '$kali_jam2_3', kali_jam1_8 = '$kali_jam1_8'
                  WHERE no_perhitungan = '$no_perhitungan'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: dataperhitungan.php");
        }
    } elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['no_perhitungan'])) {
        $no_perhitungan = mysqli_real_escape_string($koneksi, $_GET['no_perhitungan']);

        $query = "DELETE FROM perhitungan WHERE no_perhitungan = '$no_perhitungan'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: dataperhitungan.php");
        }
    }
}
