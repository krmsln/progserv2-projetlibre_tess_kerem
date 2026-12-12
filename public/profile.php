<?php
use Core\Database;
use Core\SessionManager;
use Managers\UserManager;

require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';

// Pour bloquer les utilisateurs non connectés
SessionManager::requireLogin();

// Connexion à la base de données
$db = new Database();
$userManager = new UserManager($db);

// Récupérer l'utilisateur connecté
$user = $userManager->getUserById((int) $_SESSION['user_id']);

$error = '';
$success = '';

$mode = $_GET['mode'] ?? 'view';

$name = $user->getName();
$email = $user->getEmailAddress();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($name) || empty($email)) {
        $error = $translations['profile_content']['required_fields'];
    } elseif (strlen($name) > 20) {
        $error = $translations['profile_content']['name_too_long'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $translations['profile_content']['invalid_email'];
    } elseif ($userManager->emailAlreadyUsed($email, (int) $user->getId())) {
        $error = $translations['profile_content']['email_used'];
    } else {
        try {
            // Mise à jour des informations de l'utilisateur
            $user->setName($name);
            $user->setEmailAddress($email);

            if ($userManager->updateProfileUser($user)) {
                $_SESSION['user_name'] = $user->getName();
                $success = $translations['profile_content']['success'];
                $mode = 'view';
            } else {
                $error = $translations['profile_content']['update_error'];
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<?php
//head: utilisation de la fonction render() afin d'afficher le contenue du fichier head
render('head', [
    'title' => $translations['profile']['title'],
    'description' => $translations['profile']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page profile.php.
    render('header', [
        'showIndex' => true,
        'showDashboard' => true,
        'showTasks' => true,
        'showProfile' => false,
        'showAuth' => false,
        'showLogout' => true,
        // Gestion multilingue
        'lang' => $lang,
        'translations' => $translations
    ]);
    ?>

    <main>
        <?php if (!empty($error)): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if ($mode === 'edit'): ?>
            <section>
                <h2><?= htmlspecialchars($translations['profile_content']['edit_title']) ?></h2>

                <form method="POST" action="profile.php?mode=edit">

                    <div>
                        <label for="name"><?= htmlspecialchars($translations['profile_content']['name']) ?></label>
                        <input type="text" id="name" name="name" required maxlength="100"
                            value="<?= htmlspecialchars($name) ?>">
                    </div>

                    <div>
                        <label for="email"><?= htmlspecialchars($translations['profile_content']['email']) ?></label>
                        <input type="email" id="email" name="email" required maxlength="255"
                            value="<?= htmlspecialchars($email) ?>">
                    </div>

                    <button type="submit">
                        <?= htmlspecialchars($translations['profile_content']['save']) ?>
                    </button>
                </form>

                <p>
                    <a href="profile.php">
                        <?= htmlspecialchars($translations['profile_content']['cancel']) ?>
                    </a>
                </p>
            </section>

        <?php else: ?>
            <section>
                <h2><?= htmlspecialchars($translations['profile_content']['my_profile']) ?></h2>

                <div>
                    <p>
                        <strong><?= htmlspecialchars($translations['profile_content']['name']) ?></strong>
                        <?= htmlspecialchars($user->getName()) ?>
                    </p>
                    <p>
                        <strong><?= htmlspecialchars($translations['profile_content']['email']) ?></strong>
                        <?= htmlspecialchars($user->getEmailAddress()) ?>
                    </p>
                </div>

                <a href="profile.php?mode=edit">
                    <button type="button">
                        <?= htmlspecialchars($translations['profile_content']['edit_profile']) ?>
                    </button>
                </a>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>
