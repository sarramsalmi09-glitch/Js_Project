<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Cake Shop — Sarra & Shayma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',sans-serif;background:#FFF8F0}

        /* TOP BAR */
        .topbar-info{background:#6d4a2e;padding:6px 30px;display:flex;justify-content:space-between;align-items:center;font-size:0.78rem;color:rgba(255,255,255,0.8)}
        .topbar-info a{color:rgba(255,255,255,0.8);text-decoration:none}
        .topbar-info a:hover{color:white}

        /* NAVBAR */
        .navbar-top{background:#8B5E3C;padding:12px 30px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,0.2)}
        .navbar-top a{color:rgba(255,255,255,0.85);text-decoration:none;margin-left:20px;font-size:0.9rem;transition:color 0.2s}
        .navbar-top a:hover{color:white}
        .cart-btn{position:relative;cursor:pointer;background:rgba(255,255,255,0.15);border:none;color:white;padding:8px 14px;border-radius:25px;font-size:0.85rem;display:flex;align-items:center;gap:6px;transition:background 0.2s}
        .cart-btn:hover{background:rgba(255,255,255,0.25)}
        .cart-badge{position:absolute;top:-6px;right:-6px;background:#F4A7B9;color:white;border-radius:50%;width:18px;height:18px;font-size:10px;display:flex;align-items:center;justify-content:center;font-weight:bold}

        /* HERO */
        .hero{background:linear-gradient(135deg,#8B5E3C,#C4956A,#F4A7B9);padding:60px 30px;text-align:center;color:white}
        .hero h1{font-size:2.8rem;margin-bottom:10px;font-family:Georgia,serif}
        .hero p{font-size:1rem;opacity:0.9}

        /* BANNIERE PROMO */
        .promo-bar{background:#F4A7B9;color:white;text-align:center;padding:10px;font-size:0.85rem;letter-spacing:1px}

        /* LAYOUT */
        .main-layout{display:flex;max-width:1300px;margin:30px auto;padding:0 20px;gap:25px}
        .sidebar-cats{width:230px;flex-shrink:0}
        .sidebar-cats h6{font-size:0.75rem;font-weight:600;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:15px;padding-bottom:8px;border-bottom:2px solid #F4A7B9}
        .cat-item{padding:10px 15px;border-radius:8px;cursor:pointer;font-size:0.88rem;color:#555;transition:all 0.2s;margin-bottom:5px;display:flex;align-items:center;gap:8px}
        .cat-item:hover{background:#FEE2E2;color:#8B5E3C}
        .cat-item.active{background:#F4A7B9;color:white;font-weight:500}

        /* INFO BOX SIDEBAR */
        .info-box{background:white;border-radius:12px;padding:15px;box-shadow:0 2px 10px rgba(0,0,0,0.06);margin-top:15px;font-size:0.82rem;color:#555}
        .info-box h6{color:#8B5E3C;font-size:0.85rem;font-weight:600;margin-bottom:10px}
        .info-box p{margin-bottom:6px;display:flex;align-items:flex-start;gap:8px}

        /* CONTENT */
        .content-area{flex:1}
        .content-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
        .result-count{font-size:0.9rem;color:#888}
        .sort-select{border:1px solid #ddd;border-radius:8px;padding:6px 12px;font-size:0.85rem;background:white}
        .gateaux-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}

        /* CARTES */
        .gateau-card{background:white;border-radius:15px;overflow:hidden;box-shadow:0 2px 15px rgba(0,0,0,0.06);transition:transform 0.2s;position:relative}
        .gateau-card:hover{transform:translateY(-5px);box-shadow:0 8px 30px rgba(0,0,0,0.12)}
        .gateau-card img{width:100%;height:190px;object-fit:cover}
        .gateau-badge{position:absolute;top:10px;left:10px;background:#F4A7B9;color:white;font-size:0.7rem;padding:3px 10px;border-radius:20px}
        .gateau-body{padding:15px}
        .gateau-name{font-size:0.95rem;font-weight:600;color:#2d3748;margin-bottom:5px}
        .gateau-desc{font-size:0.8rem;color:#888;margin-bottom:10px}
        .gateau-footer{display:flex;justify-content:space-between;align-items:center}
        .gateau-prix{font-size:1rem;font-weight:700;color:#8B5E3C}
        .btn-add{background:#F4A7B9;color:white;border:none;border-radius:20px;padding:7px 16px;font-size:0.8rem;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:5px}
        .btn-add:hover{background:#e8839b;transform:scale(1.05)}
        .btn-add.added{background:#8B5E3C}

        /* PANIER MODAL */
        .panier-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000}
        .panier-overlay.open{display:block}
        .panier-modal{position:fixed;top:0;right:-420px;width:400px;height:100%;background:white;z-index:1001;transition:right 0.3s;overflow-y:auto;box-shadow:-5px 0 20px rgba(0,0,0,0.15)}
        .panier-modal.open{right:0}
        .panier-header{background:#8B5E3C;color:white;padding:20px;display:flex;justify-content:space-between;align-items:center}
        .panier-header h5{margin:0;font-family:Georgia,serif}
        .panier-close{background:none;border:none;color:white;font-size:1.5rem;cursor:pointer}
        .panier-body{padding:20px}
        .panier-item{display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid #f5f5f5}
        .panier-item-img{width:50px;height:50px;border-radius:8px;object-fit:cover;background:#FEE2E2;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0}
        .panier-item-info{flex:1}
        .panier-item-name{font-size:0.88rem;font-weight:600;color:#2d3748}
        .panier-item-prix{font-size:0.82rem;color:#8B5E3C;font-weight:600}
        .panier-qty{display:flex;align-items:center;gap:8px;margin-top:5px}
        .qty-btn{width:24px;height:24px;border:1px solid #ddd;background:white;border-radius:50%;cursor:pointer;font-size:0.9rem;display:flex;align-items:center;justify-content:center}
        .qty-btn:hover{background:#FEE2E2}
        .panier-total-bar{background:#FFF8F0;padding:15px 20px;border-top:2px solid #F4A7B9}
        .panier-total-line{display:flex;justify-content:space-between;margin-bottom:8px;font-size:0.9rem}
        .panier-footer{padding:15px 20px}
        .form-panier input{width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-size:0.85rem;margin-bottom:8px}
        .msg-valid{font-size:0.75rem;display:block;margin-bottom:5px}
        .btn-commander{width:100%;background:#8B5E3C;color:white;border:none;border-radius:25px;padding:14px;font-size:1rem;cursor:pointer;font-family:Georgia,serif;letter-spacing:1px}
        .btn-commander:hover{background:#6d4a2e}
        .btn-vider{width:100%;background:white;color:#e53e3e;border:1px solid #e53e3e;border-radius:25px;padding:10px;font-size:0.85rem;cursor:pointer;margin-top:8px}

        /* SECTION CONTACT */
        .contact-section{background:#8B5E3C;color:white;padding:40px 30px;margin-top:40px}
        .contact-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;max-width:1200px;margin:0 auto}
        .contact-item h6{font-family:Georgia,serif;font-size:1rem;margin-bottom:12px;color:#F4A7B9}
        .contact-item p{font-size:0.85rem;opacity:0.85;margin-bottom:6px;display:flex;align-items:flex-start;gap:8px;line-height:1.5}

        /* FOOTER */
        footer{background:#6d4a2e;color:white;text-align:center;padding:20px}

        @media(max-width:768px){
            .main-layout{flex-direction:column}
            .sidebar-cats{width:100%}
            .gateaux-grid{grid-template-columns:repeat(2,1fr)}
            .contact-grid{grid-template-columns:repeat(2,1fr)}
            .panier-modal{width:100%}
        }
    </style>
</head>
<body>

<!-- TOP BAR INFO -->
<div class="topbar-info">
    <div>
        <i class="bi bi-telephone-fill"></i> +216 71 234 567 &nbsp;|&nbsp;
        <i class="bi bi-envelope-fill"></i> contact@sweetcakeshop.tn
    </div>
    <div>
        <i class="bi bi-clock-fill"></i> Lun-Sam : 8h00 - 20h00 &nbsp;|&nbsp;
        <i class="bi bi-geo-alt-fill"></i> 12 Rue de la Paix, Tunis
    </div>
    <div>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#" style="margin-left:10px"><i class="bi bi-instagram"></i></a>
        <a href="#" style="margin-left:10px"><i class="bi bi-tiktok"></i></a>
    </div>
</div>

<!-- NAVBAR -->
<div class="navbar-top">
    <div style="display:flex;align-items:center;gap:15px">
        <div style="position:relative;width:55px;height:55px;border-radius:50%;background:linear-gradient(135deg,#6d4a2e,#F4A7B9);display:flex;align-items:center;justify-content:center;border:2px dashed rgba(255,255,255,0.5);flex-shrink:0">
            <span style="font-family:Georgia,serif;font-size:30px;font-weight:bold;color:white;line-height:1;margin-top:2px">S</span>
            <span style="position:absolute;top:7px;right:7px;font-family:Georgia,serif;font-size:13px;color:rgba(255,255,255,0.75)">s</span>
        </div>
        <div>
            <div style="font-family:Georgia,serif;font-size:15px;color:white;letter-spacing:3px;font-weight:bold">SARRA</div>
            <div style="width:100%;height:0.5px;background:#F4A7B9;margin:3px 0"></div>
            <div style="font-family:Georgia,serif;font-size:9px;color:rgba(255,255,255,0.75);letter-spacing:4px">&amp; SHAYMA</div>
        </div>
        <div style="margin-left:15px;padding-left:15px;border-left:1px solid rgba(255,255,255,0.3)">
            <div style="font-family:Georgia,serif;font-size:18px;color:white;font-weight:bold;letter-spacing:2px">Sweet Cake Shop</div>
            <div style="font-size:0.7rem;color:rgba(255,255,255,0.6);letter-spacing:3px">PATISSERIE ARTISANALE</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:5px">
        <a href="index.php"><i class="bi bi-house"></i> Accueil</a>
        <a href="contact.php"><i class="bi bi-envelope"></i> Contact</a>
        <a href="admin/login.php"><i class="bi bi-person-lock"></i> Admin</a>
        <button class="cart-btn" onclick="ouvrirPanier()" style="margin-left:15px">
            <i class="bi bi-bag-heart-fill"></i> Mon Panier
            <span class="cart-badge" id="cartBadge">0</span>
        </button>
    </div>
</div>

<!-- PROMO BAR -->
<div class="promo-bar">
    🎂 Livraison gratuite pour toute commande superieure a 50 DT &nbsp;|&nbsp;
    🍰 Commandez avant 18h pour une livraison le lendemain &nbsp;|&nbsp;
    💝 Personnalisation disponible sur demande
</div>

<!-- HERO -->
<div class="hero">
    <h1>Nos Delices Sucres</h1>
    <p>Decouvrez notre collection de gateaux artisanaux faits avec amour</p>
    <p style="font-size:0.85rem;opacity:0.7;margin-top:8px;font-family:Georgia,serif;font-style:italic">— Sarra &amp; Shayma —</p>
    <div style="margin-top:20px;display:flex;justify-content:center;gap:30px;font-size:0.85rem">
        <div><i class="bi bi-award-fill"></i> Produits Artisanaux</div>
        <div><i class="bi bi-truck"></i> Livraison Rapide</div>
        <div><i class="bi bi-heart-fill"></i> Fait avec Amour</div>
        <div><i class="bi bi-telephone-fill"></i> +216 71 234 567</div>
    </div>
</div>

<!-- LAYOUT PRINCIPAL -->
<div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar-cats">
        <h6>Categories de produits</h6>
        <div class="cat-item active" onclick="filtrerCat('tous',this)">🍰 Tous les gateaux</div>
        <div class="cat-item" onclick="filtrerCat(1,this)">🍫 Gateaux au chocolat</div>
        <div class="cat-item" onclick="filtrerCat(2,this)">🍓 Gateaux aux fruits</div>
        <div class="cat-item" onclick="filtrerCat(3,this)">🧁 Moelleux et classiques</div>
        <div class="cat-item" onclick="filtrerCat(4,this)">🥐 Feuilletes et croquants</div>
        <div class="cat-item" onclick="filtrerCat(5,this)">🎄 Roules et buches</div>
        <div class="cat-item" onclick="filtrerCat(6,this)">🎂 Decores et fete</div>

        <!-- INFO CONTACT SIDEBAR -->
        <div class="info-box">
            <h6><i class="bi bi-shop"></i> Notre Boutique</h6>
            <p><i class="bi bi-geo-alt-fill" style="color:#F4A7B9;flex-shrink:0"></i> 12 Rue de la Paix, Tunis 1000</p>
            <p><i class="bi bi-telephone-fill" style="color:#F4A7B9;flex-shrink:0"></i> +216 71 234 567</p>
            <p><i class="bi bi-whatsapp" style="color:#25D366;flex-shrink:0"></i> +216 98 765 432</p>
            <p><i class="bi bi-clock-fill" style="color:#F4A7B9;flex-shrink:0"></i> Lun-Sam 8h-20h</p>
            <p><i class="bi bi-envelope-fill" style="color:#F4A7B9;flex-shrink:0"></i> contact@sweetcakeshop.tn</p>
        </div>

        <!-- LIVRAISON INFO -->
        <div class="info-box" style="margin-top:10px">
            <h6><i class="bi bi-truck"></i> Livraison</h6>
            <p><i class="bi bi-check-circle-fill" style="color:#25D366;flex-shrink:0"></i> Tunis et banlieue</p>
            <p><i class="bi bi-check-circle-fill" style="color:#25D366;flex-shrink:0"></i> Gratuite des 50 DT</p>
            <p><i class="bi bi-check-circle-fill" style="color:#25D366;flex-shrink:0"></i> J+1 si commande avant 18h</p>
        </div>
    </div>

    <!-- GRILLE GATEAUX -->
    <div class="content-area">
        <div class="content-top">
            <div class="result-count" id="resultCount">Chargement...</div>
            <select class="sort-select" id="sortSelect" onchange="appliquerFiltreEtTri()">
                <option value="default">Tri par defaut</option>
                <option value="prix-asc">Prix croissant</option>
                <option value="prix-desc">Prix decroissant</option>
                <option value="nom">Nom A-Z</option>
            </select>
        </div>
        <div class="gateaux-grid" id="catalogue">
            <p>Chargement...</p>
        </div>
    </div>

</div>

<!-- SECTION CONTACT & ADRESSE -->
<div class="contact-section">
    <div style="text-align:center;margin-bottom:30px">
        <h3 style="font-family:Georgia,serif;font-size:1.8rem">Retrouvez-nous</h3>
        <div style="width:60px;height:2px;background:#F4A7B9;margin:10px auto"></div>
    </div>
    <div class="contact-grid">
        <div class="contact-item">
            <h6><i class="bi bi-geo-alt-fill"></i> Adresse</h6>
            <p><i class="bi bi-building"></i> 12 Rue de la Paix</p>
            <p><i class="bi bi-map"></i> Tunis 1000, Tunisie</p>
            <p><i class="bi bi-signpost"></i> Pres de l'Avenue Habib Bourguiba</p>
        </div>
        <div class="contact-item">
            <h6><i class="bi bi-telephone-fill"></i> Contact</h6>
            <p><i class="bi bi-telephone"></i> +216 71 234 567</p>
            <p><i class="bi bi-whatsapp"></i> +216 98 765 432</p>
            <p><i class="bi bi-envelope"></i> contact@sweetcakeshop.tn</p>
        </div>
        <div class="contact-item">
            <h6><i class="bi bi-clock-fill"></i> Horaires</h6>
            <p><i class="bi bi-sun"></i> Lundi - Vendredi : 8h - 20h</p>
            <p><i class="bi bi-calendar2-week"></i> Samedi : 8h - 22h</p>
            <p><i class="bi bi-moon"></i> Dimanche : 10h - 18h</p>
        </div>
        <div class="contact-item">
            <h6><i class="bi bi-share-fill"></i> Reseaux Sociaux</h6>
            <p><i class="bi bi-facebook" style="color:#1877F2"></i> Sweet Cake Shop TN</p>
            <p><i class="bi bi-instagram" style="color:#E4405F"></i> @sweetcakeshop.tn</p>
            <p><i class="bi bi-tiktok"></i> @sweetcake.sarra</p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:10px">
        <div style="position:relative;width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#C4956A,#F4A7B9);display:flex;align-items:center;justify-content:center;border:1px dashed rgba(255,255,255,0.5)">
            <span style="font-family:Georgia,serif;font-size:20px;font-weight:bold;color:white">S</span>
            <span style="position:absolute;top:4px;right:4px;font-family:Georgia,serif;font-size:10px;color:rgba(255,255,255,0.75)">s</span>
        </div>
        <div>
            <p style="font-family:Georgia,serif;font-size:1.1rem;margin:0;font-style:italic">Sarra &amp; Shayma</p>
            <p style="font-size:0.7rem;opacity:0.7;margin:0;letter-spacing:3px">SWEET CAKE SHOP</p>
        </div>
    </div>
    <p style="font-size:0.8rem;opacity:0.7">© 2025 Sweet Cake Shop — Tous droits reserves — Tunis, Tunisie</p>
</footer>

<!-- PANIER OVERLAY -->
<div class="panier-overlay" id="panierOverlay" onclick="fermerPanier()"></div>

<!-- PANIER MODAL -->
<div class="panier-modal" id="panierModal">
    <div class="panier-header">
        <h5><i class="bi bi-bag-heart-fill"></i> Mon Panier</h5>
        <button class="panier-close" onclick="fermerPanier()">×</button>
    </div>
    <div class="panier-body" id="panierBody">
        <p style="text-align:center;color:#888;padding:30px 0">
            <i class="bi bi-bag-x" style="font-size:3rem;display:block;margin-bottom:10px;color:#ddd"></i>
            Votre panier est vide
        </p>
    </div>
    <div class="panier-total-bar" id="panierTotalBar" style="display:none">
        <div class="panier-total-line">
            <span>Sous-total</span>
            <span id="sousTotal">0.00 DT</span>
        </div>
        <div class="panier-total-line">
            <span>Livraison</span>
            <span id="fraisLivraison">5.00 DT</span>
        </div>
        <div class="panier-total-line" style="font-weight:700;font-size:1rem;color:#8B5E3C;border-top:1px solid #ddd;padding-top:8px;margin-top:8px">
            <span>Total</span>
            <span id="totalFinal">0.00 DT</span>
        </div>
    </div>
    <div class="panier-footer" id="panierFooter" style="display:none">
        <div class="form-panier">
            <input type="text" id="nomClient" placeholder="Votre nom complet" oninput="validerNom()">
            <small id="msg-nom" class="msg-valid"></small>
            <input type="email" id="emailClient" placeholder="Votre email" oninput="validerEmail()">
            <small id="msg-email" class="msg-valid"></small>
            <input type="tel" id="telClient" placeholder="Votre telephone (ex: +216 ...)">
            <input type="text" id="adresseClient" placeholder="Votre adresse de livraison">
        </div>
        <button class="btn-commander" onclick="passerCommande()">
            <i class="bi bi-check2-circle"></i> Confirmer la commande
        </button>
        <button class="btn-vider" onclick="viderPanier()">
            <i class="bi bi-trash"></i> Vider le panier
        </button>
    </div>
</div>

<script>
let tousLesGateaux = [];
let panier = [];
let categorieActive = 'tous';

const imgNom = {
    'Fondant au chocolat':  'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5WxAB4JtdUE_cWLy6wxf5sqXJL3VbRkWFqA&s',
    'Gateau marbre':        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhVRHM9BinMv7KBwWIpDBLrNZA5Ob1MjgYsg&s',
    'Moelleux chocolat':    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3oNsF_GVV8bKp7_VjD9nPWM8sS15N8S6Xig&s',
    'Gateau aux pommes':    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQzXIIkVlZMQJRJQN7PwkBz9GJFbKEkEpR8xA&s',
    'Tarte aux fruits':     'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZNJdR6t3VvMFgnhJbI2YyGygUjo42MN5amw&s',
    'Clafoutis cerises':    'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKlH4y8T9M7C8V5JhC1RzXwzG3m8lCN9H2Yw&s',
    'Quatre-quarts':        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSMbN3kF3HtQcKFzJRhKBJ0Tm1IFEQYbhFz7A&s',
    'Gateau au yaourt':     'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjMQeFwOPdj8_lUklxAuXqtjfQ5lYcGJVe8g&s',
    'Genoise vanille':      'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhVRHM9BinMv7KBwWIpDBLrNZA5Ob1MjgYsg&s',
    'Mille-feuille':        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTfTmaoDIa2H7HY_zXg7FqIJxbvQLspA06HZQ&s',
    'Palmier caramelise':   'https://www.shutterstock.com/image-photo/palmiers-elephant-ears-puff-pastry-260nw-2591694627.jpg',
    'Roule confiture':      'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKlH4y8T9M7C8V5JhC1RzXwzG3m8lCN9H2Yw&s',
    'Buche de Noel':        'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5WxAB4JtdUE_cWLy6wxf5sqXJL3VbRkWFqA&s',
    'Layer Cake':           'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjMQeFwOPdj8_lUklxAuXqtjfQ5lYcGJVe8g&s',
    'Gateau anniversaire':  'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGxGxEPlHyFdCwEOAlDLKkn8VJy3Dv4S8nZA&s'
};

const imgCat = {
    1: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5WxAB4JtdUE_cWLy6wxf5sqXJL3VbRkWFqA&s',
    2: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZNJdR6t3VvMFgnhJbI2YyGygUjo42MN5amw&s',
    3: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSMbN3kF3HtQcKFzJRhKBJ0Tm1IFEQYbhFz7A&s',
    4: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTfTmaoDIa2H7HY_zXg7FqIJxbvQLspA06HZQ&s',
    5: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKlH4y8T9M7C8V5JhC1RzXwzG3m8lCN9H2Yw&s',
    6: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGxGxEPlHyFdCwEOAlDLKkn8VJy3Dv4S8nZA&s'
};

const catLabels = {1:'Chocolat',2:'Fruits',3:'Moelleux',4:'Feuillete',5:'Roule',6:'Fete'};

function getImage(nom, id_cat) {
    return imgNom[nom] || imgCat[id_cat] || imgCat[1];
}

function chargerGateaux() {
    fetch('api/get_gateaux.php')
        .then(r => r.json())
        .then(data => { tousLesGateaux = data; afficherGateaux(data); });
}

function afficherGateaux(liste) {
    const div = document.getElementById('catalogue');
    document.getElementById('resultCount').textContent = liste.length + ' resultats affiches';
    if (liste.length === 0) {
        div.innerHTML = '<p style="grid-column:1/-1;text-align:center;padding:40px;color:#888">Aucun gateau trouve.</p>';
        return;
    }
    div.innerHTML = liste.map(g => `
        <div class="gateau-card">
            <div class="gateau-badge">${catLabels[g.id_categorie] || 'Patisserie'}</div>
            <img src="${getImage(g.nom, g.id_categorie)}" alt="${g.nom}"
                 onerror="this.src='https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS5WxAB4JtdUE_cWLy6wxf5sqXJL3VbRkWFqA&s'">
            <div class="gateau-body">
                <div class="gateau-name">${g.nom}</div>
                <div class="gateau-desc">${g.description || ''}</div>
                <div class="gateau-footer">
                    <div class="gateau-prix">${parseFloat(g.prix).toFixed(2)} DT</div>
                    <button class="btn-add" id="btn-${g.id}" onclick="ajouterAuPanier(${g.id},'${g.nom.replace(/'/g,"\\'")}',${g.prix},${g.id_categorie})">
                        <i class="bi bi-bag-plus"></i> Ajouter
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function filtrerCat(id, el) {
    document.querySelectorAll('.cat-item').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    categorieActive = id;
    appliquerFiltreEtTri();
}

function appliquerFiltreEtTri() {
    let liste = categorieActive === 'tous' ? [...tousLesGateaux] : tousLesGateaux.filter(g => g.id_categorie == categorieActive);
    const tri = document.getElementById('sortSelect').value;
    if (tri === 'prix-asc') liste.sort((a,b) => a.prix - b.prix);
    else if (tri === 'prix-desc') liste.sort((a,b) => b.prix - a.prix);
    else if (tri === 'nom') liste.sort((a,b) => a.nom.localeCompare(b.nom));
    afficherGateaux(liste);
}

function ajouterAuPanier(id, nom, prix, id_cat) {
    const existant = panier.find(a => a.id === id);
    if (existant) { existant.quantite++; }
    else { panier.push({id, nom, prix: parseFloat(prix), quantite: 1, img: getImage(nom, id_cat)}); }

    // Animation bouton
    const btn = document.getElementById('btn-'+id);
    if (btn) {
        btn.classList.add('added');
        btn.innerHTML = '<i class="bi bi-check2"></i> Ajoute !';
        setTimeout(() => {
            btn.classList.remove('added');
            btn.innerHTML = '<i class="bi bi-bag-plus"></i> Ajouter';
        }, 1500);
    }

    majPanier();
    ouvrirPanier();
}

function supprimerDuPanier(id) {
    panier = panier.filter(a => a.id !== id);
    majPanier();
}

function changerQuantite(id, delta) {
    const item = panier.find(a => a.id === id);
    if (!item) return;
    item.quantite += delta;
    if (item.quantite <= 0) panier = panier.filter(a => a.id !== id);
    majPanier();
}

function viderPanier() {
    panier = [];
    majPanier();
}

function calculerTotal() {
    return panier.reduce((t, a) => t + a.prix * a.quantite, 0);
}

function majPanier() {
    const total = calculerTotal();
    const nbArticles = panier.reduce((t, a) => t + a.quantite, 0);

    document.getElementById('cartBadge').textContent = nbArticles;

    const body = document.getElementById('panierBody');
    const totalBar = document.getElementById('panierTotalBar');
    const footer = document.getElementById('panierFooter');

    if (panier.length === 0) {
        body.innerHTML = `<p style="text-align:center;color:#888;padding:30px 0">
            <i class="bi bi-bag-x" style="font-size:3rem;display:block;margin-bottom:10px;color:#ddd"></i>
            Votre panier est vide</p>`;
        totalBar.style.display = 'none';
        footer.style.display = 'none';
        return;
    }

    body.innerHTML = panier.map(a => `
        <div class="panier-item">
            <div class="panier-item-img">
                <img src="${a.img}" style="width:50px;height:50px;border-radius:8px;object-fit:cover"
                     onerror="this.style.display='none';this.parentNode.innerHTML='🎂'">
            </div>
            <div class="panier-item-info">
                <div class="panier-item-name">${a.nom}</div>
                <div class="panier-item-prix">${(a.prix * a.quantite).toFixed(2)} DT</div>
                <div class="panier-qty">
                    <button class="qty-btn" onclick="changerQuantite(${a.id},-1)">−</button>
                    <span style="font-size:0.9rem;font-weight:600">${a.quantite}</span>
                    <button class="qty-btn" onclick="changerQuantite(${a.id},1)">+</button>
                    <button onclick="supprimerDuPanier(${a.id})" style="background:none;border:none;color:#e53e3e;cursor:pointer;font-size:0.8rem;margin-left:8px">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');

    const livraison = total >= 50 ? 0 : 5;
    document.getElementById('sousTotal').textContent = total.toFixed(2) + ' DT';
    document.getElementById('fraisLivraison').textContent = livraison === 0 ? 'Gratuite !' : livraison.toFixed(2) + ' DT';
    document.getElementById('totalFinal').textContent = (total + livraison).toFixed(2) + ' DT';

    totalBar.style.display = 'block';
    footer.style.display = 'block';
}

function ouvrirPanier() {
    document.getElementById('panierModal').classList.add('open');
    document.getElementById('panierOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function fermerPanier() {
    document.getElementById('panierModal').classList.remove('open');
    document.getElementById('panierOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

function validerNom() {
    const val = document.getElementById('nomClient').value;
    const msg = document.getElementById('msg-nom');
    if (val.trim().length < 2) { msg.textContent = 'Minimum 2 caracteres'; msg.style.color='red'; return false; }
    msg.textContent = 'Valide'; msg.style.color='green'; return true;
}

function validerEmail() {
    const val = document.getElementById('emailClient').value;
    const msg = document.getElementById('msg-email');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) { msg.textContent = 'Email invalide'; msg.style.color='red'; return false; }
    msg.textContent = 'Valide'; msg.style.color='green'; return true;
}

function passerCommande() {
    if (!validerNom() || !validerEmail()) return;
    if (panier.length === 0) { alert('Panier vide !'); return; }
    const livraison = calculerTotal() >= 50 ? 0 : 5;
    const formData = new FormData();
    formData.append('nom_client', document.getElementById('nomClient').value);
    formData.append('email', document.getElementById('emailClient').value);
    formData.append('total', calculerTotal() + livraison);
    fetch('api/add_commande.php', {method:'POST', body:formData})
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                fermerPanier();
                alert('Commande confirmee ! Merci ' + document.getElementById('nomClient').value + '\nVous recevrez une confirmation par email.');
                panier = [];
                majPanier();
                document.getElementById('nomClient').value = '';
                document.getElementById('emailClient').value = '';
                document.getElementById('msg-nom').textContent = '';
                document.getElementById('msg-email').textContent = '';
            }
        });
}

document.addEventListener('DOMContentLoaded', chargerGateaux);
</script>
</body>
</html>