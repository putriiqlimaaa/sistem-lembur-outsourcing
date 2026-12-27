<?php
include('connection.php');

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "<script>
                window.onload = function() {
                    document.getElementById('errorModal').style.display = 'block';
                };
              </script>";
    } else {
        $username = mysqli_real_escape_string($koneksi, $username);
        $password = mysqli_real_escape_string($koneksi, $password);

        $sql = "SELECT * FROM pegawai WHERE username='$username' AND password='$password' AND flag_blokir = 'Aktif'";
        $result = $koneksi->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            session_start();
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_pegawai'] = $row['nama_pegawai'];
            $_SESSION['bagian'] = $row['bagian'];
            $_SESSION['lokasi_kerja'] = $row['lokasi_kerja'];

            header("Location: user/index.php");
            exit;
        } else {
            echo "<script>
                    window.onload = function() {
                        alert('Username atau password tidak valid.');
                        window.location.href = 'index.php';
                    };
                  </script>";
        }
    }
}
