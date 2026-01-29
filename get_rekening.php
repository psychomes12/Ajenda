<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data rekening (Cuma ada 1 baris di tabel ini)
$query = mysqli_query($conn, "SELECT * FROM rekening_bank LIMIT 1");
$data = mysqli_fetch_assoc($query);

echo json_encode($data);
?>