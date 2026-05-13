<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

$nb_gateaux   = $pdo->query("SELECT COUNT(*) FROM gateaux")->fetchColumn();
$nb_commandes = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$nb_messages  = $pdo->query("SELECT COUNT(*) FROM contact_message")->fetchColumn();
$chiffre      = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM commandes")->fetchColumn();
$dernieres    = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'gateaux'   => $nb_gateaux,
    'commandes' => $nb_commandes,
    'messages'  => $nb_messages,
    'chiffre'   => $chiffre,
    'dernieres' => $dernieres
]);
?>