<?php


$path = $_SERVER['REQUEST_URI'];
$cleanPath = preg_replace('/\?.*/', '', $path);

include './templates/header.php';

// // Vérifier d'abord si c'est une route dynamique
if (preg_match('#/new-user-details/([^/]+)/?$#', $cleanPath, $m)) {
    $month = $m[1];
    include './templates/new-user-details.php';
    exit;
}

// $id = $m[1];

echo $cleanPath;



switch ($cleanPath) {
    case '/':
        include './templates/home.php';
        break;
    default:
        echo 'Page introuvable - 505 ';
        break;
}
