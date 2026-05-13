<?php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit(); }

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['action'] == 'ajouter') {
        $pdo->prepare("INSERT INTO categories (nom) VALUES (?)")->execute([$_POST['nom']]);
    } elseif ($_POST['action'] == 'supprimer') {
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$_POST['id']]);
    }
    header('Location: categories.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f8f9fa;font-family:'Segoe UI',sans-serif}
        .sidebar{background:#8B5E3C;min-height:100vh;width:250px;position:fixed;top:0;left:0}
        .sidebar .brand{background:rgba(0,0,0,0.2);padding:20px;text-align:center;color:white;font-size:1.2rem;font-weight:bold}
        .sidebar .nav-link{color:rgba(255,255,255,0.8);padding:12px 20px;display:flex;align-items:center;gap:10px;transition:all 0.2s}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,0.15);color:white}
        .main-content{margin-left:250px;padding:30px}
        .btn-pink{background:#F4A7B9;color:white;border:none;border-radius:25px}
        .btn-pink:hover{background:#e8839b;color:white}
    </style>
</head>
<body>
<div class="sidebar">
    <div class="brand">🎂 Sweet Cake Shop</div>
    <nav class="mt-2">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="gateaux.php" class="nav-link"><i class="bi bi-cake2"></i> Gâteaux</a>
        <a href="categories.php" class="nav-link active"><i class="bi bi-tags"></i> Catégories</a>
        <a href="commandes.php" class="nav-link"><i class="bi bi-bag-check"></i> Commandes</a>
        <a href="messages.php" class="nav-link"><i class="bi bi-envelope"></i> Messages</a>
        <hr style="border-color:rgba(255,255,255,0.2);margin:10px 20px">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <h4 style="color:#8B5E3C">🏷️ Gestion des Catégories</h4>

    <!-- AJOUTER -->
    <div class="card border-0 shadow-sm rounded-4 mt-3 mb-4">
        <div class="card-body">
            <h6 style="color:#8B5E3C">➕ Ajouter une catégorie</h6>
            <form method="POST" class="d-flex gap-3">
                <input type="hidden" name="action" value="ajouter">
                <input type="text" name="nom" class="form-control" placeholder="Nom de la catégorie" required style="max-width:300px">
                <button type="submit" class="btn btn-pink px-4">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- LISTE -->
    <div class="row">
        <?php foreach($categories as $c): ?>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <div style="font-size:2rem">🏷️</div>
                <h6 style="color:#8B5E3C"><?= htmlspecialchars($c['nom']) ?></h6>
                <form method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">🗑️ Supprimer</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>