<?php
require_once __DIR__ . '/../config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre  = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');

    if (!empty($titre) && !empty($auteur)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO livres (titre, auteur) VALUES (?, ?)");
            $stmt->execute([$titre, $auteur]);
            header('Location: livres.php');
            exit;
        } catch (PDOException $e) {
            $error = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Ajouter un livre</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">

  <style>
    html, body {
      background-color: #0b0e14 !important;
      background: #0b0e14 !important;
      margin: 0;
      padding: 0;
    }

    body {
      padding: 40px 20px;
      display: flex;
      justify-content: center;
    }

  </style>
</head>
<body>

  <div class="admin-card">
    <a href="livres.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a>
    
    <header class="admin-header">
      <h1 class="admin-title">Ajouter un livre</h1>
    </header>

    <?php if (!empty($error)): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="titre">Titre du livre</label>
        <input type="text" id="titre" name="titre" class="form-control" placeholder="Entrez le titre..." required>
      </div>

      <div class="form-group">
        <label for="auteur">Auteur</label>
        <input type="text" id="auteur" name="auteur" class="form-control" placeholder="Entrez l'auteur..." required>
      </div>

      <button type="submit" class="btn-submit"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
  </div>

  <script src="../assets/js/script.js"></script>
</body>
</html>