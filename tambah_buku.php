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

        <form action="" method="POST">

        <p>
            <label>Judul Buku:</label><br>
            <input type="text" name="judul" placeholder="Masukkan judul buku..." required>
        </p>

        <p>
            <label>Tahun Terbit:</label><br>
            <input type="number" name="tahun" min="1900" max="2026" required>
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

        <P>
            <label>Sandi Pustakawan:</label><br>
            <input type="password" name="sandi_petugas">
        </P>

        <button type="submit">Simpan Koleksi</button>
        </form>
    </main>

    <br>
    <?php include 'layout/footer.html'; ?>
    </body>
</html>