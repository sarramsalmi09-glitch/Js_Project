<?php
require_once '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sweet Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f8f9fa;font-family:'Segoe UI',sans-serif}
        .sidebar{background:#8B5E3C;min-height:100vh;width:250px;position:fixed;top:0;left:0}
        .sidebar .brand{background:rgba(0,0,0,0.2);padding:20px;text-align:center;color:white;font-size:1.2rem;font-weight:bold}
        .sidebar .nav-link{color:rgba(255,255,255,0.8);padding:12px 20px;display:flex;align-items:center;gap:10px;transition:all 0.2s}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,0.15);color:white}
        .main-content{margin-left:250px;padding:30px}
        .stat-card{background:white;border-radius:15px;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.06);transition:transform 0.2s}
        .stat-card:hover{transform:translateY(-3px)}
        .stat-number{font-size:2rem;font-weight:700;color:#2d3748}
        .stat-label{color:#718096;font-size:0.9rem}
        .topbar{background:white;padding:15px 25px;border-radius:12px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.05)}
        .table-card{background:white;border-radius:15px;padding:25px;box-shadow:0 2px 15px rgba(0,0,0,0.06)}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">🎂 Sweet Cake Shop</div>
    <nav class="mt-2">
        <a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="gateaux.php" class="nav-link"><i class="bi bi-cake2"></i> Gâteaux</a>
        <a href="categories.php" class="nav-link"><i class="bi bi-tags"></i> Catégories</a>
        <a href="commandes.php" class="nav-link"><i class="bi bi-bag-check"></i> Commandes</a>
        <a href="messages.php" class="nav-link"><i class="bi bi-envelope"></i> Messages</a>
        <hr style="border-color:rgba(255,255,255,0.2);margin:10px 20px">
        <a href="../index.php" class="nav-link" target="_blank"><i class="bi bi-house"></i> Voir le site</a>
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <div>
            <h5 class="mb-0 fw-bold" style="color:#8B5E3C">📊 Tableau de bord</h5>
            <small class="text-muted">Bienvenue dans votre espace admin</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-4" style="color:#8B5E3C"></i>
            <span style="color:#8B5E3C;font-weight:500">Admin</span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div><div class="stat-number" id="nb-gateaux">--</div><div class="stat-label">Gâteaux</div></div>
                    <div style="width:55px;height:55px;border-radius:12px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;font-size:1.5rem">🎂</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div><div class="stat-number" id="nb-commandes">--</div><div class="stat-label">Commandes</div></div>
                    <div style="width:55px;height:55px;border-radius:12px;background:#D1FAE5;display:flex;align-items:center;justify-content:center;font-size:1.5rem">🛍️</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div><div class="stat-number" id="nb-messages">--</div><div class="stat-label">Messages</div></div>
                    <div style="width:55px;height:55px;border-radius:12px;background:#DBEAFE;display:flex;align-items:center;justify-content:center;font-size:1.5rem">✉️</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div><div class="stat-number" id="chiffre">--</div><div class="stat-label">Chiffre d'affaires (DT)</div></div>
                    <div style="width:55px;height:55px;border-radius:12px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;font-size:1.5rem">💰</div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 style="color:#8B5E3C;margin:0">📦 Dernières commandes</h6>
            <select class="form-select form-select-sm w-auto" id="filtreStatut" onchange="filtrerCommandes()">
                <option value="tous">Tous les statuts</option>
                <option value="en attente">En attente</option>
                <option value="validée">Validée</option>
                <option value="livrée">Livrée</option>
            </select>
        </div>
        <table class="table table-hover align-middle">
            <thead style="background:#FFF8F0">
                <tr><th>#</th><th>Client</th><th>Email</th><th>Total</th><th>Statut</th><th>Date</th></tr>
            </thead>
            <tbody id="tableauCommandes">
                <tr><td colspan="6" class="text-center text-muted py-4">Chargement...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
let toutesCommandes = [];
fetch('../api/get_stats.php')
    .then(r => r.json())
    .then(stats => {
        document.getElementById('nb-gateaux').textContent   = stats.gateaux;
        document.getElementById('nb-commandes').textContent = stats.commandes;
        document.getElementById('nb-messages').textContent  = stats.messages;
        document.getElementById('chiffre').textContent      = parseFloat(stats.chiffre).toFixed(2);
        toutesCommandes = stats.dernieres;
        afficherCommandes(toutesCommandes);
    });

function afficherCommandes(liste) {
    const tbody = document.getElementById('tableauCommandes');
    if (liste.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Aucune commande</td></tr>';
        return;
    }
    tbody.innerHTML = liste.map((c, i) => `
        <tr>
            <td><span class="badge bg-light text-dark">#${i+1}</span></td>
            <td><strong>${c.nom_client}</strong></td>
            <td class="text-muted">${c.email}</td>
            <td><strong style="color:#8B5E3C">${parseFloat(c.total).toFixed(2)} DT</strong></td>
            <td><span class="badge" style="background:#FEF3C7;color:#92400E">${c.statut || 'en attente'}</span></td>
            <td class="text-muted">${c.date_commande || '-'}</td>
        </tr>
    `).join('');
}

function filtrerCommandes() {
    const val = document.getElementById('filtreStatut').value;
    afficherCommandes(val === 'tous' ? toutesCommandes : toutesCommandes.filter(c => c.statut === val));
}
</script>
</body>
</html>