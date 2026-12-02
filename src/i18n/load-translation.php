<?php
//Fichier load-translation reçoit une langue et charge le fichier correspondant
function loadTranslation(string $lang): array {
    if (!in_array($lang, ALLOWED_LANGS, true)) {
        $lang = DEFAULT_LANG;
    }

    $lang_file = __DIR__ . "/translations/{$lang}.php";
    // Utilisation de la langue par défaut si la langue/le fichier n'existe pas
    if (!file_exists($lang_file)) {
        $lang_file = __DIR__ . "/translations/fr.php";
    }
    //require car on veut récupérer le tableau de traductions à chaque chargement
    return require $lang_file;
}
