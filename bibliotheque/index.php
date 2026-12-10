<?php
session_start();

// Si l'utilisateur n'est pas connecté, on le redirige vers la page de bienvenue
if (!isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}
?>

<?php
// Inclusion du fichier de configuration et de connexion PDO ($pdo)
require_once __DIR__ . '/config/database.php';

$livres = [];
$erreur = null;

try {
    // Récupération des 6 derniers livres depuis la base de données
    $stmt = $pdo->query("SELECT * FROM livres ORDER BY id DESC LIMIT 6");
    $livres = $stmt->fetchAll();
} catch (PDOException $e) {
    // Message d'erreur en cas de problème de requête SQL
    $erreur = "Impossible de charger les livres pour le moment.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Accueil</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body>

  <div class="container">
    <!-- En-tête / Navigation -->
    <header>
      <div class="logo">BIBLIOSPACE</div>
        <nav class="nav-links">
          <a href="index.php" class="active">Accueil</a>
          <a href="results.php">Livres</a>
          <a href="wishlist.php">Ma liste</a>

          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/livres.php" style="color: #38bdf8;">Administration</a>
          <?php endif; ?>

          <a href="logout.php" style="color: #f85149;">Déconnexion</a>
        </nav>
    </header>

    <!-- Section Recherche / Banner -->
    <section class="hero">
      <h1>Découvrez votre prochaine lecture</h1>
      <p>Explorez notre collection de livres en ligne.</p>
      
      <form action="results.php" method="GET" class="search-form">
        <input type="text" id="searchInput" name="q" placeholder="Rechercher un livre ou un auteur..." required>
        <button type="submit" class="btn-primary">Rechercher</button>
      </form>
    </section>

    <!-- Section Livres Populaires -->
    <main>
      <h2 class="section-title">Livres populaires</h2>

      <?php if (!empty($erreur)): ?>
        <p style="color: #ff6b6b; text-align: center; padding: 20px;"><?= htmlspecialchars($erreur) ?></p>
      <?php elseif (empty($livres)): ?>
        <p style="text-align: center; color: var(--text-muted); padding: 20px;">Aucun livre disponible pour le moment.</p>
      <?php else: ?>
        <div class="books-grid">
          <?php foreach ($livres as $livre): ?>
            <article class="book-card card-livre" 
                     data-title="<?= htmlspecialchars(mb_strtolower($livre['titre'] ?? '')) ?>" 
                     data-author="<?= htmlspecialchars(mb_strtolower($livre['auteur'] ?? '')) ?>">
              <div class="book-cover">
                  <?php if (!empty($livre['image']) && file_exists($livre['image'])): ?>
                      <img src="<?= htmlspecialchars($livre['image']) ?>" alt="<?= htmlspecialchars($livre['titre']) ?>">
                  <?php else: ?>
                      <i class="fa-solid fa-book icon-book"></i>
                  <?php endif; ?>
              </div>            
              <h3 class="book-title"><?= htmlspecialchars($livre['titre']) ?></h3>
              <?php if (!empty($livre['auteur'])): ?>
                <p class="book-author" style="font-size:0.9rem; color:var(--text-muted);"><?= htmlspecialchars($livre['auteur']) ?></p>
              <?php endif; ?>
              <a href="details.php?id=<?= $livre['id'] ?>" class="book-link">Voir détails →</a>
            </article>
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