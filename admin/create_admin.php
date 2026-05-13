<?php
require_once 'includes/db.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO admin (email, password) VALUES (?, ?)");
$stmt->execute(['admin@sweet.com', $hash]);
echo "Admin créé !";
?>