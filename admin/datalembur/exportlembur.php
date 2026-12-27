<?php
include_once('../../connection.php');
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_POST['export'])) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'PEKERJAAN : LEMBUR LAYANAN PENUNJANG RUMAH SAKIT PERTAMINA PANGKALAN BRANDAN');
    $sheet->mergeCells('A1:R1'); 
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14); 

    $sheet->setCellValue('A2', ''); 
    $sheet->mergeCells('A2:R2'); 

    $headerRow1 = array(
        'NO',
        'NAMA',
        'USERNAME',
        'BAGIAN',
        'UPAH / BULAN',
        'TARIF LEMBUR / JAM (HARI KERJA)',
        'HARI',
        'TANGGAL',
        'JAM LEMBUR',
        '',
        '',
        'JAM LEMBUR',
        'LEMBUR HARI KERJA',
        '',
        'HARI LIBUR',
        'TOTAL JAM LEMBUR',
        'UPAH LEMBUR',
        'UPAH LEMBUR PER ORANG'
    );
    $sheet->fromArray($headerRow1, NULL, 'A3');

    $headerRow2 = array(
        '',
        '',
        '',
        '',
        '',
        '',
        '',
        '',
        'MULAI',
        'SELESAI',
        'DURASI',
        'REAL',
        'JAM KE 1',
        'JAM KE 2-3',
        'JAM KE 1-8',
        '',
        '',
        ''
    );
    $sheet->fromArray($headerRow2, NULL, 'A4');

    $sheet->mergeCells('A3:A4');  
    $sheet->mergeCells('B3:B4');  
    $sheet->mergeCells('C3:C4'); 
    $sheet->mergeCells('D3:D4'); 
    $sheet->mergeCells('E3:E4');  
    $sheet->mergeCells('F3:F4');  
    $sheet->mergeCells('G3:G4');  
    $sheet->mergeCells('H3:H4'); 
    $sheet->mergeCells('I3:K3'); 
    $sheet->setCellValue('L3', 'JAM REAL');
    $sheet->setCellValue('L4', 'REAL');
    $sheet->mergeCells('M3:N3'); 
    $sheet->setCellValue('O3', 'HARI LIBUR');
    $sheet->setCellValue('O4', 'JAM KE 1-8');
    $sheet->mergeCells('P3:P4'); 
    $sheet->mergeCells('Q3:Q4'); 
    $sheet->mergeCells('R3:R4');  

    $sheet->getStyle('A3:R4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A3:R4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

    $sheet->getStyle('A3:R4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $sheet->getStyle('A3:R4')->getFont()->setBold(true);

    $query = "SELECT nama_pegawai, username, bagian, upah_perbulan, tarif_lembur, hari_lembur, tgl_lembur, jam_mulai_lembur, jam_selesai_lembur, durasi_lembur, jam_real,
     jam_ke1, jam_ke2_3, jam_ke1_8, total_jam_lembur, upah_lembur FROM lembur WHERE flag = 'setuju'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $rowNumber = 5;
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $row['upah_lembur_per_orang'] = $row['upah_lembur'];
            $row['no_lembur'] = $no;

            $sheet->setCellValue('A' . $rowNumber, $row['no_lembur']);
            unset($row['no_lembur']); 
            $sheet->fromArray(array_values($row), NULL, 'B' . $rowNumber);
            $rowNumber++;
            $no++;
        }

        $lastRow = $rowNumber - 1;
        $sheet->getStyle('A5:R' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A5:R' . $lastRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A5:R' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    } else {
        echo "Error: " . mysqli_error($koneksi);
        exit;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="data_lembur.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);

    ob_end_clean();
    $writer->save('php://output');
    exit();
}
