<?php
declare(strict_types=1);

    $DB_HOST = 'localhost';
    $DB_PORT = '3306';
    $DB_NAME = 'pei_db';
    $DB_USER = 'root';
    $DB_PASS = 'syahwall';
    
    try{
    $pdo = new PDO ("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8", $DB_USER, $DB_PASS);
    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO :: ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("koneksigagal : " . $e -> getMessage());
    }