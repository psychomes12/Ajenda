<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data pengaturan landing page (ID 1)
$query = mysqli_query($conn, "SELECT * FROM settings_landing WHERE id=1");

if ($query) {
    $data = mysqli_fetch_assoc($query);
    echo json_encode($data);
} else {
    echo json_encode(null);
}
?>