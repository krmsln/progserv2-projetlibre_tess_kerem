# Utilisation d'outils d'intelligence artificielle

### Mot de passe administrateur – dossier `db`, fichier `script.sql`
**Auteur :** Kerem Saylan

J'ai demandé à l'IA de générer la chaîne hachée du mot de passe (`password`) avec l'algorithme BCRYPT pour le compte de test. Le cahier des charges exigeant un stockage sécurisé, cela me permet d'avoir un compte prêt à l'emploi dès l'initialisation de la base, en attendant de développer la logique de hachage `password_hash()` moi-même en PHP.

J'ai revu, compris et validé chaque ligne du code généré pour m'assurer qu'il reflète exactement nos règles métier.

---



### Sécurisation et destruction de session – dossier `src`, fichier `SessionManager.php`
**Auteur :** Kerem Saylan

J'ai demandé à l'IA de m'aider sur deux aspects précis de la sécurité des sessions PHP : la régénération de l'identifiant lors de la connexion (`session_regenerate_id(true)`) pour éviter les failles d'ID fixe, ainsi que la suppression complète des cookies de session (`session_get_cookie_params()` et `setcookie()`) lors de la déconnexion.

Cela me permet de garantir une authentification sécurisée et une fermeture de session propre, tant côté serveur que dans le navigateur.

J'ai revu, compris et validé chaque ligne du code généré pour m'assurer qu'il reflète exactement nos règles métier.

---



### Méthode `getUpcomingTasks()` – dossier `src`, fichier `DashboardManager.php`
**Auteur :** Tess Triponez

- J'ai utilisé l'IA pour m'aider à comprendre et à implémenter la requête SQL présente dans la méthode `getUpcomingTasks()`. Cette méthode permet de récupérer les tâches dont la date d'échéance se situe dans les sept prochains jours.

- Grâce à cette aide, j'ai notamment appris à utiliser les fonctions et opérateurs SQL suivants :

  - `CURDATE()` : permet de récupérer la date actuelle.
  - `DATE_ADD()` : permet d'ajouter un intervalle de temps à une date, dans mon cas, sept jours à la date actuelle.
  - `BETWEEN` : permet de sélectionner les tâches dont la date d'échéance se situe entre deux dates, bornes incluses.

J'ai pris le temps de comprendre le fonctionnement de ces éléments afin de pouvoir expliquer la requête SQL et son intégration dans le projet.

---



### Données de test – dossier `db`, fichier `test_data.sql`
**Auteur :** Tess Triponez

J'ai utilisé l'IA pour m'aider à générer une partie des données de test destinées à peupler la base de données, notamment des prénoms, des adresses e-mail, des tâches et des projets.

J'ai utilisé l'IA afin de gagner du temps lors de la création de ces données fictives et de disposer d'un jeu de données suffisamment varié pour tester le fonctionnement de l'application.

Les données n'ont toutefois pas été entièrement générées par l'IA. J'ai également créé et adapté certaines données moi-même avant de les intégrer dans le fichier `test_data.sql`.

---



### Fonction `setcookie()` – dossier `public`, fichier `set-language.php`
**Auteur :** Tess Triponez

J'ai utilisé l'IA pour m'aider à rendre le cookie de langue accessible sur l'ensemble des pages du site. Je souhaitais que la langue choisie par l'utilisateur soit conservée lorsqu'il navigue d'une page à une autre.

Pour résoudre ce problème, ChatGPT m'a expliqué comment utiliser le quatrième paramètre de la fonction `setcookie()`, qui correspond au chemin (`path`) pour lequel le cookie est accessible.

J'ai ainsi appris que le caractère `/` permet de rendre le cookie accessible depuis l'ensemble du site web, indépendamment de la page ou du dossier dans lequel se trouve l'utilisateur.

Voici la partie concernée dans mon code :

```php
setcookie(COOKIE_NAME, $lang, time() + COOKIE_LIFETIME, "/");
```

J'ai également pris le temps de comprendre pourquoi ce paramètre était nécessaire et quelles auraient été les conséquences de son absence.

---



### Mise en place du système de traduction multilingue (i18n)
**Auteurs :** Tess Triponez

La création et l'organisation des dossiers et fichiers nécessaires à la mise en place du système de traduction ont été réalisées par nos soins, en nous appuyant sur l'exemple « Gestion des langues à l'aide des cookies », disponible sur le dépôt GitHub du cours ProgServ2.

Cet exemple nous a servi de référence pour mettre en place l'organisation suivante :
- Le dossier `i18n`.
- Le dossier `translations`.
- Les fichiers `en.php`, `fr.php`, `init.php`, `load-translation.php` et `set-language.php`.

La traduction des composants présents dans les fichiers `footer.php`, `head.php` et `header.php`, ainsi que leur intégration dans les différentes pages publiques de l'application, ont également été réalisées par nos soins.

**Utilisation de l'intelligence artificielle :**

J'ai utilisé l'IA pour générer les textes de traduction des pages publiques de l'application, présents dans les fichiers `fr.php` et `en.php` ainsi que les paires clé-valeur des tableaux de traduction.

L'intégration des paires clé-valeur des tableaux de traduction dans les différentes pages publiques a ensuite été effectuée manuellement par nos soins.

**Source utilisée comme référence :**

[Gestion des langues à l'aide des cookies – Dépôt GitHub ProgServ2](https://github.com/heig-vd-progserv-course/heig-vd-progserv2-course/tree/main/01-contenus-du-cours/07-cookies-preferences-et-gestion-multilingue-i18n/01-exemples-de-code/07-gestion-des-langues-avec-des-cookies)

---




### Sécurisation du système multilingue et du cookie de langue – dossiers `public/set-language.php` et `src/i18n/`

**Auteur :** Ton prénom et nom

**Aide demandée à l'IA :**

Revue de sécurité du mécanisme de changement de langue et de création du cookie `lang`.

**Éléments retenus et intégrés :**

- Ajout des options `'httponly' => true` (empêche l'accès au cookie depuis JavaScript pour limiter l'impact d'une faille XSS) et `'samesite' => 'Lax'` (protège contre les requêtes intersites de type CSRF) dans `setcookie()`, selon la syntaxe officielle introduite en PHP 7.3.
- Mise en place d'une liste blanche stricte (`ALLOWED_LANGS = ['fr', 'en']`) pour valider la langue avant tout `require` (prévention des failles d'inclusion de fichier local / LFI) et avant l'écriture dans le cookie.

**Vérification :**

Compréhension de chaque paramètre via la documentation PHP (`setcookie`) et tests manuels en local (modification du cookie dans les outils développeur, bascule FR/EN et accès direct en `GET` à `set-language.php`).


---




### Correction orthographique et grammaticale

**Auteurs :** Tess Triponez

Nous avons utilisé l'IA pour corriger l'orthographe, la grammaire et la formulation de certains textes et commentaires rédigés dans le cadre du projet.

L'IA nous a permis de repérer les erreurs et d'améliorer la qualité rédactionnelle de nos textes, sans modifier le contenu technique ni le sens de nos explications.


