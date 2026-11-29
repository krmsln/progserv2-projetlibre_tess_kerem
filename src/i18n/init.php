<?php
// Fichier qui permet de gérer la langue et le cookie

// Inclusion de l'utilitaire de chargement des traductions
require_once __DIR__ . '/load-translation.php';

// Constantes
const COOKIE_NAME = 'lang';
const COOKIE_LIFETIME = 30 * 24 * 60 * 60; //2 592 000 secondes = 30 jours
const DEFAULT_LANG = 'fr';


// Récupérer la langue préférée depuis le cookie
$lang = $_COOKIE[COOKIE_NAME] ?? DEFAULT_LANG;

// Charger les traductions
$translations = loadTranslation($lang);
