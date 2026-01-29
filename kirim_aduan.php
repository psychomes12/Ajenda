<?php
include 'koneksi.php';

// --- DEBUG MODE: AKTIF ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

$nama = $_POST['nama'] ?? 'Anonim'; // Pakai default jika kosong
$isi  = $_POST['isi'];
$foto_db = "";

// 1. CEK APAKAH HTML MENGIRIM FILE?
// Jika $_FILES kosong, berarti tag <form> di HTML kurang 'enctype="multipart/form-data"'
if (empty($_FILES)) {
    echo "<script>
        alert('ERROR FATAL: Browser tidak mengirim data foto! \\n\\nPenyebab: Pastikan tag <form> di dashboard.html memiliki tulisan: enctype=\"multipart/form-data\"');
        window.history.back();
    </script>";
    exit;
}

// 2. CEK APAKAH USER MEMILIH FOTO?
if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {
    
    $file_error = $_FILES['foto']['error'];
    
    // Cek Error Upload Bawaan PHP
    if ($file_error !== 0) {
        $pesan_error = "Error Tidak Diketahui";
        if ($file_error == 1) $pesan_error = "File terlalu besar (Melebihi php.ini)";
        if ($file_error == 2) $pesan_error = "File terlalu besar (Melebihi batas form)";
        if ($file_error == 3) $pesan_error = "File hanya terupload sebagian";
        
        echo "<script>alert('Gagal Upload: $pesan_error'); window.history.back();</script>";
        exit;
    }

    // Tentukan Folder Tujuan (Gunakan Absolute Path biar aman)
    $target_dir = __DIR__ . "/assets/uploads/";

    // Cek Folder
    if (!file_exists($target_dir)) {
        // Coba buat folder otomatis
        if (!mkdir($target_dir, 0777, true)) {
            echo "<script>alert('Gagal membuat folder assets/uploads. Buat manual folder tersebut!'); window.history.back();</script>";
            exit;
        }
    }

    // Generate Nama File Baru
    $ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
    $new_name = date("Ymd_His") . "_" . rand(100, 999) . "." . $ext;
    $target_file = $target_dir . $new_name;

    // Pindahkan File
    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        $foto_db = $new_name; // Sukses
    } else {
        echo "<script>alert('Gagal memindahkan file ke folder assets/uploads. Cek izin folder!'); window.history.back();</script>";
        exit;
    }
}

// 3. SIMPAN KE DATABASE
$query = "INSERT INTO pengaduan (nama_pelapor, isi_laporan, foto_bukti) VALUES ('$nama', '$isi', '$foto_db')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Laporan Berhasil! Foto tercatat: " . ($foto_db ? $foto_db : "TIDAK ADA") . "'); 
            window.location='dashboard.html';
          </script>";
} else {
    echo "Database Error: " . mysqli_error($conn);
}
?>