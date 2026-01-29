<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil 5 berita terbaru (urut dari ID terbesar/terbaru)
$query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY id DESC LIMIT 5");

$data = [];
while($row = mysqli_fetch_assoc($query)) {
    // Tambahkan path lengkap untuk foto jika ada
    if ($row['foto']) {
        $row['foto_url'] = 'assets/uploads/' . $row['foto'];
    } else {
        $row['foto_url'] = null;
    }
    $data[] = $row;
}

echo json_encode($data);
?>