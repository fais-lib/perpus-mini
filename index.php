<?php 

require 'koneksi.php';

$query = "SELECT * FROM tb_buku ORDER BY id_buku DESC";
$hasil = mysqli_query($koneksi, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'layout/header.html';?>

    <main>
        <h1>📚 Daftar Koleksi Perpustakaan</h1>
        <div class="wadah-tabel">
            <table>
                <tr>
                    <th>No</th>
                    <th>Sampul</th>
                    <th>Nomor Panggil (DDC)</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Aksi</th>
                </tr>

                <?php 
                $no = 1;
                while ($buku = mysqli_fetch_assoc($hasil)) :
                ?>

                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><img src="gambar/<?php echo htmlspecialchars($buku['sampul']); ?>" alt="Sampul Buku" width="60"></td>
                    <td><?php echo htmlspecialchars($buku['no_panggil']); ?></td>
                    <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                    <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                    <td>
                        <a href="hapus.php?id=<?php echo $buku['id_buku']; ?>" 
                            onclick="return confirm('Yakin ingin menghapus buku <?php echo htmlspecialchars($buku['judul']); ?>?');"
                            style="color: #dc2626; font-weight: bold; text-decoration: none;">
                            Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
         </div>
    </main>

    <br>
    <?php include 'layout/footer.html' ?>
</body>
</html>