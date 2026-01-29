<?php
include 'koneksi.php';

// --- 1. PROSES PENDAFTARAN ---
if (isset($_POST['daftar_umkm'])) {
    $nama = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];
    if(substr($hp, 0, 1) == '0') { $hp = '62' . substr($hp, 1); }

    $kategori = $_POST['kategori'];
    if ($kategori == 'Lainnya') {
        $nama_produk = $_POST['produk_lain'];
    } else {
        $nama_produk = $_POST['nama_produk_input'];
    }

    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];          // <--- BARU
    $pin = $_POST['pin_hapus'];      // <--- BARU
    $tgl = date('Y-m-d');

    // Upload Bukti TF
    $bukti_tf = "";
    if (!empty($_FILES['bukti_tf']['name'])) {
        $ext = pathinfo($_FILES["bukti_tf"]["name"], PATHINFO_EXTENSION);
        $bukti_tf = "tf_" . time() . "." . $ext;
        move_uploaded_file($_FILES["bukti_tf"]["tmp_name"], "assets/uploads/" . $bukti_tf);
    }

    // Upload Foto Produk
    $foto_produk = "";
    if (!empty($_FILES['foto_produk']['name'])) {
        $ext = pathinfo($_FILES["foto_produk"]["name"], PATHINFO_EXTENSION);
        $foto_produk = "prod_" . time() . "." . $ext;
        move_uploaded_file($_FILES["foto_produk"]["tmp_name"], "assets/uploads/" . $foto_produk);
    }

    // Simpan Data (Termasuk Stok & PIN)
    $query = "INSERT INTO umkm_market (nama_penjual, alamat, no_hp, kategori, nama_produk, deskripsi, harga, stok, pin_hapus, bukti_transfer, foto_produk, status, tanggal_upload) 
              VALUES ('$nama', '$alamat', '$hp', '$kategori', '$nama_produk', '$deskripsi', '$harga', '$stok', '$pin', '$bukti_tf', '$foto_produk', 'pending', '$tgl')";

    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil Daftar! Tunggu persetujuan admin.'); window.location='market.html';</script>";
    } else {
        echo "<script>alert('Gagal daftar.'); window.location='market.html';</script>";
    }
}

// --- 2. PROSES HAPUS MANDIRI (OLEH PENJUAL) ---
if (isset($_POST['hapus_mandiri'])) {
    $id = $_POST['id_produk'];
    $pin_input = $_POST['pin_konfirmasi'];

    // Cek apakah PIN cocok
    $cek = mysqli_query($conn, "SELECT * FROM umkm_market WHERE id='$id' AND pin_hapus='$pin_input'");
    
    if (mysqli_num_rows($cek) > 0) {
        // Jika PIN Benar, Hapus File & Data
        $data = mysqli_fetch_assoc($cek);
        if(!empty($data['bukti_transfer']) && file_exists("assets/uploads/".$data['bukti_transfer'])) { unlink("assets/uploads/".$data['bukti_transfer']); }
        if(!empty($data['foto_produk']) && file_exists("assets/uploads/".$data['foto_produk'])) { unlink("assets/uploads/".$data['foto_produk']); }

        mysqli_query($conn, "DELETE FROM umkm_market WHERE id='$id'");
        echo "<script>alert('Jualan berhasil dihapus!'); window.location='market.html';</script>";
    } else {
        // Jika PIN Salah
        echo "<script>alert('PIN Salah! Jualan tidak dihapus.'); window.location='market.html';</script>";
    }
}
?>