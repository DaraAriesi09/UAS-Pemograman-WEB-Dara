<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login untuk menambahkan ke keranjang</h2>

<form action="proses_login.php" method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red'>Login gagal!</p>";
}
?>

</body>
</html>
