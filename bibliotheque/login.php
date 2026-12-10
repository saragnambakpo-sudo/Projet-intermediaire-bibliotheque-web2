<?php
// Activation de l'affichage des erreurs pour détecter le moindre souci
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$db_path = __DIR__ . '/config/database.php';
if (!file_exists($db_path)) {
    die("Erreur : Le fichier de configuration $db_path est introuvable.");
}
require_once $db_path;

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        try {
            // 1. Chercher l'utilisateur dans la table lecteurs
            $stmt = $pdo->prepare("SELECT * FROM lecteurs WHERE LOWER(email) = LOWER(?)");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Détection de la colonne mot de passe
                $mdp_bdd = $user['mot_de_passe'] ?? $user['password'] ?? null;

                if ($mdp_bdd === null) {
                    $erreur = "Erreur : La colonne 'mot_de_passe' n'existe pas dans la table lecteurs.";
                } elseif ($password === $mdp_bdd || password_verify($password, $mdp_bdd)) {
                    // Connexion réussie : enregistrement en session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['prenom'] . ' ' . $user['nom'];
                    $_SESSION['user_role'] = strtolower($user['role'] ?? 'lecteur');

                    if ($_SESSION['user_role'] === 'admin') {
                        header('Location: admin/livres.php');
                    } else {
                        header('Location: index.php');
                    }
                    exit;
                } else {
                    $erreur = "Mot de passe incorrect.";
                }
            } else {
                $erreur = "Aucun utilisateur trouvé avec cet email.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur de base de données : " . $e->getMessage();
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Connexion</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background: #0f172a; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; font-family: sans-serif; margin: 0; }
    .login-box { background: #1e293b; padding: 30px; border-radius: 12px; width: 100%; max-width: 400px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
    .form-group { margin-bottom: 15px; text-align: left; }
    .form-group label { display: block; margin-bottom: 5px; color: #94a3b8; font-size: 0.9rem; }
    .form-group input { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #334155; background: #0f172a; color: #fff; box-sizing: border-box; outline: none; }
    .btn { width: 100%; padding: 10px; background: #6366f1; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
    .btn:hover { background: #4f46e5; }
    .alert { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #fca5a5; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; }
  </style>
</head>
<body>

  <div class="login-box">
    <h2 style="margin-top: 0;">BIBLIOSPACE</h2>
    <p style="color: #94a3b8; margin-bottom: 20px;">Connectez-vous à votre compte</p>

    <?php if (!empty($erreur)): ?>
      <div class="alert"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="admin@bibliospace.com" required>
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn">Se connecter</button>
    </form>
  </div>

</body>
</html>