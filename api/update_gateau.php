<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

$id           = $_POST['id'] ?? 0;
$nom          = $_POST['nom'] ?? '';
$description  = $_POST['description'] ?? '';
$prix         = $_POST['prix'] ?? 0;
$categorie_id = $_POST['categorie_id'] ?? null;

$stmt = $pdo->prepare("UPDATE gateaux SET nom=?, description=?, prix=?, categorie_id=? WHERE id=?");
$stmt->execute([$nom, $description, $prix, $categorie_id, $id]);
echo json_encode(['success' => true]);
?>