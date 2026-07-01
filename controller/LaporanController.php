<?php
require_once __DIR__ . '/cek_session.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Peserta.php';

$database = new Database();
$db = $database->connect();
$peserta = new Peserta($db);

$tipe = $_GET['tipe'] ?? '';
$data = $peserta->getAll()->fetchAll(PDO::FETCH_ASSOC);

if ($tipe == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_pendaftaran_event.xls");

    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th><th>Nama Peserta</th><th>Email</th><th>No Telepon</th>
            <th>Nama Event</th><th>Tanggal Event</th><th>Status</th>
          </tr>";

    foreach ($data as $row) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama_peserta']}</td>
                <td>{$row['email']}</td>
                <td>{$row['no_telepon']}</td>
                <td>{$row['nama_event']}</td>
                <td>{$row['tanggal_event']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
    echo "</table>";
    exit;
}

if ($tipe == 'pdf') {
    require_once __DIR__ . '/../fpdf/fpdf.php';

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Laporan Data Pendaftaran Event', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 8, 'Tanggal Cetak: ' . date('d-m-Y'), 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(25, 8, 'ID', 1);
    $pdf->Cell(35, 8, 'Nama Peserta', 1);
    $pdf->Cell(40, 8, 'Email', 1);
    $pdf->Cell(25, 8, 'Telepon', 1);
    $pdf->Cell(35, 8, 'Event', 1);
    $pdf->Cell(25, 8, 'Status', 1);
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 8);
    foreach ($data as $row) {
        $pdf->Cell(25, 8, $row['id'], 1);
        $pdf->Cell(35, 8, $row['nama_peserta'], 1);
        $pdf->Cell(40, 8, $row['email'], 1);
        $pdf->Cell(25, 8, $row['no_telepon'], 1);
        $pdf->Cell(35, 8, $row['nama_event'], 1);
        $pdf->Cell(25, 8, $row['status'], 1);
        $pdf->Ln();
    }

    $pdf->Output('D', 'laporan_pendaftaran_event.pdf');
    exit;
}
