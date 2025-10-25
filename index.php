<?php
header('Location: /login.php');
exit;

// Menghubungkan file koneksi
include 'database.php';

// Memanggil fungsi koneksi dan menyimpannya ke variabel
$conn = getDBConnection();

// Sekarang kamu bisa pakai $conn untuk menjalankan query ke database
$query = $conn->query("SELECT * FROM users"); // misal tabelnya 'users'
$data = $query->fetchAll();

// Tampilkan hasilnya
foreach ($data as $row) {
    echo $row['nama'] . "<br>";
}

?>
