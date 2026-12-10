<?php
// actions/rechercher.php

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$categorie = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

$params = [];

if (!empty($q)) {
    $params['q'] = $q;
}

if ($categorie > 0) {
    $params['categorie'] = $categorie;
}

if (!empty($params)) {
    header('Location: ../results.php?' . http_build_query($params));
    exit;
}

header('Location: ../index.php');
exit;