<?php
include_once('../../connection.php'); 
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_POST['export'])) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headerRow = [
        'NO',
        'NAMA',
        'NO PEGAWAI/NO KONTRAK',
        'JENIS KELAMIN',
        'BAGIAN',
        'LOKASI KERJA',
        'STATUS',
        'JUMLAH ANAK',
        'GOLONGAN DARAH',
        'NAMA IBU KANDUNG',
        'EMAIL',
        'TEMPAT LAHIR',
        'TANGGAL LAHIR',
        'UMUR',
        'ALAMAT SEKARANG',
        'NO TELPON',
        'NOMOR KTP',
        'NOMOR NPWP',
        'NOMOR BPJS KESEHATAN',
        'NOMOR BPJS KETENAGAKERJAAN'
    ];

    $sheet->fromArray($headerRow, NULL, 'A1');
    $sheet->getStyle('A1:T1')->getFont()->setBold(true); 
    $sheet->getStyle('A1:T1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A1:T1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    $sheet->getStyle('A1:T1')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $sheet->getStyle('A1:T1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    $sheet->getStyle('A1:T1')->getFill()->getStartColor()->setRGB('FFFF00'); 
    
    $query = "SELECT * FROM pegawai";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $rowNumber = 2; 
        while ($row = mysqli_fetch_assoc($result)) {
            $sheet->setCellValue('A' . $rowNumber, $rowNumber - 1); 
            $sheet->setCellValue('B' . $rowNumber, $row['nama_pegawai']);
            $sheet->setCellValue('C' . $rowNumber, $row['no_pegawai']); 
            $sheet->setCellValue('D' . $rowNumber, $row['jenis_kelamin']);
            $sheet->setCellValue('E' . $rowNumber, $row['bagian']);
            $sheet->setCellValue('F' . $rowNumber, $row['lokasi_kerja']);
            $sheet->setCellValue('G' . $rowNumber, $row['status']);
            $sheet->setCellValue('H' . $rowNumber, $row['jumlah_anak']);
            $sheet->setCellValue('I' . $rowNumber, $row['gol_darah']);
            $sheet->setCellValue('J' . $rowNumber, $row['nama_ibu_kandung']);
            $sheet->setCellValue('K' . $rowNumber, $row['email']);
            $sheet->setCellValue('L' . $rowNumber, $row['tempat_lahir']);
            $sheet->setCellValue('M' . $rowNumber, $row['tgl_lahir']);
            $sheet->setCellValue('N' . $rowNumber, $row['umur']);
            $sheet->setCellValue('O' . $rowNumber, $row['alamat_sekarang']);
            $sheet->setCellValue('P' . $rowNumber, $row['no_telp']);
            $sheet->setCellValue('Q' . $rowNumber, $row['no_ktp']);
            $sheet->setCellValue('R' . $rowNumber, $row['no_npwp']);
            $sheet->setCellValue('S' . $rowNumber, $row['no_bpjs_kesehatan']);
            $sheet->setCellValue('T' . $rowNumber, $row['no_bpjs_ketenagakerjaan']);
            $rowNumber++;
        }

        $lastRow = $rowNumber - 1;
        $sheet->getStyle('A2:T' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A2:T' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:T' . $lastRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    } else {
        echo "Error: " . mysqli_error($koneksi);
        exit;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="data_pegawai.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    ob_end_clean();  
    $writer->save('php://output');
    exit();
}
?>
