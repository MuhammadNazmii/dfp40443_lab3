<?php

use function Dfp40443\alert;

// Memuatkan fail fungsi bantuan
require_once __DIR__ . '/helpers.php';

// Senarai mesej ralat untuk pengguna
$messages = [
    'invalid' => 'Email or password is incorrect.',
    'login' => 'Please login first.',
    'timeout' => 'Session expired. Please login again.',
    'system' => 'System error. Please try again.',
];

// Mendapatkan kod ralat daripada URL
$error = (string) filter_input(INPUT_GET, 'error');

// Menetapkan tajuk halaman
$title = 'Login';

// Memuatkan bahagian header
require __DIR__ . '/header.php';
?>

<h1 class="h3 mb-3">Login</h1>

<!-- Memaparkan mesej ralat jika ada -->
<?= isset($messages[$error]) ? alert($messages[$error]) : '' ?>

<!-- Borang log masuk pengguna -->
<form method="post" action="login_action.php">

    <label for="email" class="form-label">Email</label>

    <input
        type="email"
        id="email"
        name="email"
        class="form-control mb-3"
        required
    >

    <label for="password" class="form-label">Password</label>

    <input
        type="password"
        id="password"
        name="password"
        class="form-control mb-3"
        required
    >

    <button type="submit" class="btn btn-primary w-100">
        Login
    </button>

</form>

<?php
// Memuatkan bahagian footer
require __DIR__ . '/footer.php';
?>
