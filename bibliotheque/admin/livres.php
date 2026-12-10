<?php
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM livres ORDER BY id ASC");
    $livres = $stmt->fetchAll();
} catch (PDOException $e) {
    $livres = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Administration</title>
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

    .admin-card {
      background-color: #151b23 !important;
      max-width: 1000px;
      width: 100%;
    }
  </style>
</head>
<body>

  <div class="admin-card">
    <!-- En-tête -->
    <header class="admin-header">
      <h1 class="admin-title">
        <i class="fa-solid fa-shield-halved"></i>
        Administration
      </h1>
      <a href="../logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
    </header>

    <main>
      <!-- Top bar -->
      <div class="admin-top-bar">
        <h2>Gestion des livres</h2>
        <a href="ajouter.php" class="btn-add">
          <i class="fa-solid fa-plus"></i> Ajouter un livre
        </a>
      </div>

      <!-- Recherche -->
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="adminSearch" placeholder="Rechercher par titre ou auteur..." class="admin-input-search">
      </div>

      <!-- Tableau HTML -->
      <div class="table-responsive">
        <table class="custom-table">
          <thead>
            <tr>
              <th style="width: 80px;">ID</th>
              <th>Titre</th>
              <th>Auteur</th>
              <th class="th-actions" style="width: 200px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($livres)): ?>
              <tr>
                <td><span class="badge-id">#1</span></td>
                <td class="book-title">Le Petit Prince</td>
                <td class="book-author">Antoine de Saint-Exupéry</td>
                <td class="action-cell">
                  <a href="modifier.php?id=1" class="btn-action edit"><i class="fa-solid fa-pen"></i> Modifier</a>
                  <a href="supprimer.php?id=1" class="btn-action delete" onclick="return confirm('Supprimer ce livre ?')"><i class="fa-solid fa-trash"></i> Supprimer</a>
                </td>
              </tr>
              <tr>
                <td><span class="badge-id">#2</span></td>
                <td class="book-title">L'Aventure ambiguë</td>
                <td class="book-author">Cheikh Hamidou Kane</td>
                <td class="action-cell">
                  <a href="modifier.php?id=2" class="btn-action edit"><i class="fa-solid fa-pen"></i> Modifier</a>
                  <a href="supprimer.php?id=2" class="btn-action delete" onclick="return confirm('Supprimer ce livre ?')"><i class="fa-solid fa-trash"></i> Supprimer</a>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($livres as $livre): ?>
                <tr>
                  <td><span class="badge-id">#<?= htmlspecialchars($livre['id']) ?></span></td>
                  <td class="book-title"><?= htmlspecialchars($livre['titre']) ?></td>
                  <td class="book-author"><?= htmlspecialchars($livre['auteur']) ?></td>
                  <td class="action-cell">
                    <a href="modifier.php?id=<?= htmlspecialchars($livre['id']) ?>" class="btn-action edit"><i class="fa-solid fa-pen"></i> Modifier</a>
                    <a href="supprimer.php?id=<?= htmlspecialchars($livre['id']) ?>" class="btn-action delete" onclick="return confirm('Supprimer ce livre ?')"><i class="fa-solid fa-trash"></i> Supprimer</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <script src="../assets/js/script.js"></script>
</body>
</html>