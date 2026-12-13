<?php 

require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $no_panggil     = mysqli_real_escape_string($koneksi, $_POST['no_panggil']);
    $judul          = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis        = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $tahun_terbit   = (int) $_POST['tahun'];
    $kategori       = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $tanggal_masuk  = mysqli_real_escape_string($koneksi, $_POST['tanggal_masuk']);
    $sinopsis       = mysqli_real_escape_string($koneksi, $_POST['sinopsis']);

    $query = "INSERT INTO tb_buku (no_panggil, judul, penulis, tahun_terbit, kategori, tanggal_masuk, sinopsis) VALUES ('$no_panggil', '$judul', '$penulis', '$tahun_terbit', '$kategori', '$tanggal_masuk', '$sinopsis')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Koleksi buku berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Koleksi Buku Baru</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'layout/header.html';?>

    <main>
        <h1>📝 Input Koleksi Buku Baru</h1>

        <?php if (isset($error)) : ?>
            <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="" method="POST">

        <p>
            <label>Judul Buku:</label><br>
            <input type="text" name="judul" placeholder="Masukkan judul buku..." required>
        </p>

        <p>
            <label>Penulis</label><br>
            <input type="text" name="penulis" placeholder="Masukkan nama penulis..." required>
        </p>

        <p>
            <label>No Panggil (DDC)</label><br>
            <input type="text" name="no_panggil" required>
        </p>

        <p>
            <label>Tahun Terbit:</label><br>
            <input type="number" name="tahun" min="1900" max="2026">
        </p>

        <p>
            <label>Kategori Koleksi:</label><br>
            <select name="kategori">
            <option value="Fiksi">Fiksi</option>
            <option value="Referensi">Referensi</option>
            <option value="Jurnal">Jurnal Ilmiah</option>
            </select>
        </p>

        <p>
            <label>Tanggal Masuk Koleksi:</label><br>
            <input type="date" name="tanggal_masuk">
        </p>

        <p>
            <label>Sinopsis Singkat:</label><br>
            <textarea name="sinopsis" rows="4" cols="35" placeholder="Tulis ringkasan isi buku..."></textarea>
        </p>

        <button type="submit" name="simpan">Simpan Koleksi</button>
        </form>
    </main>

    <br>
    <?php include 'layout/footer.html'; ?>
    </body>
</html>