<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact - Sweet Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-sweet">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="index.php">🎂 Sweet Cake Shop</a>
        <div class="d-flex gap-3 ms-auto">
            <a href="index.php" class="nav-link text-white">Catalogue</a>
            <a href="contact.php" class="nav-link text-white">Contact</a>
            <a href="admin/login.php" class="nav-link text-white">Admin</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 style="color:#8B5E3C">✉️ Contactez-nous</h3>
                <p class="text-muted">Une question ? Écrivez-nous !</p>

                <div id="msg-succes" style="display:none" class="alert alert-success">
                    ✅ Message envoyé avec succès !
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" id="nom" class="form-control" 
                           placeholder="Votre nom" oninput="validerNomContact()">
                    <small id="msg-nom" style="font-size:0.82rem"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" 
                           placeholder="Votre email" oninput="validerEmailContact()">
                    <small id="msg-email" style="font-size:0.82rem"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea id="message" class="form-control" rows="5" 
                              placeholder="Votre message..." oninput="validerMessageContact()"></textarea>
                    <small id="msg-message" style="font-size:0.82rem"></small>
                </div>

                <button class="btn btn-pink w-100" onclick="envoyerMessage()">
                    📨 Envoyer le message
                </button>
            </div>
        </div>
    </div>
</div>

<footer style="background:#8B5E3C; color:white; text-align:center; padding:20px; margin-top:40px;">
    <p>© 2025 Sweet Cake Shop — Fait avec ❤️</p>
</footer>

<script>
function validerNomContact() {
    const val = document.getElementById('nom').value;
    const msg = document.getElementById('msg-nom');
    if (val.trim().length < 2) {
        msg.textContent = '❌ Minimum 2 caractères';
        msg.style.color = 'red';
        return false;
    }
    msg.textContent = '✓ Valide';
    msg.style.color = 'green';
    return true;
}

function validerEmailContact() {
    const val = document.getElementById('email').value;
    const msg = document.getElementById('msg-email');
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regex.test(val)) {
        msg.textContent = '❌ Format invalide (ex: nom@email.com)';
        msg.style.color = 'red';
        return false;
    }
    msg.textContent = '✓ Valide';
    msg.style.color = 'green';
    return true;
}

function validerMessageContact() {
    const val = document.getElementById('message').value;
    const msg = document.getElementById('msg-message');
    if (val.trim().length === 0) {
        msg.textContent = '❌ Le message ne peut pas être vide';
        msg.style.color = 'red';
        return false;
    }
    msg.textContent = '✓ Valide';
    msg.style.color = 'green';
    return true;
}

function envoyerMessage() {
    if (!validerNomContact() || !validerEmailContact() || !validerMessageContact()) return;

    const formData = new FormData();
    formData.append('nom', document.getElementById('nom').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('message', document.getElementById('message').value);

    fetch('api/add_message.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('msg-succes').style.display = 'block';
                document.getElementById('nom').value = '';
                document.getElementById('email').value = '';
                document.getElementById('message').value = '';
            }
        });
}
</script>
</body>
</html>