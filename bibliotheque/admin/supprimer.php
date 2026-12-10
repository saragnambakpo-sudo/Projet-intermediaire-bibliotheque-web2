<?php
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$confirm = isset($_GET['confirm']) && $_GET['confirm'] === '1';

if (!$id || $id <= 0) {
    header('Location: livres.php');
    exit;
}

// 1. TRAITEMENT DE LA SUPPRESSION (si l'utilisateur a confirmé)
if ($confirm) {
    try {
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // En cas d'erreur SQL, on redirige quand même vers le tableau de bord
    }
    header('Location: livres.php');
    exit;
}

// 2. RÉCUPÉRATION DES INFOS DU LIVRE POUR AFFICHAGE
try {
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch();

    if (!$livre) {
        header('Location: livres.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: livres.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Confirmer la suppression</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    html, body {
      background-color: #0b0e14 !important;
      background: #0b0e14 !important;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: system-ui, -apple-system, sans-serif;
    }


  </style>
</head>
<body>

  <div class="delete-card">
    <div class="icon-box">
      <i class="fa-solid fa-triangle-exclamation"></i>
    </div>

    <h2 class="delete-title">Supprimer le livre ?</h2>
    
    <p class="delete-message">
      Êtes-vous sûr de vouloir supprimer cet ouvrage de la base de données ? Cette action est irréversible.
    </p>

    <div class="book-info">
      <strong><?= htmlspecialchars($livre['titre'] ?? 'Livre #' . $id) ?></strong>
      <?php if (!empty($livre['auteur'])): ?>
        <br><span style="color: #8b949e;">par <?= htmlspecialchars($livre['auteur']) ?></span>
      <?php endif; ?>
    </div>

    <div class="actions">
      <a href="livres.php" class="btn btn-cancel">
        <i class="fa-solid fa-xmark"></i> Annuler
      </a>
      <a href="supprimer.php?id=<?= $id ?>&confirm=1" class="btn btn-confirm">
        <i class="fa-solid fa-trash"></i> Confirmer la suppression
      </a>
    </div>
  </div>

</body>
</html>