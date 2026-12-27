<?php
include_once('../../connection.php');

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosestambah') {
        $no_pegawai_lama = mysqli_real_escape_string($koneksi, $_GET['no_pegawai']);
        $no_pegawai_baru = mysqli_real_escape_string($koneksi, $_POST['no_pegawai']);
        $nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);
        $no_pegawai = mysqli_real_escape_string($koneksi, $_POST['no_pegawai']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);
        $lokasi_kerja = mysqli_real_escape_string($koneksi, $_POST['lokasi_kerja']);
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);
        $jumlah_anak = mysqli_real_escape_string($koneksi, $_POST['jumlah_anak']);
        $gol_darah = mysqli_real_escape_string($koneksi, $_POST['gol_darah']);
        $nama_ibu_kandung = mysqli_real_escape_string($koneksi, $_POST['nama_ibu_kandung']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
        $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
        $alamat_sekarang = mysqli_real_escape_string($koneksi, $_POST['alamat_sekarang']);
        $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
        $no_ktp = mysqli_real_escape_string($koneksi, $_POST['no_ktp']);
        $no_npwp = mysqli_real_escape_string($koneksi, $_POST['no_npwp']);
        $no_bpjs_kesehatan = mysqli_real_escape_string($koneksi, $_POST['no_bpjs_kesehatan']);
        $no_bpjs_ketenagakerjaan = mysqli_real_escape_string($koneksi, $_POST['no_bpjs_ketenagakerjaan']);
        $flag_blokir = mysqli_real_escape_string($koneksi, $_POST['flag_blokir']);

        $cek_query = "SELECT COUNT(*) AS jumlah FROM pegawai WHERE no_pegawai = ? OR nama_pegawai = ?";
        $stmt_cek = $koneksi->prepare($cek_query);
        $stmt_cek->bind_param("ss", $no_pegawai, $no_pegawai_lama);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();
        $data_cek = $result_cek->fetch_assoc();

        if ($data_cek['jumlah'] > 0) {
            echo "<script>
                alert('No Pegawai yang dimasukkan sudah digunakan oleh pegawai lain. Silakan gunakan No Pegawai yang berbeda.');
                window.location.href = 'datapegawai.php';
              </script>";
            exit();
        }

        $query = "INSERT INTO pegawai (nama_pegawai, username, password, no_pegawai, jenis_kelamin, bagian, 
                    lokasi_kerja, status, jumlah_anak, gol_darah, nama_ibu_kandung, 
                    email, tempat_lahir, tgl_lahir, umur, alamat_sekarang, no_telp, no_ktp, no_npwp,
                    no_bpjs_kesehatan, no_bpjs_ketenagakerjaan, flag_blokir) 
                  VALUES ('$nama_pegawai', '$username', '$password', '$no_pegawai', '$jenis_kelamin', '$bagian', 
                  '$lokasi_kerja', '$status', '$jumlah_anak', '$gol_darah', '$nama_ibu_kandung', 
                  '$email', '$tempat_lahir', '$tgl_lahir', '$umur', '$alamat_sekarang',
                  '$no_telp', '$no_ktp', '$no_npwp', '$no_bpjs_kesehatan', '$no_bpjs_ketenagakerjaan', '$flag_blokir')";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datapegawai.php");
        }
    } elseif ($_GET['proses'] == 'prosesubah' && isset($_GET['no_pegawai'])) {
        $no_pegawai_lama = mysqli_real_escape_string($koneksi, $_GET['no_pegawai']);
        $no_pegawai_baru = mysqli_real_escape_string($koneksi, $_POST['no_pegawai']);
        $nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);
        $lokasi_kerja = mysqli_real_escape_string($koneksi, $_POST['lokasi_kerja']);
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);
        $jumlah_anak = mysqli_real_escape_string($koneksi, $_POST['jumlah_anak']);
        $gol_darah = mysqli_real_escape_string($koneksi, $_POST['gol_darah']);
        $nama_ibu_kandung = mysqli_real_escape_string($koneksi, $_POST['nama_ibu_kandung']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
        $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
        $alamat_sekarang = mysqli_real_escape_string($koneksi, $_POST['alamat_sekarang']);
        $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
        $no_ktp = mysqli_real_escape_string($koneksi, $_POST['no_ktp']);
        $no_npwp = mysqli_real_escape_string($koneksi, $_POST['no_npwp']);
        $no_bpjs_kesehatan = mysqli_real_escape_string($koneksi, $_POST['no_bpjs_kesehatan']);
        $no_bpjs_ketenagakerjaan = mysqli_real_escape_string($koneksi, $_POST['no_bpjs_ketenagakerjaan']);
        $flag_blokir = mysqli_real_escape_string($koneksi, $_POST['flag_blokir']);

        $cek_query = "SELECT COUNT(*) AS jumlah FROM pegawai WHERE no_pegawai = ? AND no_pegawai != ?";
        $stmt_cek = $koneksi->prepare($cek_query);
        $stmt_cek->bind_param("ss", $no_pegawai_baru, $no_pegawai_lama);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();
        $data_cek = $result_cek->fetch_assoc();

        if ($data_cek['jumlah'] > 0) {
            echo "<script>
                      alert('No Pegawai yang dimasukkan sudah digunakan oleh pegawai lain.');
                      window.location.href = 'datapegawai.php';
                  </script>";
        } else {
            $update_query = "UPDATE pegawai 
                        SET no_pegawai = ?, nama_pegawai = ?, username = ?, password = ?, 
                            jenis_kelamin = ?, bagian = ?, lokasi_kerja = ?, status = ?, 
                            jumlah_anak = ?, gol_darah = ?, nama_ibu_kandung = ?, email = ?, 
                            tempat_lahir = ?, tgl_lahir = ?, umur = ?, alamat_sekarang = ?, 
                            no_telp = ?, no_ktp = ?, no_npwp = ?, no_bpjs_kesehatan = ?, no_bpjs_ketenagakerjaan = ?, 
                            flag_blokir = ? 
                        WHERE no_pegawai = ?";

            $stmt_update = $koneksi->prepare($update_query);
            $stmt_update->bind_param(
                "sssssssssssssssssssssss",  
                $no_pegawai_baru,
                $nama_pegawai,
                $username,
                $password,
                $jenis_kelamin,
                $bagian,
                $lokasi_kerja,
                $status,
                $jumlah_anak,
                $gol_darah,
                $nama_ibu_kandung,
                $email,
                $tempat_lahir,
                $tgl_lahir,
                $umur,
                $alamat_sekarang,
                $no_telp,
                $no_ktp,
                $no_npwp,
                $no_bpjs_kesehatan,
                $no_bpjs_ketenagakerjaan,
                $flag_blokir,
                $no_pegawai_lama
            );

            if ($stmt_update->execute()) {
                header("Location: datapegawai.php");
                exit();
            } else {
                echo "Gagal memperbarui data: " . $stmt_update->error;
            }
        }

        $stmt_cek->close();
    } elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['no_pegawai'])) {
        $no_pegawai = mysqli_real_escape_string($koneksi, $_GET['no_pegawai']);

        $query = "DELETE FROM pegawai WHERE no_pegawai = '$no_pegawai'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datapegawai.php");
        }
    }
}
?>
