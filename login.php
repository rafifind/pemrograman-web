<?php
session_start();

$username_valid = 'unnes';
$password_valid = '123';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === $username_valid && $password === $password_valid) {
    if (!isset($_SESSION['login_history'])) {
        $_SESSION['login_history'] = [];
    }

    if (!isset($_SESSION['login_count'])) {
        $_SESSION['login_count'] = 0;
    }

    $_SESSION['login_count'] += 1;

    $_SESSION['login_history'][] = [
        'username' => $username,
        'password' => $password,
        'login_at' => date('Y-m-d H:i:s'),
    ];

    echo 'Selamat Datang : ' . $username . ', anda sudah login sebanyak: ' . $_SESSION['login_count'] . ' kali';
    echo '<br>';
    echo '<a href="logout.php">logout</a>';
    echo '<pre>';
    var_dump($_SESSION['login_history']);
    echo '</pre>';
} else {
    echo 'Username atau Password Salah';
}