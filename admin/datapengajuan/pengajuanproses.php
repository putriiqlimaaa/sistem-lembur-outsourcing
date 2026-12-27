<?php
include_once('../../connection.php');

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosesubah' && isset($_GET['no_lembur'])) {
        $no_lembur = mysqli_real_escape_string($koneksi, $_GET['no_lembur']);
        $nama_pegawai = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
        $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);
        $lokasi_kerja = mysqli_real_escape_string($koneksi, $_POST['lokasi_kerja']);
        $hari_lembur = mysqli_real_escape_string($koneksi, $_POST['hari_lembur']);
        $tgl_lembur = mysqli_real_escape_string($koneksi, $_POST['tgl_lembur']);
        $jam_mulai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_mulai_lembur']);
        $jam_selesai_lembur = mysqli_real_escape_string($koneksi, $_POST['jam_selesai_lembur']);
        $jam_mulai_aktual = mysqli_real_escape_string($koneksi, $_POST['jam_mulai_aktual']);
        $jam_selesai_aktual = mysqli_real_escape_string($koneksi, $_POST['jam_selesai_aktual']);
        $alasan = mysqli_real_escape_string($koneksi, $_POST['alasan']);
        $flag = mysqli_real_escape_string($koneksi, $_POST['flag']);

        $query = "UPDATE lembur 
                  SET nama_pegawai = '$nama_pegawai', lokasi_kerja = '$lokasi_kerja', 
                  hari_lembur = '$hari_lembur', tgl_lembur = '$tgl_lembur',
                  jam_mulai_lembur = '$jam_mulai_lembur', jam_selesai_lembur = '$jam_selesai_lembur', 
                  jam_mulai_aktual = '$jam_mulai_aktual', jam_selesai_aktual = '$jam_selesai_aktual', 
                  alasan = '$alasan', flag = '$flag'
                  WHERE no_lembur = '$no_lembur'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datapengajuan.php");
        }
    } elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['no_lembur'])) {
        $no_lembur = mysqli_real_escape_string($koneksi, $_GET['no_lembur']);

        $query = "DELETE FROM lembur WHERE no_lembur = '$no_lembur'";

        if (mysqli_query($koneksi, $query)) {
            header("Location: datapengajuan.php");
        }
    }
}
