<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$id_livre = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id_lecteur = 1; // ID du lecteur par défaut / connecté

if ($id_livre) {
    try {
        // 1. Vérifier si le lecteur existe, sinon le créer
        $checkLecteur = $pdo->prepare("SELECT COUNT(*) FROM lecteurs WHERE id = ?");
        $checkLecteur->execute([$id_lecteur]);
        if ($checkLecteur->fetchColumn() == 0) {
            $pdo->prepare("INSERT INTO lecteurs (id, nom, prenom, email) VALUES (?, 'GNAMBAKPO', 'Sara', 'sara@example.com')")
                ->execute([$id_lecteur]);
        }

        // 2. Vérifier si le livre est déjà dans la liste du lecteur
        $check = $pdo->prepare("SELECT COUNT(*) FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
        $check->execute([$id_livre, $id_lecteur]);

        if ($check->fetchColumn() == 0) {
            // 3. Insertion respectant les colonnes exigées (id_livre, id_lecteur, date_emprunt, date_retour)
            // On calcule une date par défaut (ex: +14 jours) pour valider la contrainte NOT NULL de date_retour
            $date_emprunt = date('Y-m-d');
            $date_retour = date('Y-m-d', strtotime('+14 days'));

            $sql = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_livre, $id_lecteur, $date_emprunt, $date_retour]);
        }

        header('Location: ../wishlist.php');
        exit;

    } catch (PDOException $e) {
        die("<div style='color:red; font-family:sans-serif; padding:20px;'>
            <h2>Erreur SQL :</h2>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <p><a href='../details.php?id=" . $id_livre . "'>&larr; Retourner</a></p>
        </div>");
    }
} else {
    header('Location: ../results.php');
    exit;
}