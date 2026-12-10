<?php
// actions/supprimer_livre.php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id && $id > 0) {
    try {
        // 1. Supprimer d'abord les entrées associées dans liste_lecture pour éviter l'erreur de clé étrangère
        $stmtList = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = ?");
        $stmtList->execute([$id]);

        // 2. Supprimer définitivement le livre de la table livres
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Log de l'erreur si nécessaire
    }
}

header('Location: ../admin/livres.php');
exit;