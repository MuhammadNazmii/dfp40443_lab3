<?php
namespace Dfp40443;

/** Memaparkan teks dengan selamat untuk mencegah XSS */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/** Komponen mesej amaran yang boleh digunakan semula */
function alert(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}

/** Memuatkan maklumat pengguna daripada fail */
function load_users(string $file): array
{
    if (!is_file($file)) {
        throw new \RuntimeException("Fail pengguna tiada: $file");
    }

    return require $file;
}
