<?php
$is_HTTPS =  !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

ini_set('session.use_only_cookies','1');
ini_set('session.use_strict_mode','1');

session_set_cookie_params(
    [
        'lifetime'=>0,
        'path'=> '/',
        'httponly' =>true,
        'secure' =>$is_HTTPS,
        'samesite' => 'Lax'
    ]);

    if (session_status() === PHP_SESSION_NONE){
        session_start();
    }