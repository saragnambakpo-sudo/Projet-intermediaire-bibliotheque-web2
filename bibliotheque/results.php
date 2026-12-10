<?php
// Inclusion du fichier de connexion PDO
require_once __DIR__ . '/config/database.php';

// Récupération de la recherche envoyée via l'URL (ex: results.php?q=programmation)
$recherche = trim($_GET['q'] ?? '');
$livres = [];
$erreur = null;

try {
    if (!empty($recherche)) {
        // Requête préparée pour rechercher dans le titre ou l'auteur
        $stmt = $pdo->prepare("SELECT * FROM livres WHERE titre LIKE :query OR auteur LIKE :query ORDER BY id DESC");
        $stmt->execute(['query' => '%' . $recherche . '%']);
        $livres = $stmt->fetchAll();
    } else {
        // Si aucun terme n'est saisi, on affiche tous les livres
        $stmt = $pdo->query("SELECT * FROM livres ORDER BY id DESC");
        $livres = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $erreur = "Une erreur est survenue lors de la recherche.";
}

$nb_resultats = count($livres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Résultats de recherche</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body>

  <div class="container">
    <!-- En-tête / Navigation -->
    <header>
      <div class="logo">BIBLIOSPACE</div>
      <nav class="nav-links">
          <a href="index.php" >Accueil</a>
          <a href="results.php" class="active">Livres</a>
          <a href="wishlist.php">Ma liste</a>

          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/livres.php" style="color: #38bdf8;">Administration</a>
          <?php endif; ?>

          <a href="logout.php" style="color: #f85149;">Déconnexion</a>
        </nav>
    </header>

    <main class="results-container">
      <h1>Résultats de recherche</h1>

      <!-- Champ de rappel du terme recherché -->
      <div class="search-query-box">
        Recherche : <strong><?= !empty($recherche) ? htmlspecialchars($recherche) : 'Tous les livres' ?></strong>
      </div>

      <!-- Compteur de résultats -->
      <p class="results-count">
        <?= $nb_resultats ?> <?= $nb_resultats > 1 ? 'livres trouvés' : 'livre trouvé' ?>
      </p>

      <?php if (!empty($erreur)): ?>
        <p class="error-msg"><?= htmlspecialchars($erreur) ?></p>
      <?php elseif (empty($livres)): ?>
        <p class="empty-msg">
          Aucun livre ne correspond à votre recherche "<strong><?= htmlspecialchars($recherche) ?></strong>".
        </p>
      <?php else: ?>
        <!-- Liste verticale des résultats -->
        <div class="results-list">
          <?php foreach ($livres as $livre): ?>
            <a href="details.php?id=<?= $livre['id'] ?>" class="result-card">
              
              <div class="result-card-info">
                <!-- Icône ou Couverture -->
                <div class="result-card-icon">
                  <?php if (!empty($livre['image']) && file_exists($livre['image'])): ?>
                    <img src="<?= htmlspecialchars($livre['image']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                  <?php else: ?>
                    📖
                  <?php endif; ?>
                </div>

                <!-- Infos Livre -->
                <div>
                  <h3 class="result-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                  <p class="result-author"><?= htmlspecialchars($livre['auteur'] ?? 'Auteur inconnu') ?></p>
                </div>
              </div>

              <!-- Flèche de droite -->
              <div class="result-arrow">&#8250;</div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>

    <!-- Pied de page -->
    <footer>
      <p>&copy; <?= date('Y'); ?> BiblioSpace — Tous droits réservés.</p>
    </footer>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>