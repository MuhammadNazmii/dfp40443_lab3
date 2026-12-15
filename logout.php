<?php

// Memuatkan kawalan sesi pengguna
require_once __DIR__ . '/session_guard.php';

// Menamatkan sesi pengguna
end_session();

// Mengarahkan pengguna kembali ke halaman log masuk
header('Location: login.php');
exit;
