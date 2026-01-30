<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Sushi 🍣</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h1 class="judul">🍣 Menu Sushi 🍣</h1>

<table class="tabel">
    <tr>
        <th>Gambar</th>
        <th>Nama Sushi</th>
        <th>Harga</th>
        <th>Tambah</th>
    </tr>

<?php
$menu = [
    ["nama"=>"Salmon Volcano Roll", "harga"=>30000, "img"=>"img/salmon.jpg"],
    ["nama"=>"Sushi Tuna Mayo", "harga"=>25000, "img"=>"img/tuna.jpg"],
    ["nama"=>"Unagi", "harga"=>22000, "img"=>"img/unagi.jpg"],
];

foreach ($menu as $m) {
?>
    <tr>
        <td><img class="foto-menu" src="<?= $m['img'] ?>" alt="<?= $m['nama'] ?>"></td>
        <td><?= $m['nama'] ?></td>
        <td>Rp <?= number_format($m['harga']) ?></td>
        <td>
            <a class="btn" href="keranjang.php?nama=<?= urlencode($m['nama']) ?>&harga=<?= $m['harga'] ?>">Tambah</a>
        </td>
    </tr>
<?php } ?>
</table>

<br>
<a class="link" href="keranjang.php">🛒 Lihat Keranjang</a>

</div>
</body>
</html>
