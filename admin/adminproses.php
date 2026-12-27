<?php
include_once('../connection.php');

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosesubah' && isset($_GET['id_admin'])) {
        $id_admin = mysqli_real_escape_string($koneksi, $_GET['id_admin']);
        $name = mysqli_real_escape_string($koneksi, $_POST['name']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);

        $query = "UPDATE admin 
                  SET name = '$name', email = '$email', password = '$password' WHERE id_admin = '$id_admin'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: index.php");
        }
    } elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['id_admin'])) {
        $id_admin = mysqli_real_escape_string($koneksi, $_GET['id_admin']);

        $check_query = "SELECT flag FROM admin WHERE id_admin = '$id_admin'";
        $result = mysqli_query($koneksi, $check_query);
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            if ($row['flag'] == 1) {
                echo "<script>
                        alert('Data ini tidak bisa dihapus.');
                        window.location.href = 'index.php';
                      </script>";
                exit;
            } else {
                $query = "DELETE FROM admin WHERE id_admin = '$id_admin'";

                if (mysqli_query($koneksi, $query)) {
                    header("Location: index.php");
                }
            }
        } else {
            echo "<script>
                    alert('Data tidak ditemukan.');
                    window.location.href = 'index.php';
                  </script>";
        }
    
    } 
}
