<?php
session_start();
require_once __DIR__ . '/config/database.php'; // Ajustez selon votre fichier de connexion (ex: db.php)

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password)) {
        try {
            // Vérification si l'email existe déjà
            $check = $pdo->prepare("SELECT id FROM lecteurs WHERE email = ?");
            $check->execute([$email]);
            
            if ($check->fetch()) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                // Insertion du nouvel utilisateur
                $stmt = $pdo->prepare("INSERT INTO lecteurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'lecteur')");
                $stmt->execute([$nom, $prenom, $email, $password]);

                $succes = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>BIBLIOSPACE - Inscription</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; background: #0d1117; color: #fff; }
    .card { background: #161b22; border: 1px solid #30363d; border-radius: 12px; padding: 30px; width: 100%; max-width: 400px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; color: #8b949e; font-size: 0.9rem; }
    .form-group input { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #30363d; background: #0d1117; color: #fff; box-sizing: border-box; }
    .btn-submit { width: 100%; padding: 12px; border: none; border-radius: 6px; background: #238636; color: #fff; font-weight: bold; cursor: pointer; margin-top: 10px; }
    .link { display: block; text-align: center; margin-top: 15px; color: #58a6ff; text-decoration: none; font-size: 0.9rem; }
  </style>
</head>
<body>
  <div class="card">
    <h2 style="text-align: center; margin-top: 0;">Inscription</h2>
    
    <?php if ($erreur): ?>
      <p style="color: #f85149; text-align: center; font-size: 0.85rem;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
      <p style="color: #3fb950; text-align: center; font-size: 0.85rem;"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" required placeholder="Votre nom">
      </div>
      <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" required placeholder="Votre prénom">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required placeholder="exemple@mail.com">
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn-submit">Créer mon compte</button>
    </form>

    <a href="login.php" class="link">Déjà inscrit ? Connectez-vous</a>
  </div>
</body>
</html>