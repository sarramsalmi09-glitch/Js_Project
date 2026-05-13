<?php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit(); }

$commandes = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes</title>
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
        <a href="commandes.php" class="nav-link active"><i class="bi bi-bag-check"></i> Commandes</a>
        <a href="messages.php" class="nav-link"><i class="bi bi-envelope"></i> Messages</a>
        <hr style="border-color:rgba(255,255,255,0.2);margin:10px 20px">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </nav>
</div>
<div class="main-content">
    <h4 style="color:#8B5E3C">📦 Gestion des Commandes</h4>
    <div class="card border-0 shadow-sm rounded-4 mt-3">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead style="background:#FFF8F0">
                    <tr><th>#</th><th>Client</th><th>Email</th><th>Total</th><th>Statut</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach($commandes as $i => $c): ?>
                    <tr>
                        <td>#<?= $i+1 ?></td>
                        <td><strong><?= htmlspecialchars($c['nom_client']) ?></strong></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td style="color:#8B5E3C"><strong><?= number_format($c['total'],2) ?> DT</strong></td>
                        <td>
                            <form method="POST" action="update_statut.php" class="d-flex gap-1">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <select name="statut" class="form-select form-select-sm" style="width:130px">
                                    <option <?= $c['statut']=='en attente'?'selected':'' ?>>en attente</option>
                                    <option <?= $c['statut']=='validée'?'selected':'' ?>>validée</option>
                                    <option <?= $c['statut']=='livrée'?'selected':'' ?>>livrée</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">✓</button>
                            </form>
                        </td>
                        <td class="text-muted"><?= $c['date_commande'] ?></td>
                        <td>
                            <form method="POST" action="delete_commande.php" onsubmit="return confirm('Supprimer ?')">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">🗑️</button>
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