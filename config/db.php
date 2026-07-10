<?php

function getDbConnection($user_type) {
    $host = '127.0.0.1';
    $port = '3308'; 
    $db = 'gattile_db';
    
    $credentials = [
        'lecture' => ['user' => 'lecture', 'pass' => 'Lecture2026!'],
        'modifier' => ['user' => 'modifier', 'pass' => 'Modifier2026!'],
        'registrator' => ['user' => 'registrator', 'pass' => 'Registrator2026!']
    ];

    if (!isset($credentials[$user_type])) {
        throw new Exception("Utente non autorizzato");
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $credentials[$user_type]['user'], $credentials[$user_type]['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Errore di connessione: " . $e->getMessage());
    }
}
?>