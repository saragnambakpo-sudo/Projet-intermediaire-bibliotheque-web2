<?php
session_start();

// Si l'utilisateur est déjà connecté, redirection vers la page appropriée
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header('Location: admin/livres.php');
    } else {
        header('Location: index.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Bienvenue</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #0f172a;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      color: #f8fafc;
      padding: 20px;
    }

    .welcome-card {
      background-color: #1e293b;
      border: 1px solid #334155;
      border-radius: 16px;
      padding: 48px 36px;
      width: 100%;
      max-width: 460px;
      text-align: center;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
    }

    .brand-logo {
      font-size: 2.2rem;
      font-weight: 800;
      letter-spacing: 1px;
      color: #ffffff;
      margin-bottom: 12px;
    }

    .welcome-title {
      font-size: 1rem;
      color: #94a3b8;
      line-height: 1.6;
      margin-bottom: 32px;
    }

    .btn-container {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .btn-welcome {
      display: block;
      width: 100%;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 0.95rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-login {
      background-color: #6366f1;
      color: #ffffff;
      border: 1px solid #6366f1;
    }

    .btn-login:hover {
      background-color: #4f46e5;
      border-color: #4f46e5;
    }

    .btn-register {
      background-color: #0f172a;
      color: #e2e8f0;
      border: 1px solid #334155;
    }

    .btn-register:hover {
      background-color: #1e293b;
      border-color: #475569;
      color: #ffffff;
    }

    .footer-text {
      margin-top: 32px;
      font-size: 0.8rem;
      color: #64748b;
    }
  </style>
</head>
<body>

  <div class="welcome-card">
    <h1 class="brand-logo">BIBLIOSPACE</h1>
    <p class="welcome-title">Bienvenue sur votre plateforme de gestion et de consultation de livres en ligne.</p>

    <div class="btn-container">
      <a href="login.php" class="btn-welcome btn-login">Se connecter</a>
      <a href="register.php" class="btn-welcome btn-register">S'inscrire</a>
    </div>

    <p class="footer-text">© 2026 BiblioSpace — Tous droits réservés.</p>
  </div>

</body>
</html>