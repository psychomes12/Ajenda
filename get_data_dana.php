<?php
include 'koneksi.php';
header('Content-Type: application/json');

// 1. AMBIL DATA PEMASUKAN (SUMBER DANA)
// Data ini untuk PIE CHART dan LIST PEMASUKAN
$query_sumber = mysqli_query($conn, "SELECT * FROM sumber_dana ORDER BY tanggal DESC");
$sumber_dana = [];
$total_anggaran = 0;

if ($query_sumber) {
    while($row = mysqli_fetch_assoc($query_sumber)) {
        $sumber_dana[] = $row;
        $total_anggaran += $row['nominal'];
    }
}

// 2. AMBIL DATA PENGELUARAN (REALISASI)
// Data ini untuk MODAL RINCIAN PENGGUNAAN dan TOTAL TERPAKAI
$query_keluar = mysqli_query($conn, "SELECT * FROM dana_desa ORDER BY id DESC");
$laporan_keluar = [];
$total_terpakai = 0;

if ($query_keluar) {
    while($row = mysqli_fetch_assoc($query_keluar)) {
        $laporan_keluar[] = $row;
        $total_terpakai += $row['nominal'];
    }
}

// 3. HITUNG SISA ANGGARAN
$sisa = $total_anggaran - $total_terpakai;

// 4. KIRIM SEMUA DATA DALAM FORMAT JSON
echo json_encode([
    'total_anggaran' => $total_anggaran,
    'total_terpakai' => $total_terpakai,
    'sisa'           => $sisa,
    'sumber_dana'    => $sumber_dana,   // Array untuk Pie Chart
    'laporan'        => $laporan_keluar // Array untuk List Modal Pengeluaran
]);
?>