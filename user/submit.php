<?php
include_once('../connection.php'); 

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosestambah') {
        
        $nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);
        $lokasi_kerja = mysqli_real_escape_string($koneksi, $_POST['lokasi_kerja']);
        $hari_lembur = mysqli_real_escape_string($koneksi, $_POST['hari_lembur']);
        $tgl_lembur = mysqli_real_escape_string($koneksi, $_POST['tgl_lembur']);
        $jam_mulai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_mulai_lembur']);
        $jam_selesai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_selesai_lembur']);
        $jam_mulai_aktual = mysqli_real_escape_string($koneksi, $_POST['jam_mulai_aktual']);
        $jam_selesai_aktual = mysqli_real_escape_string($koneksi, $_POST['jam_selesai_aktual']);
        $alasan = mysqli_real_escape_string($koneksi, $_POST['alasan']);
        
        $query = "INSERT INTO lembur (nama_pegawai, username, bagian, lokasi_kerja, hari_lembur, tgl_lembur, jam_mulai_lembur, jam_selesai_lembur, jam_mulai_aktual, jam_selesai_aktual, alasan) 
                  VALUES ('$nama_pegawai', '$username', '$bagian', '$lokasi_kerja', '$hari_lembur', '$tgl_lembur', '$jam_mulai_lembur', '$jam_selesai_lembur', '$jam_mulai_aktual', '$jam_selesai_aktual', '$alasan')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: riwayat.php");
        } 
    } 
}
?>
