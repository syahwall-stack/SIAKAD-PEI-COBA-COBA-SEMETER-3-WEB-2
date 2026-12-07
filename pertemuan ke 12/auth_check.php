<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => false,
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header(
        'location: /pertemuan%20ke%2012/login.php?error='
        . urlencode('Silahkan Masuk terlebih dahulu untuk mengakses halaman ini!')

    );
    exit;
}