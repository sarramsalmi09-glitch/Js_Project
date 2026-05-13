<?php
require_once '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT id, password FROM admin WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'], $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: dashboard.php');
        exit();
    }
    $erreur = 'Incorrect !';
}
?>
<html>
<body style="background:#FFF8F0;display:flex;justify-content:center;padding:50px">
<div style="background:white;padding:30px;border-radius:15px;width:400px">
    <h2 style="color:#8B5E3C;text-align:center">🔐 Connexion Admin</h2>
    <?php if(isset($erreur)) echo "<p style='color:red'>$erreur</p>"; ?>
    <form method="POST" action="login.php">
        <p>Nom utilisateur<br>
        <input type="text" name="username" style="width:100%;padding:8px;margin-top:5px"></p>
        <p>Mot de passe<br>
        <input type="password" name="password" style="width:100%;padding:8px;margin-top:5px"></p>
        <input type="submit" value="Se connecter" style="width:100%;padding:12px;background:#F4A7B9;color:white;border:none;border-radius:25px;cursor:pointer;font-size:16px">
    </form>
</div>
</body>
</html>