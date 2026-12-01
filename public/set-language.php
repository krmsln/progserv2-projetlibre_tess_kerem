<?php
// Fichier qui permet à l'utilisateur de changer de langue
require_once __DIR__ . '/../src/i18n/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lang = $_POST['language'] ?? DEFAULT_LANG;

    if (!in_array($lang, ALLOWED_LANGS, true)) {
        $lang = DEFAULT_LANG;
    }
    // Enregistrer la langue dans un cookie
    // Aide de l'IA pour que le cookie soit accessible sur tout le site
    //"/" signifie que le cookie est accessible sur l'ensemble du site web, 
    //peu importe la page sur laquelle se trouve l'utilisateur.
    setcookie(COOKIE_NAME, $lang, [
        'expires' => time() + COOKIE_LIFETIME,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

header('Location: index.php');
exit;
