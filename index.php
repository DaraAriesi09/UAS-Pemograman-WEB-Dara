<?php
session_start();

// inisialisasi keranjang
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// proses tambah ke keranjang
if (isset($_GET['nama']) && isset($_GET['harga'])) {
    $_SESSION['keranjang'][] = [
        'nama'  => $_GET['nama'],
        'harga' => $_GET['harga']
    ];

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sushi Fresh Market</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <!-- HEADER -->
    <div class="header">
        🍣 Selamat Datang di Sushi Fresh Market 🍣
    </div>

    <!-- ISI -->
    <div class="content">

        <!-- SIDEBAR KIRI -->
        <div class="sidebar">
            <h3>📦 Menu</h3>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="menu.php">Menu Sushi</a></li>
                <li><a href="promo.php">Promo Hari Ini</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="keranjang.php">🛒 Keranjang</a></li>
            </ul>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="main">
            <h3>📰 Berita Terbaru</h3>

            <div class="card">
                <h4>Sushi Baru: Salmon Volcano Roll!</h4>

                <!-- GAMBAR -->
                <img src="img/zono.jpg" alt="Salmon Volcano Roll" class="gambar">


                <!-- TOMBOL TAMBAH -->
                <a href="index.php?nama=Salmon Volcano Roll&harga=30000">
                </a>
            </div>
        </div>

        <!-- SIDEBAR KANAN -->
        <div class="sidebar">
            <h3>⭐ Menu Terpopuler</h3>
            <ul>
                <li><a href="index.php?nama=Sushi Tuna Mayo&harga=25000">
                    Tambah Tuna Mayo
                </a></li>
                <li><a href="index.php?nama=Salmon Mentai Roll&harga=28000">
                    Tambah Salmon Mentai
                </a></li>
                <li><a href="index.php?nama=Unagi&harga=35000">
                    Tambah Unagi
                </a></li>
            </ul>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2025 Sushi Fresh Market
    </div>

</div>

</body>
</html>
