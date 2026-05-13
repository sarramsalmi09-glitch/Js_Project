<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT g.*, c.nom AS categorie 
                     FROM gateaux g 
                     LEFT JOIN categories c ON g.id_categorie = c.id
                     ORDER BY g.id DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>