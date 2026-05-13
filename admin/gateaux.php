<?php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit(); }

$gateaux    = $pdo->query("SELECT g.*, c.nom AS categorie FROM gateaux g LEFT JOIN categories c ON g.id_categorie = c.id")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'ajouter') {
            $stmt = $pdo->prepare("INSERT INTO gateaux (nom, description, prix, id_categorie) VALUES (?,?,?,?)");
            $stmt->execute([$_POST['nom'], $_POST['description'], $_POST['prix'], $_POST['id_categorie']]);
            $message = 'success';
        } elseif ($_POST['action'] == 'supprimer') {
            $pdo->prepare("DELETE FROM gateaux WHERE id=?")->execute([$_POST['id']]);
            $message = 'deleted';
        }
        header('Location: gateaux.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gâteaux</title>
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
        <a href="gateaux.php" class="nav-link active"><i class="bi bi-cake2"></i> Gâteaux</a>
        <a href="categories.php" class="nav-link"><i class="bi bi-tags"></i> Catégories</a>
        <a href="commandes.php" class="nav-link"><i class="bi bi-bag-check"></i> Commandes</a>
        <a href="messages.php" class="nav-link"><i class="bi bi-envelope"></i> Messages</a>
        <hr style="border-color:rgba(255,255,255,0.2);margin:10px 20px">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <h4 style="color:#8B5E3C">🎂 Gestion des Gâteaux</h4>

    <!-- FORMULAIRE AJOUTER -->
    <div class="card border-0 shadow-sm rounded-4 mt-3 mb-4">
        <div class="card-body">
            <h6 style="color:#8B5E3C">➕ Ajouter un gâteau</h6>
            <form method="POST">
                <input type="hidden" name="action" value="ajouter">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="nom" class="form-control" placeholder="Nom du gâteau" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="prix" step="0.01" class="form-control" placeholder="Prix (DT)" required>
                    </div>
                    <div class="col-md-2">
                        <select name="id_categorie" class="form-select">
                            <option value="">Catégorie</option>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-pink w-100">Ajouter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLEAU GÂTEAUX -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead style="background:#FFF8F0">
                    <tr><th>#</th><th>Nom</th><th>Description</th><th>Prix</th><th>Catégorie</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach($gateaux as $i => $g): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= htmlspecialchars($g['nom']) ?></strong></td>
                        <td class="text-muted"><?= htmlspecialchars($g['description']) ?></td>
                        <td style="color:#8B5E3C"><strong><?= number_format($g['prix'],2) ?> DT</strong></td>
                        <td><span class="badge" style="background:#F4A7B9"><?= $g['categorie'] ?></span></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Supprimer ce gâteau ?')">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">🗑️ Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>