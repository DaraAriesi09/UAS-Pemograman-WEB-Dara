<?php
session_start();

// BASE URL untuk link kembali ke dashboard/menu
$base_url = "index.php"; // ganti jika nama file dashboard berbeda

// Buat keranjang jika belum ada
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ===================== TAMBAH ITEM ===================== */
if (isset($_GET['nama']) && isset($_GET['harga'])) {
    $nama = $_GET['nama'];
    $harga = (int) $_GET['harga'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['nama'] === $nama) {
            $item['qty'] += 1;
            $found = true;
            break;
        }
    }
    unset($item);

    if (!$found) {
        $_SESSION['cart'][] = [
            'nama' => $nama,
            'harga' => $harga,
            'qty' => 1
        ];
    }

    header("Location: keranjang.php");
    exit;
}

/* ===================== UPDATE JUMLAH ===================== */
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $i => $jumlah) {
        $_SESSION['cart'][$i]['qty'] = max(1, (int)$jumlah);
    }
    header("Location: keranjang.php");
    exit;
}

/* ===================== HAPUS ITEM ===================== */
if (isset($_GET['hapus'])) {
    $i = (int) $_GET['hapus'];
    if (isset($_SESSION['cart'][$i])) {
        unset($_SESSION['cart'][$i]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: keranjang.php");
    exit;
}

/* ===================== KOSONGKAN KERANJANG ===================== */
if (isset($_GET['kosongkan'])) {
    $_SESSION['cart'] = [];
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Sushi 🛒</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>🛒 Keranjang Sushi</h1>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Keranjang masih kosong.</p>
<?php else: ?>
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
$total = 0;
foreach ($_SESSION['cart'] as $i => $c):
    $subtotal = $c['harga'] * $c['qty'];
    $total += $subtotal;
?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $c['nama'] ?></td>
    <td>Rp <?= number_format($c['harga']) ?></td>
    <td>
        <input type="number" name="qty[<?= $i ?>]" value="<?= $c['qty'] ?>" min="1">
    </td>
    <td>Rp <?= number_format($subtotal) ?></td>
    <td>
        <a href="keranjang.php?hapus=<?= $i ?>" onclick="return confirm('Hapus item ini?')">❌ Hapus</a>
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
<a class="btn" href="keranjang.php?kosongkan" onclick="return confirm('Kosongkan keranjang?')">🗑️ Kosongkan Keranjang</a>
</form>
<?php endif; ?>

<br>
<a class="link" href="<?= $base_url ?>">⬅️ Kembali ke Menu</a>
</div>
</body>
</html>
