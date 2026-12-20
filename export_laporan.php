<?php
include('koneksi.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Laporan Buku Tamu');
$sheet->mergeCells('A1:G1');
$sheet->setCellValue('A1', 'LAPORAN BUKU TAMU');
$sheet->getStyle('A1')->getFont()->setBold(true);
$sheet->getStyle('A1')->getFont()->setSize(16);

$sheet->getStyle('A1')->getAlignment()->setHorizontal(
    Alignment::HORIZONTAL_CENTER
);

$sheet->getStyle('A1')->getAlignment()->setVertical(
    Alignment::VERTICAL_CENTER
);

$sheet->getRowDimension(1)->setRowHeight(30);
$sheet->setCellValue('A3', 'No');
$sheet->setCellValue('B3', 'TANGGAL');
$sheet->setCellValue('C3', 'NAMA TAMU');
$sheet->setCellValue('D3', 'ALAMAT');
$sheet->setCellValue('E3', 'NO TELEPON/HP');
$sheet->setCellValue('F3', 'BERTEMU DENGAN');
$sheet->setCellValue('G3', 'KEPENTINGAN');
$sheet->getStyle('A3:G3')->getFont()->setBold(true);

$sheet->getStyle('A3:G3')->getAlignment()->setHorizontal(
    Alignment::HORIZONTAL_CENTER
);

$sheet->getStyle('A3:G3')->getAlignment()->setVertical(
    Alignment::VERTICAL_CENTER
);

$sheet->getRowDimension(3)->setRowHeight(25);

if (isset($_GET['cari'])) {

    $p_awal = $_GET['p_awal'];
    $p_akhir = $_GET['p_akhir'];

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku_tamu
         WHERE tanggal BETWEEN '$p_awal' AND '$p_akhir'"
    );
} else {

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM buku_tamu"
    );
}

$i = 4;
$no = 1;

while ($d = mysqli_fetch_array($data)) {

    $sheet->setCellValue('A' . $i, $no++);
    $sheet->setCellValue('B' . $i, $d['tanggal']);
    $sheet->setCellValue('C' . $i, $d['nama_tamu']);
    $sheet->setCellValue('D' . $i, $d['alamat']);
    $sheet->setCellValue('E' . $i, $d['no_hp']);
    $sheet->setCellValue('F' . $i, $d['bertemu']);
    $sheet->setCellValue('G' . $i, $d['kepentingan']);

    $i++;
}

$sheet->getStyle('A3:G' . ($i - 1))
    ->getBorders()
    ->getAllBorders()
    ->setBorderStyle(Border::BORDER_THIN);

$sheet->getStyle('A4:A' . ($i - 1))
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('B4:B' . ($i - 1))
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('E4:E' . ($i - 1))
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('F4:F' . ($i - 1))
    ->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

foreach (range('A', 'G') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$writer->save('Laporan Buku Tamu.xlsx');

echo "<script>
        window.location = 'Laporan Buku Tamu.xlsx';
      </script>";
