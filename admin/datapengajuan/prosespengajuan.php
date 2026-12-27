<?php
include_once('../../connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['status'])) {
        $status = $_POST['status'];

        // Cek apakah status diatur
        if (!empty($status)) {
            // Menyimpan status ke dalam tabel lembur
            $query = "INSERT INTO lembur (flag) VALUES ('$status')";
            
            if (mysqli_query($conn, $query)) {
                echo "Status berhasil disimpan!";
            } else {
                echo "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>
