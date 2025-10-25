<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

use Dompdf\Dompdf;

$pdo = getDBConnection();

// Ambil data balita
$stmt = $pdo->query("SELECT * FROM balita ORDER BY id ASC");
$data_balita = $stmt->fetchAll();

// Inisialisasi Dompdf
$dompdf = new Dompdf();

// Buat HTML untuk PDF
$html = '
<style>
@page {
    margin: 15mm; /* Margin 15mm di semua sisi */
}
body {
    font-family: Arial, sans-serif;
    font-size: 12px;
}
h2 {
    text-align: center;
}
table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 10px;
}
th, td {
    border: 1px solid #000;
    padding: 5px;
    text-align: left;
}
th {
    background-color: #f0f0f0;
}
</style>

<h2>Data Balita - E-Posyandu</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Balita</th>
        <th>Tanggal Lahir</th>
        <th>Jenis Kelamin</th>
        <th>Golongan Darah</th>
        <th>Nama Ibu</th>
        <th>Berat (kg)</th>
        <th>Tinggi (cm)</th>
    </tr>';

$no = 1;
foreach ($data_balita as $balita) {
    $html .= '<tr>
        <td>' . $no++ . '</td>
        <td>' . htmlspecialchars($balita['nama_balita']) . '</td>
        <td>' . ($balita['tanggal_lahir'] ? date('d-m-Y', strtotime($balita['tanggal_lahir'])) : '-') . '</td>
        <td>' . htmlspecialchars($balita['jenis_kelamin']) . '</td>
        <td>' . htmlspecialchars($balita['golongan_darah'] ?? '-') . '</td>
        <td>' . htmlspecialchars($balita['nama_ibu'] ?? '-') . '</td>
        <td>' . htmlspecialchars($balita['berat_lahir'] ?? '-') . '</td>
        <td>' . htmlspecialchars($balita['tinggi_lahir'] ?? '-') . '</td>
    </tr>';
}

$html .= '</table>';

// Set HTML ke Dompdf
$dompdf->loadHtml($html);

// Set ukuran kertas A4 Landscape
$dompdf->setPaper('A4', 'landscape');

// Render PDF
$dompdf->render();

// Kirim PDF ke browser
$dompdf->stream("data_balita.pdf", ["Attachment" => false]);
