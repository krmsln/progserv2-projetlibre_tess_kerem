<?php
require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';

// Seul le manager peut créer une tâche
SessionManager::requireManager();

$db = new Database();
$taskManager = new TaskManager($db);
$projectManager = new ProjectManager($db);
$userManager = new UserManager($db);

// Récupérer les listes pour les menus déroulants
$projects = $projectManager->getProjects();
$users = $userManager->getUsers();
$statusTypes = $taskManager->getStatusTypes();
$priorityLevels = $taskManager->getPriorityLevels();

$error = '';

$title = '';
$description = '';
$dueDate = '';
$idProject = '';
$idUser = '';
$idPriorityLevel = '';
$idStatusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dueDate = trim($_POST['due_date'] ?? '');
    $idProject = $_POST['id_project'] ?? '';
    $idUser = $_POST['id_user'] ?? '';
    $idPriorityLevel = $_POST['id_priority_level'] ?? '';
    $idStatusType = $_POST['id_status_type'] ?? '';

    if (empty($title) || empty($dueDate) || empty($idProject) || empty($idPriorityLevel) || empty($idStatusType)) {
        $error = $translations['task_content']['required_fields'];
    } else {
        // Vérifier que le projet existe
        $projectExists = $projectManager->getProjectById((int) $idProject) !== null;

        // Vérifier que l'utilisateur existe (si un utilisateur est sélectionné)
        $assignedUserId = null;
        $userValid = true;
        if ($idUser !== '') {
            $assignedUserId = (int) $idUser;
            if ($userManager->getUserById($assignedUserId) === null) {
                $userValid = false;
            }
        }

        // Vérifier que la priorité existe
        $priorityExists = false;
        foreach ($priorityLevels as $priority) {
            if ((int) $priority['id'] === (int) $idPriorityLevel) {
                $priorityExists = true;
                break;
            }
        }

        // Vérifier que le statut existe
        $statusExists = false;
        foreach ($statusTypes as $status) {
            if ((int) $status['id'] === (int) $idStatusType) {
                $statusExists = true;
                break;
            }
        }

        if (!$projectExists) {
            $error = $translations['task_content']['project_not_found'];
        } elseif (!$userValid) {
            $error = $translations['task_content']['user_not_found'];
        } elseif (!$priorityExists) {
            $error = $translations['task_content']['priority_not_found'];
        } elseif (!$statusExists) {
            $error = $translations['task_content']['status_not_found'];
        } else {
            try {
                $newTask = new Task(
                    null,
                    $title,
                    $description,
                    date('Y-m-d H:i:s'),
                    $dueDate,
                    $assignedUserId,
                    (int) $idProject,
                    (int) $idStatusType,
                    (int) $idPriorityLevel
                );

                if ($taskManager->addTask($newTask)) {
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = $translations['task_content']['creation_error'];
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
    'title' => $translations['task']['title'],
    'description' => $translations['task']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page task.php.
    render('header', [
        'showIndex' => true,
        'showDashboard' => true,
        'showProjects' => true,
        'showProfile' => true,
        'showAuth' => false,
        'showLogout' => true,
        // Gestion multilingue
        'lang' => $lang,
        'translations' => $translations
    ]);
    ?>

    <main>
        <section>
            <h2><?= htmlspecialchars($translations['task_content']['create_title']) ?></h2>

            <?php if (!empty($error)): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="task.php">
                <div>
                    <label for="title"><?= htmlspecialchars($translations['task_content']['task_title']) ?></label>
                    <input type="text" id="title" name="title" required maxlength="150"
                        value="<?= htmlspecialchars($title) ?>">
                </div>

                <div>
                    <label for="description"><?= htmlspecialchars($translations['task_content']['description']) ?></label>
                    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div>
                    <label for="due_date"><?= htmlspecialchars($translations['task_content']['due_date']) ?></label>
                    <input type="date" id="due_date" name="due_date" required
                        value="<?= htmlspecialchars($dueDate) ?>">
                </div>

                <div>
                    <label for="id_project"><?= htmlspecialchars($translations['task_content']['project']) ?></label>
                    <select id="id_project" name="id_project" required>
                        <option value=""><?= htmlspecialchars($translations['task_content']['choose_project']) ?></option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?= $project->getId() ?>"
                                <?= (string) $idProject === (string) $project->getId() ? 'selected' : '' ?>>
                                <?= htmlspecialchars($project->getName()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="id_user"><?= htmlspecialchars($translations['task_content']['assign_user']) ?></label>
                    <select id="id_user" name="id_user">
                        <option value=""><?= htmlspecialchars($translations['task_content']['no_user']) ?></option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user->getId() ?>"
                                <?= (string) $idUser === (string) $user->getId() ? 'selected' : '' ?>>
                                <?= htmlspecialchars($user->getName()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="id_priority_level"><?= htmlspecialchars($translations['task_content']['priority']) ?></label>
                    <select id="id_priority_level" name="id_priority_level" required>
                        <option value=""><?= htmlspecialchars($translations['task_content']['choose_priority']) ?></option>
                        <?php foreach ($priorityLevels as $priority): ?>
                            <option value="<?= $priority['id'] ?>"
                                <?= (string) $idPriorityLevel === (string) $priority['id'] ? 'selected' : '' ?>>

                                <!-- Traduction des statuts de priorité définis dans la table priority_level de la base de données. -->
                                <?php
                                if ($priority['label'] === 'Faible') {
                                    echo htmlspecialchars($translations['task_values']['low']);
                                } elseif ($priority['label'] === 'Urgente') {
                                    echo htmlspecialchars($translations['task_values']['urgent']);
                                }
                                ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="id_status_type"><?= htmlspecialchars($translations['task_content']['status']) ?></label>
                    <select id="id_status_type" name="id_status_type" required>
                        <option value=""><?= htmlspecialchars($translations['task_content']['choose_status']) ?></option>
                        <?php foreach ($statusTypes as $status): ?>
                            <option value="<?= $status['id'] ?>"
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
                    <?= htmlspecialchars($translations['task_content']['create_button']) ?>
                </button>
            </form>

            <p>
                <a href="dashboard.php">
                    <?= htmlspecialchars($translations['task_content']['back_dashboard']) ?>
                </a>
            </p>
        </section>
    </main>
</body>

</html>
