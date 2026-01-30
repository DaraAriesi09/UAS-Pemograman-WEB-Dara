<?php
session_start();

$user = $_POST['username'];
$pass = $_POST['password'];

// akun sederhana
if ($user == "admin" && $pass == "123") {
    $_SESSION['login'] = true;

    // balik ke halaman sebelumnya
    $redirect = $_SESSION['redirect'] ?? 'index.php';
    unset($_SESSION['redirect']);
    header("Location: $redirect");
} else {
    header("Location: login.php?error=1");
}
