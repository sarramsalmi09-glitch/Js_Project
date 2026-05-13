<?php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit(); }

$messages = $pdo->query("SELECT * FROM contact_message ORDER BY date_envoi DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f8f9fa;font-family:'Segoe UI',sans-serif}
        .sidebar{background:#8B5E3C;min-height:100vh;width:250px;position:fixed;top:0;left:0}
        .sidebar .brand{background:rgba(0,0,0,0.2);padding:20px;text-align:center;color:white;font-size:1.2rem;font-weight:bold}
        .sidebar .nav-link{color:rgba(255,255,255,0.8);padding:12px 20px;display:flex;align-items:center;gap:10px;transition:all 0.2s}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,0.15);color:white}
        .main-content{margin-left:250px;padding:30px}
    </style>
</head>
<body>
<div class="sidebar">
    <div class="brand">🎂 Sweet Cake Shop</div>
    <nav class="mt-2">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="gateaux.php" class="nav-link"><i class="bi bi-cake2"></i> Gâteaux</a>
        <a href="categories.php" class="nav-link"><i class="bi bi-tags"></i> Catégories</a>
        <a href="commandes.php" class="nav-link"><i class="bi bi-bag-check"></i> Commandes</a>
        <a href="messages.php" class="nav-link active"><i class="bi bi-envelope"></i> Messages</a>
        <hr style="border-color:rgba(255,255,255,0.2);margin:10px 20px">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </nav>
</div>
<div class="main-content">
    <h4 style="color:#8B5E3C">✉️ Messages reçus</h4>
    <div class="row mt-3">
        <?php foreach($messages as $m): ?>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong><?= htmlspecialchars($m['nom']) ?></strong>
                        <small class="text-muted"><?= $m['date_envoi'] ?></small>
                    </div>
                    <div class="text-muted small"><?= htmlspecialchars($m['email']) ?></div>
                    <hr>
                    <p><?= htmlspecialchars($m['message']) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($messages)): ?>
            <p class="text-muted">Aucun message reçu.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>