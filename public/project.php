<?php
require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';


SessionManager::requireManager();

$db = new Database();
$projectManager = new ProjectManager($db);

// Récupérer les statuts disponibles
$statusTypes = $projectManager->getStatusTypes();

$error = '';
$success = '';

$name = '';
$description = '';
$idStatusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données du formulaire
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $idStatusType = $_POST['id_status_type'] ?? '';

    // Validation des données.
    if (empty($name) || empty($idStatusType)) {
        $error = $translations['project_content']['required_fields'];
    } elseif ($idStatusType === '') {
        $error = $translations['project_content']['invalid_status'];
    } else {

        // Vérifie que le statut existe dans la base de données
        $statusExists = false;

        foreach ($statusTypes as $status) {
            if ((int) $status['id'] === (int) $idStatusType) {
                $statusExists = true;
                break;
            }
        }

        if (!$statusExists) {
            $error = $translations['project_content']['status_not_found'];
        } else {

            try {
                // Création d'un nouvel objet Project
                $newProject = new Project(null, $name, $description, date('Y-m-d H:i:s'), (int) $idStatusType);

                // Ajout du projet dans la base de données
                if ($projectManager->addProject($newProject)) {

                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = $translations['project_content']['creation_error'];
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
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
    'title' => $translations['project']['title'],
    'description' => $translations['project']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page project.php.
    render('header', [
        'showIndex' => true,
        'showDashboard' => true,
        'showProfile' => true,
        'showAuth' => false,
        'showLogout' => true,
        // Gestion multilingue
        'lang' => $lang,
        'translations' => $translations
    ]); ?>

    <main>

        <section>
            <h2><?= htmlspecialchars($translations['project_content']['create_title']) ?></h2>

            <?php if (!empty($error)): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="project.php">

                <div>
                    <label for="name"><?= htmlspecialchars($translations['project_content']['project_name']) ?></label>

                    <input
                        type="text" id="name" name="name" required maxlength="100" value="<?= htmlspecialchars($name) ?>">
                </div>

                <div>
                    <label for="description"><?= htmlspecialchars($translations['project_content']['description']) ?></label>

                    <textarea
                        id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div>
                    <label for="id_status_type"><?= htmlspecialchars($translations['project_content']['status']) ?></label>

                    <select id="id_status_type" name="id_status_type" required>

                        <option value=""><?= htmlspecialchars($translations['project_content']['choose_status']) ?></option>

                        <?php foreach ($statusTypes as $status): ?>

                            <option
                                value="<?= $status['id'] ?>"
                                <?= (string) $idStatusType === (string) $status['id'] ? 'selected' : '' ?>>
                                <!-- Traduction des type de status définis dans la table status_types de la base de données. -->
                                <?php
                                if ($status['label'] === 'À faire') {
                                    echo htmlspecialchars($translations['task_values']['todo']);
                                } elseif ($status['label'] === 'En cours') {
                                    echo htmlspecialchars($translations['task_values']['in_progress']);
                                } elseif ($status['label'] === 'Terminé') {
                                    echo htmlspecialchars($translations['task_values']['completed']);
                                }
                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit">
                    <?= htmlspecialchars($translations['project_content']['create_button']) ?>
                </button>

            </form>

            <p>
                <a href="dashboard.php">
                    <?= htmlspecialchars($translations['project_content']['back_dashboard']) ?>
                </a>
            </p>

        </section>

    </main>

</body>

</html>
