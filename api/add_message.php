<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../includes/db.php';

$nom     = $_POST['nom'] ?? '';
$email   = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if (empty($nom) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
    exit();
}

$stmt = $pdo->prepare("INSERT INTO contact_message (nom, email, message) VALUES (?, ?, ?)");
$stmt->execute([$nom, $email, $message]);
echo json_encode(['success' => true]);
?>