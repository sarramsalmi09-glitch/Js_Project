<?php
require_once '../includes/db.php';

// Supprimer et recréer proprement
$pdo->exec("DELETE FROM admin");

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES ('admin', ?)");
$stmt->execute([$hash]);

echo "Admin recréé ! Username: admin — Password: admin123 — Hash length: " . strlen($hash);
?>