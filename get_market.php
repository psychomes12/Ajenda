<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Hanya ambil yang statusnya APPROVED
$query = mysqli_query($conn, "SELECT * FROM umkm_market WHERE status='approved' ORDER BY id DESC");
$data = [];

while($row = mysqli_fetch_assoc($query)) {
    // Siapkan path foto
    $row['foto_url'] = !empty($row['foto_produk']) ? 'assets/uploads/' . $row['foto_produk'] : 'assets/img/no-image.jpg';
    $data[] = $row;
}

echo json_encode($data);
?>