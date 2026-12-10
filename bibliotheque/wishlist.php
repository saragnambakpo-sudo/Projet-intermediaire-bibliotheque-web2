<?php
session_start();
require_once __DIR__ . '/config/database.php';

$id_lecteur = 1; // Identifiant du lecteur connecté (par défaut 1)
$wishlist = [];
$erreur = null;

try {
    // Jointure entre liste_lecture et livres
    $sql = "SELECT 
                l.id,
                l.titre,
                l.auteur,
                l.maison_edition,
                l.nombre_exemplaire,
                l.description,
                ll.date_emprunt,
                ll.date_retour
            FROM liste_lecture ll
            INNER JOIN livres l ON ll.id_livre = l.id
            WHERE ll.id_lecteur = :id_lecteur
            ORDER BY ll.date_emprunt DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_lecteur' => $id_lecteur]);
    $wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erreur = "Erreur lors de la récupération de votre liste : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Ma liste de lecture</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
</head>
<body>

  <div class="container">
    <!-- En-tête -->
    <header>
      <a href="index.php" class="logo" style="text-decoration: none;">BIBLIOSPACE</a>
      <nav class="nav-links">
          <a href="index.php" >Accueil</a>
          <a href="results.php" >Livres</a>
          <a href="wishlist.php" class="active">Ma liste</a>

          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/livres.php" style="color: #38bdf8;">Administration</a>
          <?php endif; ?>

          <a href="logout.php" style="color: #f85149;">Déconnexion</a>
        </nav>
    </header>

    <main class="details-wrapper">
      <h1 class="page-title">Ma liste de lecture / Emprunts</h1>

      <?php if (!empty($erreur)): ?>
        <p class="error-msg"><?= htmlspecialchars($erreur) ?></p>
      <?php elseif (empty($wishlist)): ?>
        <div style="text-align: center; padding: 40px 0;">
          <p style="font-size: 1.1rem; color: #8b949e;">Votre liste de lecture est actuellement vide.</p>
          <a href="results.php" class="btn-primary" style="text-decoration: none; display: inline-block; margin-top: 15px;">Parcourir le catalogue</a>
        </div>
      <?php else: ?>
        
        <div class="books-grid">
          <?php foreach ($wishlist as $item): ?>
            <article class="book-card card-livre">
              <div class="book-cover">📖</div>
              <h3 class="book-title"><?= htmlspecialchars($item['titre']) ?></h3>
              <p class="book-author" style="font-size:0.9rem; color: #8b949e; margin-bottom: 8px;">
                <strong>Auteur :</strong> <?= htmlspecialchars($item['auteur'] ?? 'Non renseigné') ?>
              </p>
              
              <?php if (!empty($item['date_emprunt'])): ?>
                <p style="font-size:0.8rem; color: #58a6ff;">
                  Emprunté le : <?= date('d/m/Y', strtotime($item['date_emprunt'])) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($item['date_retour'])): ?>
                <p style="font-size:0.8rem; color: #f85149; margin-bottom: 12px;">
                  Retour prévu : <?= date('d/m/Y', strtotime($item['date_retour'])) ?>
                </p>
              <?php endif; ?>

              <div style="display: flex; gap: 8px; flex-direction: column; margin-top: 10px;">
                <a href="details.php?id=<?= $item['id'] ?>" class="book-link" style="text-align: center;">Détails</a>
                <a href="actions/retirer_liste.php?id=<?= $item['id'] ?>" class="btn-primary" style="background-color: #334155; text-decoration: none; text-align: center; font-size: 0.85rem; padding: 6px 12px;">
                  <i class="fa-solid fa-trash"></i> Retirer de la liste
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

      <?php endif; ?>
    </main>

    <footer>
      <p>&copy; <?= date('Y'); ?> BiblioSpace — Tous droits réservés.</p>
    </footer>
  </div>

</body>
</html>