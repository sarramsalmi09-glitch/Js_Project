<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

$id = $_POST['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM gateaux WHERE id = ?");
$stmt->execute([$id]);
echo json_encode(['success' => true]);
?>