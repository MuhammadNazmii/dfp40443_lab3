<?php

use function Dfp40443\load_users;

// Memuatkan kawalan sesi dan fungsi bantuan
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

// Memastikan borang dihantar menggunakan kaedah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Mengesahkan format alamat e-mel pengguna
$email = (string) filter_input(
    INPUT_POST,
    'email',
    FILTER_VALIDATE_EMAIL
);

// Mendapatkan kata laluan yang dimasukkan oleh pengguna
$password = (string) filter_input(INPUT_POST, 'password');

// Memuatkan senarai maklumat pengguna
try {
    $users = load_users(__DIR__ . '/users.php');

} catch (\RuntimeException $ex) {

    // Merekodkan maklumat ralat untuk kegunaan pembangun
    error_log($ex->getMessage());

    header('Location: login.php?error=system');
    exit;
}

// Mencari maklumat pengguna berdasarkan alamat e-mel
$user = $users[$email] ?? null;

// Memeriksa sama ada kata laluan yang dimasukkan adalah betul
if ($user && password_verify($password, $user['hash'])) {

    // Menjana ID sesi baharu selepas log masuk berjaya
    session_regenerate_id(true);

    // Menyimpan maklumat pengguna dalam sesi
    $_SESSION['authenticated'] = true;
    $_SESSION['name'] = $user['name'];
    $_SESSION['last_activity'] = time();

    // Mengarahkan pengguna ke halaman dashboard
    header('Location: dashboard.php');
    exit;
}

// Mengarahkan pengguna kembali jika log masuk gagal
header('Location: login.php?error=invalid');
exit;
