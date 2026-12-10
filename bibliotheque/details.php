<?php
session_start();
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$livre = null;
$erreur = null;
$in_wishlist = false;
$id_lecteur = 1; // ID du lecteur par défaut

if ($id) {
    try {
        // 1. Récupération des informations du livre
        $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $livre = $stmt->fetch();

        if (!$livre) {
            $erreur = "Le livre demandé n'existe pas.";
        } else {
            // 2. Vérification dans la base de données MySQL si le livre est dans la liste
            $check = $pdo->prepare("SELECT COUNT(*) FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
            $check->execute([$id, $id_lecteur]);
            $in_wishlist = ($check->fetchColumn() > 0);
        }
    } catch (PDOException $e) {
        $erreur = "Une erreur est survenue lors du chargement des détails.";
    }
} else {
    $erreur = "Identifiant de livre invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Détails du livre</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body>

  <div class="container">
    <!-- En-tête -->
    <header>
      <a href="index.php" class="logo" style="text-decoration: none;">BIBLIOSPACE</a>
      <nav class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="results.php">Livres</a>
        <a href="wishlist.php">Ma liste</a>
        <a href="admin/livres.php">Administration</a>
      </nav>
    </header>

    <main class="details-wrapper">
      <h1 class="page-title">Détails du livre</h1>

      <?php if (!empty($erreur)): ?>
        <p class="error-msg"><?= htmlspecialchars($erreur) ?></p>
      <?php elseif ($livre): ?>
        
        <!-- Bloc principal : Couverture + Infos -->
        <div class="book-detail-card">
            <div class="book-cover-box">
                <?php if (!empty($livre['image_url']) && file_exists($livre['image_url'])): ?>
                    <img src="<?= htmlspecialchars($livre['image_url']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                <?php else: ?>
                    <i class="fa-solid fa-book icon-book"></i>
                <?php endif; ?>
            </div>

          <div class="book-main-info">
            <h2 class="book-detail-title"><?= htmlspecialchars($livre['titre']) ?></h2>
            <p class="book-meta"><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur'] ?? 'Non renseigné') ?></p>
            <p class="book-meta"><strong>Maison d'édition :</strong> <?= htmlspecialchars($livre['maison_edition'] ?? 'Non renseignée') ?></p>
            <p class="book-meta"><strong>Exemplaires disponibles :</strong> <?= htmlspecialchars($livre['nombre_exemplaire'] ?? '1') ?></p>
          </div>
        </div>

        <!-- Bloc Description -->
        <div class="book-description-section">
          <h3>Description</h3>
          <p><?= nl2br(htmlspecialchars($livre['description'] ?? 'Présentation détaillée du livre et de son contenu.')) ?></p>
        </div>

        <!-- Boutons d'action -->
        <div class="action-section" style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 25px;">
          
          <!-- Bouton Ajouter / Retirer de la liste de lecture -->
          <?php if ($in_wishlist): ?>
            <a href="actions/retirer_liste.php?id=<?= $livre['id'] ?>" class="btn-primary" style="background-color: #334155; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
              <i class="fa-solid fa-check"></i> Dans ma liste (Retirer)
            </a>
          <?php else: ?>
            <a href="actions/ajouter_liste.php?id=<?= $livre['id'] ?>" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
              <i class="fa-solid fa-bookmark"></i> Ajouter à ma liste
            </a>
          <?php endif; ?>

          <!-- Bouton Emprunter le livre -->
          <button id="btnAction" class="btn-pill-white" data-id="<?= $livre['id'] ?>" style="flex: 1; min-width: 200px;">
            Emprunter le livre
          </button>
        </div>

      <?php endif; ?>
    </main>

    <footer>
      <p>&copy; <?= date('Y'); ?> BiblioSpace — Tous droits réservés.</p>
    </footer>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>