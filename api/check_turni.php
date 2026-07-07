<?php
require_once '../config/db.php';
header('Content-Type: application/json');

$data = $_GET['data'] ?? '';

if (!$data) {
    echo json_encode([]);
    exit;
}

try {
    $pdo = getDbConnection('lecture'); 
    
    $sql = "SELECT TIME(fascia_oraria) as orario, COUNT(*) as totale 
            FROM turni_volontariato 
            WHERE DATE(fascia_oraria) = :data 
            GROUP BY TIME(fascia_oraria)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['data' => $data]);
    
    $risultati = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $risultati[$row['orario']] = (int)$row['totale'];
    }
    
    echo json_encode($risultati);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Errore interno del database"]);
}
?>