<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data dari ID 1 (karena kita hanya pakai 1 baris)
$query = mysqli_query($conn, "SELECT * FROM statistik_penduduk WHERE id=1");
$data = mysqli_fetch_assoc($query);

echo json_encode($data);
?>