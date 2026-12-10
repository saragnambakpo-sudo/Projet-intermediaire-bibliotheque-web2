<?php
// actions/modifier_livre.php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $categorie_id = !empty($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;
    $description = trim($_POST['description'] ?? '');
    $annee_publication = !empty($_POST['annee_publication']) ? (int)$_POST['annee_publication'] : null;
    $nombre_exemplaires = isset($_POST['nombre_exemplaires']) ? (int)$_POST['nombre_exemplaires'] : 1;

    if ($id > 0 && !empty($titre)) {
        try {
            // Récupération de l'image actuelle
            $stmt = $pdo->prepare("SELECT image_url FROM livres WHERE id = ?");
            $stmt->execute([$id]);
            $livre = $stmt->fetch();
            $image_url = $livre['image_url'] ?? 'assets/images/default.jpg';

            // Si une nouvelle image est téléversée
            if (isset($_FILES['couverture']) && $_FILES['couverture']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['couverture']['tmp_name'];
                $fileName = $_FILES['couverture']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                    $uploadFileDir = __DIR__ . '/../assets/images/';
                    
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }

                    if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
                        $image_url = 'assets/images/' . $newFileName;
                    }
                }
            }

            // Mise à jour de la base de données
            $stmt = $pdo->prepare("
                UPDATE livres 
                SET titre = ?, auteur = ?, isbn = ?, categorie_id = ?, description = ?, annee_publication = ?, nombre_exemplaires = ?, image_url = ? 
                WHERE id = ?
            ");
            $stmt->execute([
                $titre,
                $auteur,
                $isbn,
                $categorie_id,
                $description,
                $annee_publication,
                $nombre_exemplaires,
                $image_url,
                $id
            ]);
        } catch (PDOException $e) {
            // Erreur
        }
    }
}

header('Location: ../admin/livres.php');
exit;