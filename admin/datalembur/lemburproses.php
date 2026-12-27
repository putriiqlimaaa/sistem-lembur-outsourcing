<?php
include_once('../../connection.php');

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosesubah' && isset($_GET['no_lembur'])) {
        $no_lembur = mysqli_real_escape_string($koneksi, $_GET['no_lembur']);
        $nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);
        $upah_perbulan = mysqli_real_escape_string($koneksi, $_POST['upah_perbulan']);
        $tarif_lembur = mysqli_real_escape_string($koneksi, $_POST['tarif_lembur']);
        $hari_lembur = mysqli_real_escape_string($koneksi, $_POST['hari_lembur']);
        $tgl_lembur = mysqli_real_escape_string($koneksi, $_POST['tgl_lembur']);
        $jam_mulai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_mulai_lembur']);
        $jam_selesai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_selesai_lembur']);
        $durasi_lembur = mysqli_real_escape_string($koneksi, $_POST['durasi_lembur']);
        $jam_real = mysqli_real_escape_string($koneksi, $_POST['jam_real']);
        $jam_ke1 = mysqli_real_escape_string($koneksi, $_POST['jam_ke1']);
        $jam_ke2_3 = mysqli_real_escape_string($koneksi, $_POST['jam_ke2_3']);
        $jam_ke1_8 = mysqli_real_escape_string($koneksi, $_POST['jam_ke1_8']);
        $total_jam_lembur = mysqli_real_escape_string($koneksi, $_POST['total_jam_lembur']);
        $upah_lembur = mysqli_real_escape_string($koneksi, $_POST['upah_lembur']);

        $query_kali = "SELECT * FROM perhitungan";
        $result_kali = mysqli_query($koneksi, $query_kali);
        $row_kali = mysqli_fetch_assoc($result_kali);
        $bagi_upah = isset($row_kali['bagi_upah']) ? $row_kali['bagi_upah'] : 1;
        $kali_jam1 = isset($row_kali['kali_jam1']) ? $row_kali['kali_jam1'] : 1;
        $kali_jam2_3 = isset($row_kali['kali_jam2_3']) ? $row_kali['kali_jam2_3'] : 1;
        $kali_jam1_8 = isset($row_kali['kali_jam1_8']) ? $row_kali['kali_jam1_8'] : 1;

        $tarif_lembur_baru = (float)$upah_perbulan / (float)$bagi_upah;
        $jam_ke1_kali = $jam_ke1 * $kali_jam1;
        $jam_ke2_3_kali = $jam_ke2_3 * $kali_jam2_3;
        $jam_ke1_8_kali = $jam_ke1_8 * $kali_jam1_8;


        $query = "UPDATE lembur 
                  SET nama_pegawai = '$nama_pegawai', username = '$username', bagian = '$bagian', upah_perbulan = '$upah_perbulan', 
                  tarif_lembur = '$tarif_lembur_baru', hari_lembur = '$hari_lembur', tgl_lembur = '$tgl_lembur',
                  jam_mulai_lembur = '$jam_mulai_lembur', jam_selesai_lembur = '$jam_selesai_lembur', durasi_lembur = '$durasi_lembur', 
                  jam_real = '$jam_real', jam_ke1 = '$jam_ke1_kali', jam_ke2_3 = '$jam_ke2_3_kali', jam_ke1_8 = '$jam_ke1_8_kali', 
                  total_jam_lembur = '$total_jam_lembur', upah_lembur = '$upah_lembur'
                  WHERE no_lembur = '$no_lembur'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datalembur.php");
        }
    } elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['no_lembur'])) {
        $no_lembur = mysqli_real_escape_string($koneksi, $_GET['no_lembur']);

        $query = "DELETE FROM lembur WHERE no_lembur = '$no_lembur'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datalembur.php");
        }
    }
}
