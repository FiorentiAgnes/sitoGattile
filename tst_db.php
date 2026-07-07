<?php
require_once 'config/db.php';
$pdo = getDbConnection('lecture'); 
$stmt = $pdo->query("SELECT nome FROM gatti");
while ($row = $stmt->fetch()) {
    echo $row['nome'] . "<br>" ;
}
?>