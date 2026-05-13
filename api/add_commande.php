<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../includes/db.php';

$nom   = $_POST['nom_client'] ?? '';
$email = $_POST['email'] ?? '';
$total = $_POST['total'] ?? 0;

// Debug temporaire
error_log("nom=$nom email=$email total=$total");

if (empty($nom) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Nom et email obligatoires']);
    exit();
}

$stmt = $pdo->prepare("INSERT INTO commandes (nom_client, email, total) VALUES (?, ?, ?)");
$stmt->execute([$nom, $email, $total]);
echo json_encode(['success' => true, 'message' => 'Commande enregistrée']);
?>