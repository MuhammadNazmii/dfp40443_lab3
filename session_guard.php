<?php

// Tempoh maksimum sesi tidak aktif ialah 900 saat (15 minit)
const TIMEOUT = 900;

// Menetapkan zon waktu Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');

// Menetapkan ciri keselamatan kuki sesi
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);

// Memulakan sesi pengguna
session_start();

/** Menamatkan sesi pengguna sepenuhnya */
function end_session(): void
{
    // Mengosongkan semua pemboleh ubah sesi
    session_unset();

    // Memadam kuki sesi daripada pelayar
    setcookie(session_name(), '', time() - 3600, '/');

    // Menghapuskan sesi
    session_destroy();
}

/** Memastikan hanya pengguna yang telah log masuk boleh mengakses halaman */
function require_login(): void
{
    // Memeriksa status log masuk pengguna
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    // Memeriksa sama ada sesi pengguna telah tamat tempoh
    if (time() - $_SESSION['last_activity'] > TIMEOUT) {
        end_session();

        header('Location: login.php?error=timeout');
        exit;
    }

    // Mengemas kini masa aktiviti terakhir pengguna
    $_SESSION['last_activity'] = time();
}
