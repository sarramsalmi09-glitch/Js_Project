let tousLesGateaux = [];
let panier = [];

function chargerGateaux() {
    fetch('api/get_gateaux.php')
        .then(r => r.json())
        .then(data => { tousLesGateaux = data; afficherGateaux(data); });
}

function chargerCategories() {
    fetch('api/get_categories.php')
        .then(r => r.json())
        .then(cats => {
            const select = document.getElementById('selectCategorie');
            cats.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.nom;
                select.appendChild(opt);
            });
        });
}

function afficherGateaux(liste) {
    const div = document.getElementById('catalogue');
    if (liste.length === 0) {
        div.innerHTML = '<p class="text-muted text-center">Aucun gateau trouve.</p>';
        return;
    }
    div.innerHTML = liste.map(g => `
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:15px">
                <div class="card-body">
                    <span class="badge mb-2" style="background:#F4A7B9;color:white">${g.categorie || 'Sans categorie'}</span>
                    <h5 class="card-title" style="color:#8B5E3C">${g.nom}</h5>
                    <p class="card-text text-muted">${g.description || ''}</p>
                    <p class="fw-bold fs-5" style="color:#8B5E3C">${parseFloat(g.prix).toFixed(2)} DT</p>
                    <button class="btn w-100" style="background:#F4A7B9;color:white;border-radius:25px"
                            onclick="ajouterAuPanier(${g.id}, '${g.nom}', ${g.prix})">
                        Ajouter au panier
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function filtrerParCategorie() {
    const valeur = document.getElementById('selectCategorie').value;
    if (valeur === 'tous') {
        afficherGateaux(tousLesGateaux);
    } else {
        const filtres = tousLesGateaux.filter(g => g.id_categorie == valeur);
        afficherGateaux(filtres);
    }
}

function ajouterAuPanier(id, nom, prix) {
    const existant = panier.find(a => a.id === id);
    if (existant) {
        existant.quantite++;
    } else {
        panier.push({ id: id, nom: nom, prix: parseFloat(prix), quantite: 1 });
    }
    afficherPanier();
}

function calculerTotal() {
    return panier.reduce((total, article) => total + (article.prix * article.quantite), 0);
}

function afficherPanier() {
    const div = document.getElementById('listePanier');
    const totalEl = document.getElementById('totalPanier');
    if (panier.length === 0) {
        div.innerHTML = '<li class="list-group-item text-muted">Panier vide</li>';
        totalEl.textContent = '0.00 DT';
        return;
    }
    div.innerHTML = panier.map(a => `
        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
            <div>
                <strong>${a.nom}</strong>
                <br><small class="text-muted">x${a.quantite} x ${a.prix.toFixed(2)} DT</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge" style="background:#F4A7B9">${(a.prix * a.quantite).toFixed(2)} DT</span>
                <button onclick="supprimerDuPanier(${a.id})" class="btn btn-sm btn-outline-danger" style="border-radius:50%;width:25px;height:25px;padding:0;font-size:12px">x</button>
            </div>
        </li>
    `).join('');
    totalEl.textContent = calculerTotal().toFixed(2) + ' DT';
}

function supprimerDuPanier(id) {
    panier = panier.filter(a => a.id !== id);
    afficherPanier();
}

function passerCommande() {
    const nom   = document.getElementById('nomClient').value;
    const email = document.getElementById('emailClient').value;
    if (!validerNom() || !validerEmail()) return;
    if (panier.length === 0) { alert('Votre panier est vide !'); return; }
    const formData = new FormData();
    formData.append('nom_client', nom);
    formData.append('email', email);
    formData.append('total', calculerTotal());
    fetch('api/add_commande.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('Commande passee ! Merci ' + nom);
                panier = [];
                afficherPanier();
                document.getElementById('nomClient').value = '';
                document.getElementById('emailClient').value = '';
                document.getElementById('msg-nom').textContent = '';
                document.getElementById('msg-email').textContent = '';
            }
        });
}

function validerNom() {
    const val = document.getElementById('nomClient').value;
    const msg = document.getElementById('msg-nom');
    if (val.trim().length < 2) { msg.textContent = 'Minimum 2 caracteres'; msg.style.color = 'red'; return false; }
    msg.textContent = 'Valide'; msg.style.color = 'green'; return true;
}

function validerEmail() {
    const val = document.getElementById('emailClient').value;
    const msg = document.getElementById('msg-email');
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regex.test(val)) { msg.textContent = 'Format invalide (ex: nom@email.com)'; msg.style.color = 'red'; return false; }
    msg.textContent = 'Valide'; msg.style.color = 'green'; return true;
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('catalogue')) {
        chargerGateaux();
        chargerCategories();
    }
});