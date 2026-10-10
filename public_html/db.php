<?php
$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'khayalgali';
$username = getenv('DB_USER') ?: 'demo';
$password = getenv('DB_PASSWORD');
if ($password === false) { http_response_code(503); exit('Database configuration is required.'); }
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) { http_response_code(503); exit('Database temporarily unavailable.'); }
