<?php

use function Dfp40443\e;

// Memuatkan kawalan sesi dan fungsi bantuan
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

// Memastikan pengguna telah log masuk
require_login();

// Membaca maklumat lawatan terakhir daripada kuki
$last_visit = (string) filter_input(INPUT_COOKIE, 'last_visit');

// Menyimpan masa lawatan terkini selama 30 hari
setcookie('last_visit', date('d/m/Y H:i'), [
    'expires' => time() + 60 * 60 * 24 * 30,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Menetapkan tajuk halaman
$title = 'Dashboard';

// Memuatkan bahagian header
require __DIR__ . '/header.php';
?>

<!-- Memaparkan nama pengguna yang telah log masuk -->
<h1 class="h3">
    Welcome, <?= e($_SESSION['name']) ?>
</h1>

<!-- Memaparkan tarikh lawatan terakhir pengguna -->
<p>
    Last visit:
    <?= $last_visit !== ''
        ? e($last_visit)
        : 'First visit'
    ?>
</p>

<!-- Pautan untuk pengguna log keluar -->
<a href="logout.php" class="btn btn-outline-danger">
    Logout
</a>

<?php
// Memuatkan bahagian footer
require __DIR__ . '/footer.php';
?>
