<?php session_start(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1 class="judul">💳 Checkout Pembayaran</h1>

<form action="selesai.php" method="post" class="form">

    <label>Nama Pembeli</label>
    <input type="text" name="nama" required>

    <label>Alamat</label>
    <textarea name="alamat" required></textarea>

    <button class="btn" type="submit">Bayar Sekarang</button>
</form>

</div>

</body>
</html>