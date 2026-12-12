<?php
use Core\Database;
use Managers\UserManager;
use Models\User;

require_once __DIR__ . '/../src/autoload.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
session_start();

if (isset($_SESSION['user_id'])) { //rediriges sur le dahsboard si co
    header('Location: dashboard.php');
    exit;
}

$db = new Database();
$userManager = new UserManager($db);

$error = '';
$success = '';

$mode = $_GET['mode'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $mode = 'register';
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $error = $translations['auth_content']['required_fields'];
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = $translations['auth_content']['invalid_email'];
        } elseif ($userManager->getUserByEmail($email) !== null) {
            $error = $translations['auth_content']['email_exists'];
        } else {
            try {
                $newUser = new User(null, $name, $email, $password, 2);
                if ($userManager->addUser($newUser)) {
                    $success = $translations['auth_content']['register_success'];
                    $mode = 'login';
                } else {
                    $error = $translations['auth_content']['register_error'];
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    } elseif ($action === 'login') {
        $mode = 'login';
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = $translations['auth_content']['login_required'];
        } else {
            $user = $userManager->getUserByEmail($email);


            if ($user !== null && password_verify($password, $user->getPassword())) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_name'] = $user->getName();
                $_SESSION['user_role'] = $user->getIdRoleType();

                header('Location: dashboard.php');
                exit;
            } else {
                $error = $translations['auth_content']['login_error'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<?php
//head: utilisation de la fonction render() afin d'afficher le contenue du fichier head
render('head', [
    'title' => $translations['auth']['title'],
    'description' => $translations['auth']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page auth.php.
    render('header', [
        'showIndex' => true,
        'showDashboard' => false,
        'showProfile' => false,
        'showAuth' => true,
        'showLogout' => false,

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

        <?php if ($mode === 'register'): ?>
            <section>
                <h2><?= htmlspecialchars($translations['auth_content']['register_title']) ?></h2>
                <form method="POST" action="auth.php?mode=register">
                    <input type="hidden" name="action" value="register">

                    <div>
                        <label for="name"><?= htmlspecialchars($translations['auth_content']['name']) ?></label>
                        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="email"><?= htmlspecialchars($translations['auth_content']['email']) ?></label>
                        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="password"><?= htmlspecialchars($translations['auth_content']['password']) ?></label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit">
                        <?= htmlspecialchars($translations['auth_content']['signup_button']) ?>
                    </button>
                </form>
                <p>
                    <?= htmlspecialchars($translations['auth_content']['already_account']) ?>
                    <a href="auth.php?mode=login">
                        <?= htmlspecialchars($translations['auth_content']['login_button']) ?>
                    </a>
                </p>
            </section>
        <?php else: ?>
            <section>
                <h2><?= htmlspecialchars($translations['auth_content']['login_title']) ?></h2>
                <form method="POST" action="auth.php?mode=login">
                    <input type="hidden" name="action" value="login">

                    <div>
                        <label for="email"><?= htmlspecialchars($translations['auth_content']['email']) ?></label>
                        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="password"><?= htmlspecialchars($translations['auth_content']['password']) ?></label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit">
                        <?= htmlspecialchars($translations['auth_content']['login_button']) ?>
                    </button>
                </form>
                <p>
                    <?= htmlspecialchars($translations['auth_content']['no_account']) ?>
                    <a href="auth.php?mode=register">
                        <?= htmlspecialchars($translations['auth_content']['create_account']) ?>
                    </a>
                </p>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>
