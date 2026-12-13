<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi dan Layanan Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'layout/header.html';?>

    <main>
        <h1>Informasi Layanan Perpustakaan</h1>
        
        <div class="wadah-info">
        <div class="kotak-info">
            <h2>Jenis Koleksi Tersedia</h2>
            <ul>
            <li>Buku Teks & Referensi</li>
            <li>Skripsi & Tugas Akhir</li>
            <li>Majalah & Jurnal Tercetak</li>
            </ul>
        </div>
        <div class="kotak-info" id="prosedur-pinjam">
            <h2>Prosedur Peminjaman Buku</h2>
            <ol>
            <li>Mencari nomor panggil buku pada katalog.</li>
            <li>Mengambil buku di rak sesuai nomor klasifikasi DDC.</li>
            <li>Menyerahkan buku dan kartu mahasiswa kepada pustakawan.</li>
            </ol>
        </div>
        </div>
    </main>

    <br>
    <?php include 'layout/footer.html'; ?>
</body>
</html>