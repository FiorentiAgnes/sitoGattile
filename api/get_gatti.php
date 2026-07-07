<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    $pdo = getDbConnection('lecture');
    $stmt = $pdo->query("SELECT * FROM gatti"); 
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Errore DB"]);
}
?>