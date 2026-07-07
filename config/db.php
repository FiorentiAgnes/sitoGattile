<?php

function getDbConnection($user_type) {
    $host = '127.0.0.1';
    $port = '3308'; 
    $db = 'gattile_db';
    
    
    $credentials = [
        'lecture' => ['user' => 'lecture', 'pass' => 'P@ssw0rd!'],
        'modifier' => ['user' => 'modifier', 'pass' => 'Str0ng#Admin9'],
        'registrator' => ['user' => 'registrator', 'pass' => 'ToB31nsert?']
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