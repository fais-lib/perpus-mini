<?php
// 1. Panggil jembatan koneksi database
require 'koneksi.php';

// 2. Pastikan ada parameter 'id' yang dikirim lewat URL (?id=...)
if (isset($_GET['id'])) {
    // Ubah menjadi bilangan bulat (Integer) sebagai pengaman dasar
    $id_buku = (int) $_GET['id'];

    // 3. Perintah SQL DELETE wajib menggunakan syarat WHERE
    $query = "DELETE FROM tb_buku WHERE id_buku = $id_buku";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data buku berhasil dihapus!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    // Jika file hapus.php dibuka langsung tanpa ?id=..., kembalikan ke index.php
    header("Location: index.php");
    exit;
}
?>