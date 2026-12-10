<?php
require_once __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;
$error = '';
$livre = null;

if (!$id) {
    header('Location: livres.php');
    exit;
}

// Récupération des infos du livre
try {
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch();

    if (!$livre) {
        header('Location: livres.php');
        exit;
    }
} catch (PDOException $e) {
    $error = "Erreur de chargement : " . $e->getMessage();
}

// Traitement de la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre          = trim($_POST['titre'] ?? '');
    $auteur         = trim($_POST['auteur'] ?? '');
    $editeur        = trim($_POST['editeur'] ?? '');
    $exemplaires    = (int)($_POST['exemplaires'] ?? 1);
    $description    = trim($_POST['description'] ?? '');

    if (!empty($titre) && !empty($auteur)) {
        try {
            // Requête adaptée pour mettre à jour tous les champs envoyés
            $stmt = $pdo->prepare("UPDATE livres SET titre = ?, auteur = ?, editeur = ?, exemplaires = ?, description = ? WHERE id = ?");
            $stmt->execute([$titre, $auteur, $editeur, $exemplaires, $description, $id]);
            
            header('Location: livres.php');
            exit;
        } catch (PDOException $e) {
            // Si certaines colonnes n'existent pas encore dans la BDD, requete de repli basique
            try {
                $stmt = $pdo->prepare("UPDATE livres SET titre = ?, auteur = ? WHERE id = ?");
                $stmt->execute([$titre, $auteur, $id]);
                header('Location: livres.php');
                exit;
            } catch (PDOException $ex) {
                $error = "Erreur lors de la modification : " . $ex->getMessage();
            }
        }
    } else {
        $error = "Veuillez remplir au moins le titre et l'auteur.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIBLIOSPACE - Modifier un livre</title>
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
      <h1 class="admin-title">Modifier le livre #<?= htmlspecialchars($livre['id'] ?? $id) ?></h1>
    </header>

    <?php if (!empty($error)): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="titre">Titre du livre</label>
        <input type="text" id="titre" name="titre" class="form-control" value="<?= htmlspecialchars($livre['titre'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="auteur">Auteur</label>
        <input type="text" id="auteur" name="auteur" class="form-control" value="<?= htmlspecialchars($livre['auteur'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="editeur">Maison d'édition</label>
        <input type="text" id="editeur" name="editeur" class="form-control" value="<?= htmlspecialchars($livre['editeur'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="exemplaires">Nombre d'exemplaires</label>
        <input type="number" id="exemplaires" name="exemplaires" class="form-control" min="1" value="<?= htmlspecialchars($livre['exemplaires'] ?? 1) ?>">
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($livre['description'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn-submit"><i class="fa-solid fa-pen"></i> Enregistrer les modifications</button>
    </form>
  </div>

  <script src="../assets/js/script.js"></script>
</body>
</html>