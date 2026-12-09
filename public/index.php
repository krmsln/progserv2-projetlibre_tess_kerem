<?php
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';
session_start();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<?php
// Head : utilisation de la fonction render() afin d'afficher le contenu du fichier head.
render('head', [
    'title' => $translations['home']['title'],
    'description' => $translations['home']['description'],
    'translations' => $translations
]);
?>

<body>

    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page index.php.
    render('header', [
        'showIndex' => false,
        'showDashboard' => isset($_SESSION['user_id']),
        'showProjects' => isset($_SESSION['user_id']),
        'showTasks' => isset($_SESSION['user_id']),
        'showProfile' => isset($_SESSION['user_id']),
        'showAuth' => !isset($_SESSION['user_id']),
        'showLogout' => isset($_SESSION['user_id']),
        // Gestion multilingue
        'lang' => $lang,
        'translations' => $translations
    ]);
    ?>

    <main>
        <section>
            <h2><?= htmlspecialchars($translations['home_content']['presentation_title']) ?></h2>
            <p>
                <?= htmlspecialchars($translations['home_content']['presentation_text']) ?>
            </p>
        </section>

        <section>
            <h2><?= htmlspecialchars($translations['home_content']['functioning_title']) ?></h2>
            <ul>
                <li><?= htmlspecialchars($translations['home_content']['manager']) ?></li>
                <li><?= htmlspecialchars($translations['home_content']['collaborator']) ?></li>
            </ul>
        </section>

        <section>
            <h2><?= htmlspecialchars($translations['home_content']['features_title']) ?></h2>
            <ul>
                <li><?= htmlspecialchars($translations['home_content']['progress']) ?></li>
                <li><?= htmlspecialchars($translations['home_content']['deadlines']) ?></li>
                <li><?= htmlspecialchars($translations['home_content']['dashboard']) ?></li>
                <li><?= htmlspecialchars($translations['home_content']['notifications']) ?></li>
            </ul>
        </section>

        <section>
            <h2><?= htmlspecialchars($translations['home_content']['access_title']) ?></h2>

            <?php if (isset($_SESSION['user_id'])): ?>
                <p>
                    <a href="dashboard.php">
                        <?= htmlspecialchars($translations['home_content']['access_dashboard']) ?>
                    </a> |
                    <a href="logout.php">
                        <?= htmlspecialchars($translations['home_content']['logout']) ?>
                    </a>
                </p>
            <?php else: ?>
                <p>
                    <a href="auth.php?mode=login">
                        <?= htmlspecialchars($translations['home_content']['login']) ?>
                    </a> |
                    <a href="auth.php?mode=register">
                        <?= htmlspecialchars($translations['home_content']['register']) ?>
                    </a>
                </p>
            <?php endif; ?>
        </section>
    </main>

    <?php
    //footer: utilisation de la fonction render() afin d'ajouter  le fichiers footer
    render('footer', [
        'translations' => $translations
    ]); ?>

</body>

</html>
