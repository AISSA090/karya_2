<?php

function db() {
   
    static $pdo = null;

    if ($pdo === null) {
        $host = '127.0.0.1';
        $port = '3306';
        $dbname = 'kraya_db'; 
        $user = 'root';
        $pass = 'aissa12458';           

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  
        ];

        $pdo = new PDO($dsn, $user, $pass, $options);
    }

    return $pdo;
}

function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}