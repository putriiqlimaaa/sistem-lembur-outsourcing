<?php
include_once('../connection.php');

$no_lembur = isset($_GET['no_lembur']) ? intval($_GET['no_lembur']) : 0;

$data = mysqli_query($koneksi, "SELECT * FROM lembur WHERE no_lembur = $no_lembur LIMIT 1");

if ($data) {
    $row = mysqli_fetch_assoc($data);
    $nama_pegawai = $row['nama_pegawai'];
    $lokasi_kerja = $row['lokasi_kerja'];
    $hari_lembur = $row['hari_lembur'];
    $tgl_lembur = $row['tgl_lembur'];
    $jam_mulai_lembur = $row['jam_mulai_lembur'];
    $jam_selesai_lembur = $row['jam_selesai_lembur'];
    $jam_mulai_aktual = $row['jam_mulai_aktual'];
    $jam_selesai_aktual = $row['jam_selesai_aktual'];
    $alasan = $row['alasan'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Perta Mandiri Sejahtera</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/cetak.css" rel="stylesheet">
    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/checkout/">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>

<body>
    <div class="container">
        <main>
            <div style="display: flex; align-items: center; justify-content: center;" class="judul">
                <img src="../images/logo.png" alt="Company Logo" class="company-logo" style="margin-right: 50px;">
                <div class="py-5 text-center">
                    <h2 class="heading">PT. PERTA MANDIRI SEJAHTERA</h2>
                    <p style="font-weight: bold;" class="kata">SURAT PERINTAH KERJA LEMBUR</p>
                </div>
            </div>


            <div class="col-md-8 col-lg-8 mx-auto">
                <form class="needs-validation" novalidate>
                    <div class="form-group">
                        <label for="nama_pegawai" class="form-label">NAMA PEKERJA</label>
                        <span style="margin-right: 10px;">:</span><span class="form-value"><?php echo htmlspecialchars($nama_pegawai); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="lokasi_kerja" class="form-label">LOKASI KERJA </label>
                        <span style="margin-right: 10px;">:</span><span class="form-value"><?php echo htmlspecialchars($lokasi_kerja); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="hari_lembur" class="form-label">HARI LEMBUR</label>
                        <span style="margin-right: 10px;">:</span><span class="form-value"><?php echo htmlspecialchars($hari_lembur); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="tgl_lembur" class="form-label">TANGGAL LEMBUR</label>
                        <span style="margin-right: 10px;">:</span><span class="form-value"><?php echo htmlspecialchars($tgl_lembur); ?></span>
                    </div>

                    <div class="form-group">
                        <label for="jam_rencana_libur" class="form-label">JAM RENCANA LEMBUR</label>
                        <span style="margin-right: 10px;">:</span>
                        <span style="border-bottom: 1px solid #000; width: 45%; padding: 5px 0; font-size: 12px; text-align: center;"><?php echo htmlspecialchars($jam_mulai_lembur); ?></span>
                        <span style="font-size: 12px; font-weight: bold;">S/D</span>
                        <span style="border-bottom: 1px solid #000; width: 45%; padding: 5px 0; font-size: 12px; text-align: center;"><?php echo htmlspecialchars($jam_selesai_lembur); ?></span>
                        <span style="font-size: 12px; font-weight: bold;">WIB</span>
                    </div>

                    <div class="form-group">
                        <label for="jam_aktual" class="form-label">JAM AKTUAL </label>
                        <span style="margin-right: 10px;">:</span>
                        <span style="border-bottom: 1px solid #000; width: 45%; padding: 5px 0; font-size: 12px; text-align: center;"><?php echo htmlspecialchars($jam_mulai_aktual); ?></span>
                        <span style="font-size: 12px; font-weight: bold;">S/D</span>
                        <span style="border-bottom: 1px solid #000; width: 45%; padding: 5px 0; font-size: 12px; text-align: center;"><?php echo htmlspecialchars($jam_selesai_aktual); ?></span>
                        <span style="font-size: 12px; font-weight: bold;">WIB</span>
                    </div>

                    <div class="form-group">
                        <label for="alasan" class="form-label">PEKERJAAN YANG DILEMBURKAN</label>
                        <span style="margin-right: 10px;">:</span><span class="form-value"><?php echo htmlspecialchars($alasan); ?></span>
                    </div>

                    <div class="signature-container">
                        <div class="signature-box">
                            <p class="ttd">YANG MEMERINTAHKAN USER (ATASAN)</p>
                            <div class="signature-line"></div>
                        </div>
                        <div class="signature-box">
                            <p class="name">FASUM</p>
                            <div class="signature-line"></div>
                        </div>
                        <div class="signature-box">
                            <p class="name">MENGETAHUI SDM</p>
                            <div class="signature-line"></div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <button type="button" class="w-100 btn btn-primary btn-lg mt-3 print-btn" onclick="window.print()">Print Form</button>
                    <button type="button" class="w-100 btn btn-primary btn-lg mt-3 print-btn" onclick="window.location.href='riwayat.php'">Kembali</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        function generatePDF() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            
            doc.setFontSize(16);
            doc.text("Pertamedika - Surat Perintah Kerja Lembur", 10, 10);

            
            doc.setFontSize(12);
            doc.text("Nama Pekerja: " + document.getElementById('nama_pegawai').value, 10, 20);
            doc.text("Lokasi Kerja: " + document.getElementById('lokasi_kerja').value, 10, 30);
            doc.text("Hari Lembur: " + document.getElementById('hari_lembur').value, 10, 40);
            doc.text("Tanggal Lembur: " + document.getElementById('date').value, 10, 50);
            doc.text("Jam Mulai Rencana: " + document.getElementById('jam_mulai').value, 10, 60);
            doc.text("Jam Selesai Rencana: " + document.getElementById('jam_selesai').value, 10, 70);
            doc.text("Jam Mulai Aktual: " + document.getElementById('jam_mulai_aktual').value, 10, 80);
            doc.text("Jam Selesai Aktual: " + document.getElementById('jam_selesai_aktual').value, 10, 90);
            doc.text("Pekerjaan yang Dilemburkan: " + document.getElementById('pekerjaan').value, 10, 100);

            doc.save("Surat_Perintah_Kerja_Lembur.pdf");
        }
    </script>

</body>

</html>