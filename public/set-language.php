<?php
// Fichier qui permet à l'utilisateur de changer de langue
require_once __DIR__ . '/../src/i18n/init.php';

// Changer la langue préférée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer la langue choisie
    $lang = $_POST['language'] ?? DEFAULT_LANG;

    // Enregistrer la langue dans un cookie
    // Aide de l'IA pour que le cookie soit accessible sur tout le site
    //"/" signifie que le cookie est accessible sur l'ensemble du site web, 
    //peu importe la page sur laquelle se trouve l'utilisateur.
    setcookie(COOKIE_NAME,$lang,time() + COOKIE_LIFETIME,"/");

    // Retourner à la page d'accueil
    header('Location: index.php');
    exit;
}
