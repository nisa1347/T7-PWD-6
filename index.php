<?php
// index.php
require_once 'Database.php';
require_once 'Buku.php';

// Inisialisasi koneksi database
$database = new Database();
$db = $database->getConnection();

// Inisialisasi objek Buku
$buku = new Buku($db);

// Membaca data buku
$stmt = $buku->read();
$num = $stmt->rowCount();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku Perpustakaan | PHP OOP</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container">
        <h1>📖 Daftar Buku Perpustakaan</h1>
        <p>Menampilkan data dari basisdata menggunakan PHP OOP.</p>

        <?php
        // Cek apakah ada data yang ditemukan
        if($num > 0) {
            echo "<table id='bukuTable'>";
                echo "<thead>";
                    echo "<tr>";
                        echo "<th>ID</th>";
                        echo "<th>Judul Buku</th>";
                        echo "<th>Penulis</th>";
                        echo "<th>Tahun Terbit</th>";
                    echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                // Loop untuk menampilkan setiap baris data
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    // Ekstrak baris menjadi variabel
                    extract($row);

                    echo "<tr>";
                        echo "<td>{$id}</td>";
                        echo "<td><strong>{$judul}</strong></td>";
                        echo "<td>{$penulis}</td>";
                        echo "<td>{$tahun_terbit}</td>";
                    echo "</tr>";
                }

                echo "</tbody>";
            echo "</table>";
        } else {
            echo "<div class='alert'>Tidak ada buku yang ditemukan.</div>";
        }
        ?>
    </div>
    
</body>
</html>