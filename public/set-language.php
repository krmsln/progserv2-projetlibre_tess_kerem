<?php
// Fichier qui permet à l'utilisateur de changer de langue
require_once __DIR__ . '/../src/i18n/init.php';

// Changer la langue préférée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer la langue choisie
    $lang = $_POST['language'] ?? DEFAULT_LANG;

    if (!in_array($lang, ALLOWED_LANGS, true)) {
        $lang = DEFAULT_LANG;
    }

    // Enregistrer la langue dans un cookie
    // Aide de l'IA pour que le cookie soit accessible sur tout le site
    //Le / (path) indique que le cookie est valable pour l'ensemble du site, 
    //indépendamment de la page ou du dossier dans lequel se trouve l'utilisateur. [Tess]
    setcookie(COOKIE_NAME, $lang, [
        'expires' => time() + COOKIE_LIFETIME,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Retourner à la page d'accueil
    header('Location: index.php');
    exit;
}

