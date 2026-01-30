<?php
session_start(); 
// Mengambil data yang dikirim dari form checkout
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

// Setelah checkout selesai, hapus semua data keranjang
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Selesai</title>

    <!-- Memanggil file CSS utama -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1 class="judul">🎉 Terima Kasih!</h1>

<!-- 
    Menampilkan nama dan alamat pembeli
    Informasi ini diambil dari form checkout sebelumnya
-->
<p><b><?= $nama ?></b>, pesananmu akan dikirim ke:</p>
<p><?= $alamat ?></p>

<!-- Tombol kembali ke halaman utama -->
<a class="btn" href="index.php">Kembali ke Beranda</a>

</div>

</body>
