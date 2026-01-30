<?php
session_start();

// pastikan cart ada
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =====================
   TAMBAH PRODUK
===================== */
if (isset($_GET['nama']) && isset($_GET['harga'])) {
    $_SESSION['cart'][] = [
        'nama'  => $_GET['nama'],
        'harga' => (int) $_GET['harga'],
        'qty'   => 1
    ];
    header("Location: keranjang.php");
    exit;
}

/* =====================
   UPDATE JUMLAH
===================== */
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $i => $jumlah) {
        $_SESSION['cart'][$i]['qty'] = (int)$jumlah;
    }
}

/* =====================
   HAPUS PRODUK
===================== */
if (isset($_GET['hapus'])) {
    $i = (int) $_GET['hapus'];
    if (isset($_SESSION['cart'][$i])) {
        unset($_SESSION['cart'][$i]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Sushi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🛒 Keranjang Sushi</h2>

<?php if (empty($_SESSION['cart'])) { ?>
    <p>Keranjang masih kosong</p>
<?php } else { ?>

<form method="post">
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$total = 0;
foreach ($_SESSION['cart'] as $i => $c):
    $subtotal = $c['harga'] * $c['qty'];
    $total += $subtotal;
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $c['nama'] ?></td>
    <td>Rp <?= number_format($c['harga']) ?></td>
    <td>
        <input type="number" name="qty[<?= $i ?>]" value="<?= $c['qty'] ?>" min="1">
    </td>
    <td>Rp <?= number_format($subtotal) ?></td>
    <td>
        <a href="keranjang.php?hapus=<?= $i ?>" 
           onclick="return confirm('Hapus item ini?')">
           ❌ Hapus
        </a>
    </td>
</tr>
<?php endforeach; ?>

<tr>
    <td colspan="4"><b>Total</b></td>
    <td colspan="2"><b>Rp <?= number_format($total) ?></b></td>
</tr>
</table>

<br>
<button type="submit" name="update">✏️ Update Jumlah</button>
</form>

<?php } ?>

<br>
<a href="menu.php">⬅️ Kembali ke Menu</a>

</body>
</html>
