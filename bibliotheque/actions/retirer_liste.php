<?php
require_once __DIR__ . '/../config/database.php';

$id_livre = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id_lecteur = 1; // ID du lecteur par défaut / connecté

if ($id_livre) {
    try {
        $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
        $stmt->execute([$id_livre, $id_lecteur]);
    } catch (PDOException $e) {
        // Gestion d'erreur silencieuse
    }
}

header('Location: ../wishlist.php');
exit;