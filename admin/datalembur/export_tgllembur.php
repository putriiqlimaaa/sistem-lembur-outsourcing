<?php
include_once('../../connection.php');
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_POST['search']) || isset($_POST['export'])) {
    $tgl_lembur = $_POST['tgl_lembur']; 
    $monthYear = date('F Y', strtotime($tgl_lembur)); 

    $query = "SELECT no_lembur, nama_pegawai, username, bagian, upah_perbulan, tarif_lembur, hari_lembur, tgl_lembur, 
                jam_mulai_lembur, jam_selesai_lembur, durasi_lembur, jam_real, jam_ke1, jam_ke2_3, jam_ke1_8, 
                total_jam_lembur, upah_lembur 
              FROM lembur 
              WHERE DATE_FORMAT(tgl_lembur, '%Y-%m') = '" . date('Y-m', strtotime($tgl_lembur)) . "'  
              AND flag = 'setuju' 
              ORDER BY nama_pegawai, username, STR_TO_DATE(tgl_lembur, '%Y-%m-%d')";
    $result = mysqli_query($koneksi, $query);

    if (isset($_POST['export'])) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'PEKERJAAN');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('C1', ':       LEMBUR LAYANAN PENUNJANG RUMAH SAKIT PERTAMINA PANGKALAN BRANDAN');
        $sheet->mergeCells('C1:R1');
        $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A2', 'PERIODE');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('C2', ':       ' . $monthYear);
        $sheet->mergeCells('C2:R2');
        $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(14);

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
        $sheet->fromArray($headerRow1, NULL, 'A4');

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
        $sheet->fromArray($headerRow2, NULL, 'A5');

        $sheet->mergeCells('A4:A5'); 
        $sheet->mergeCells('B4:B5');  
        $sheet->mergeCells('C4:C5'); 
        $sheet->mergeCells('D4:D5'); 
        $sheet->mergeCells('E4:E5'); 
        $sheet->mergeCells('F4:F5'); 
        $sheet->mergeCells('G4:G5'); 
        $sheet->mergeCells('H4:H5');  
        $sheet->mergeCells('I4:K4'); 
        $sheet->setCellValue('L4', 'JAM REAL');
        $sheet->setCellValue('L5', 'REAL');
        $sheet->mergeCells('M4:N4'); 
        $sheet->setCellValue('O4', 'HARI LIBUR');
        $sheet->setCellValue('O5', 'JAM KE 1-8');
        $sheet->mergeCells('P4:P5'); 
        $sheet->mergeCells('Q4:Q5');
        $sheet->mergeCells('R4:R5'); 

        $sheet->getStyle('A4:R5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:R5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A4:R5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A4:R5')->getFont()->setBold(true);


        $rowNumber = 6; 
        $currentName = ""; 
        $currentUsername = "";
        $prevName = "";  
        $prevUsername = "";
        $totalJamReal = 0;
        $totalJam1 = 0;
        $totalJam2_3 = 0;
        $totalJam1_8 = 0;
        $totalJamLembur = 0;
        $totalUpahLembur = 0;
        $totalJamLembur = 0;
        $no = 1;

        while ($row = mysqli_fetch_assoc($result)) {
            $currentName = $row['nama_pegawai'];
            $currentUsername = $row['username'];

            if (($prevName !== "" && strtolower($prevName) !== strtolower($currentName)) ||
                ($prevUsername !== "" && strtolower($prevUsername) !== strtolower($currentUsername))
            ) {

                $sheet->setCellValue('G' . $rowNumber, "TOTAL");
                $sheet->setCellValue('L' . $rowNumber, $totalJamReal);
                $sheet->setCellValue('M' . $rowNumber, $totalJam1);
                $sheet->setCellValue('N' . $rowNumber, $totalJam2_3);
                $sheet->setCellValue('O' . $rowNumber, $totalJam1_8);
                $sheet->setCellValue('P' . $rowNumber, $totalJamLembur); 
                $sheet->setCellValue('Q' . $rowNumber, $totalUpahLembur);
                $sheet->setCellValue('R' . $rowNumber, $totalUpahLembur);

                $sheet->getStyle('G' . $rowNumber . ':R' . $rowNumber)
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('ADD8E6');

                $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('F' . $rowNumber . ':R' . $rowNumber)->getFont()->setBold(true);

                $rowNumber++;
                $totalJamReal = 0;
                $totalJam1 = 0;
                $totalJam2_3 = 0;
                $totalJam1_8 = 0;
                $totalJamLembur = 0;
                $totalUpahLembur = 0; 
            }

            $sheet->setCellValue('A' . $rowNumber, $no);
            $sheet->setCellValue('B' . $rowNumber, $currentName);
            $sheet->setCellValue('C' . $rowNumber, $currentUsername);
            $sheet->setCellValue('D' . $rowNumber, $row['bagian']);
            $sheet->setCellValue('E' . $rowNumber, $row['upah_perbulan']);
            $sheet->setCellValue('F' . $rowNumber, $row['tarif_lembur']);
            $sheet->setCellValue('G' . $rowNumber, $row['hari_lembur']);
            $sheet->setCellValue('H' . $rowNumber, $row['tgl_lembur']);
            $sheet->setCellValue('I' . $rowNumber, $row['jam_mulai_lembur']);
            $sheet->setCellValue('J' . $rowNumber, $row['jam_selesai_lembur']);
            $sheet->setCellValue('K' . $rowNumber, $row['durasi_lembur']);
            $sheet->setCellValue('L' . $rowNumber, $row['jam_real']);
            $sheet->setCellValue('M' . $rowNumber, $row['jam_ke1']);
            $sheet->setCellValue('N' . $rowNumber, $row['jam_ke2_3']);
            $sheet->setCellValue('O' . $rowNumber, $row['jam_ke1_8']);
            $sheet->setCellValue('P' . $rowNumber, $row['total_jam_lembur']);
            $sheet->setCellValue('Q' . $rowNumber, $row['upah_lembur']);

            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB('FFFF00'); 

            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $totalJamReal += $row['jam_real'];
            $totalJam1 += $row['jam_ke1'];
            $totalJam2_3 += $row['jam_ke2_3'];
            $totalJam1_8 += $row['jam_ke1_8'];
            $totalJamLembur += $row['total_jam_lembur'];
            $totalUpahLembur += $row['upah_lembur'];
            $prevName = $currentName; 
            $prevUsername = $currentUsername; 
            $rowNumber++;
            $no++;
        }

        if ($prevName !== "") {
            $sheet->setCellValue('G' . $rowNumber, "TOTAL");
            $sheet->setCellValue('L' . $rowNumber, $totalJamReal);
            $sheet->setCellValue('M' . $rowNumber, $totalJam1);
            $sheet->setCellValue('N' . $rowNumber, $totalJam2_3);
            $sheet->setCellValue('O' . $rowNumber, $totalJam1_8);
            $sheet->setCellValue('P' . $rowNumber, $totalJamLembur);
            $sheet->setCellValue('Q' . $rowNumber, $totalUpahLembur);
            $sheet->setCellValue('R' . $rowNumber, $totalUpahLembur);

            $sheet->getStyle('G' . $rowNumber . ':R' . $rowNumber)
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB('ADD8E6'); 

            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $rowNumber . ':R' . $rowNumber)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('F' . $rowNumber . ':R' . $rowNumber)->getFont()->setBold(true);
        }


        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Lembur ' . $monthYear . ' P.Brandan.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_end_clean();
        $writer->save('php://output');
        exit();
    }
}
