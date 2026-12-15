<?php
use Core\Database;
use Core\SessionManager;
use Managers\DashboardManager;
use Managers\ProjectManager;
use Managers\TaskManager;
use Managers\UserManager;
use Models\Project;

require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
// Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';

// Tout utilisateur connecté peut accéder aux projets (les actions d'écriture vérifient requireManager)
SessionManager::requireLogin();

$db = new Database();
$projectManager = new ProjectManager($db);
$dashboardManager = new DashboardManager($db);
$taskManager = new TaskManager($db);
$userManager = new UserManager($db);

$userId = SessionManager::getUserId();
$isManager = (SessionManager::getUserRole() == SessionManager::ROLE_MANAGER);

// Listes de référence et correspondances de traduction
$statusTypes = $projectManager->getStatusTypes();
$statusesById = [];
foreach ($statusTypes as $status) {
    $statusesById[(int) $status['id']] = $status['label'];
}

$priorityLevels = $taskManager->getPriorityLevels();
$prioritiesById = [];
foreach ($priorityLevels as $priority) {
    $prioritiesById[(int) $priority['id']] = $priority['label'];
}

$statusTranslations = [
    'À faire' => $translations['task_values']['todo'],
    'En cours' => $translations['task_values']['in_progress'],
    'Terminé' => $translations['task_values']['completed'],
];

$priorityTranslations = [
    'Faible' => $translations['task_values']['low'],
    'Urgente' => $translations['task_values']['urgent'],
];

$mode = $_GET['mode'] ?? 'list';
$allowedModes = ['list', 'view', 'create', 'edit'];
if (!in_array($mode, $allowedModes, true)) {
    $mode = 'list';
}

$error = '';
$success = '';

if (isset($_GET['created'])) {
    $success = $translations['project_content']['created_success'];
} elseif (isset($_GET['updated'])) {
    $success = $translations['project_content']['updated_success'];
} elseif (isset($_GET['deleted'])) {
    $success = $translations['project_content']['deleted_success'];
}

$name = '';
$description = '';
$idStatusType = '';
$project = null;
$projects = [];
$projectTasks = [];
$usersById = [];

// Traitement des formulaires POST (création, modification, suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        SessionManager::requireManager();
        $deleteId = (int) ($_POST['id'] ?? 0);
        $projectToDelete = $projectManager->getProjectById($deleteId);

        if ($projectToDelete === null) {
            $error = $translations['project_content']['not_found'];
            $mode = 'list';
        } else {
            try {
                if ($projectManager->removeProject($deleteId)) {
                    header('Location: project.php?mode=list&deleted=1');
                    exit;
                } else {
                    $error = $translations['project_content']['delete_error'];
                    $mode = 'list';
                }
            } catch (PDOException $e) {
                $error = $translations['project_content']['delete_has_tasks'];
                $mode = 'list';
            }
        }
    } elseif ($action === 'create') {
        SessionManager::requireManager();
        $mode = 'create';

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $idStatusType = $_POST['id_status_type'] ?? '';

        if (empty($name) || empty($idStatusType)) {
            $error = $translations['project_content']['required_fields'];
        } elseif (!isset($statusesById[(int) $idStatusType])) {
            $error = $translations['project_content']['status_not_found'];
        } else {
            try {
                $newProject = new Project(
                    null,
                    $name,
                    $description,
                    date('Y-m-d H:i:s'),
                    (int) $idStatusType
                );

                if ($projectManager->addProject($newProject)) {
                    header('Location: project.php?mode=list&created=1');
                    exit;
                } else {
                    $error = $translations['project_content']['creation_error'];
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    } elseif ($action === 'edit') {
        SessionManager::requireManager();
        $mode = 'edit';

        $projectId = (int) ($_POST['id'] ?? 0);
        $project = $projectManager->getProjectById($projectId);

        if ($project === null) {
            $error = $translations['project_content']['not_found'];
            $mode = 'list';
        } else {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $idStatusType = $_POST['id_status_type'] ?? '';

            if (empty($name) || empty($idStatusType)) {
                $error = $translations['project_content']['required_fields'];
            } elseif (!isset($statusesById[(int) $idStatusType])) {
                $error = $translations['project_content']['status_not_found'];
            } else {
                try {
                    $updatedProject = new Project(
                        $project->getId(),
                        $name,
                        $description,
                        $project->getCreationDate(),
                        (int) $idStatusType
                    );

                    if ($projectManager->updateProject($updatedProject)) {
                        header('Location: project.php?mode=view&id=' . (int) $project->getId() . '&updated=1');
                        exit;
                    } else {
                        $error = $translations['project_content']['update_error'];
                    }
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }
    }
}

// Chargement des données selon le mode affiché
if ($mode === 'create') {
    SessionManager::requireManager();
} elseif ($mode === 'edit') {
    SessionManager::requireManager();

    if ($project === null) {
        $projectId = (int) ($_GET['id'] ?? 0);
        $project = $projectManager->getProjectById($projectId);
    }

    if ($project === null) {
        $error = $translations['project_content']['not_found'];
        $mode = 'list';
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $name = $project->getName();
        $description = $project->getDescription() ?? '';
        $idStatusType = (string) $project->getIdStatusType();
    }
} elseif ($mode === 'view') {
    $projectId = (int) ($_GET['id'] ?? 0);
    $project = $projectManager->getProjectById($projectId);

    if ($project === null) {
        $error = $translations['project_content']['not_found'];
        $mode = 'list';
    } else {
        // Un collaborateur ne peut consulter que les projets auxquels il a accès
        if (!$isManager) {
            $allowedRows = $dashboardManager->getDashboardProjects($userId);
            $allowedIds = array_map('intval', array_column($allowedRows, 'id'));

            if (!in_array((int) $project->getId(), $allowedIds, true)) {
                header('Location: dashboard.php?error=forbidden');
                exit;
            }
        }

        $projectTasks = $taskManager->getTasksByProjectId((int) $project->getId());
        foreach ($userManager->getUsers() as $user) {
            $usersById[(int) $user->getId()] = $user->getName();
        }
    }
}

if ($mode === 'list') {
    if ($isManager) {
        $projects = $projectManager->getProjects();
    } else {
        $rows = $dashboardManager->getDashboardProjects($userId);
        foreach ($rows as $row) {
            $projects[] = new Project(
                $row['id'],
                $row['name'],
                $row['description'],
                $row['creation_date'],
                $row['id_status_type']
            );
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<?php
render('head', [
    'title' => $translations['project']['title'],
    'description' => $translations['project']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    render('header', [
        'showIndex' => true,
        'showDashboard' => true,
        'showProjects' => ($mode !== 'list'),
        'showTasks' => true,
        'showProfile' => true,
        'showAuth' => false,
        'showLogout' => true,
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

        <?php if ($mode === 'create' || ($mode === 'edit' && $project !== null)): ?>
            <section>
                <h2>
                    <?= htmlspecialchars(
                        $mode === 'edit'
                            ? $translations['project_content']['edit_title']
                            : $translations['project_content']['create_title']
                    ) ?>
                </h2>

                <form method="POST" action="project.php?mode=<?= htmlspecialchars($mode) ?><?= $mode === 'edit' ? '&id=' . (int) $project->getId() : '' ?>">
                    <input type="hidden" name="action" value="<?= htmlspecialchars($mode) ?>">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="id" value="<?= (int) $project->getId() ?>">
                    <?php endif; ?>

                    <div>
                        <label for="name"><?= htmlspecialchars($translations['project_content']['project_name']) ?></label>
                        <input type="text" id="name" name="name" required maxlength="100"
                            value="<?= htmlspecialchars($name) ?>">
                    </div>

                    <div>
                        <label for="description"><?= htmlspecialchars($translations['project_content']['description']) ?></label>
                        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
                    </div>

                    <div>
                        <label for="id_status_type"><?= htmlspecialchars($translations['project_content']['status']) ?></label>
                        <select id="id_status_type" name="id_status_type" required>
                            <option value=""><?= htmlspecialchars($translations['project_content']['choose_status']) ?></option>
                            <?php foreach ($statusTypes as $status): ?>
                                <?php $label = $status['label']; ?>
                                <option value="<?= (int) $status['id'] ?>"
                                    <?= (string) $idStatusType === (string) $status['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($statusTranslations[$label] ?? $label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit">
                        <?= htmlspecialchars(
                            $mode === 'edit'
                                ? $translations['project_content']['save_button']
                                : $translations['project_content']['create_button']
                        ) ?>
                    </button>
                </form>

                <p>
                    <a href="project.php?mode=list">
                        <?= htmlspecialchars($translations['project_content']['back_list']) ?>
                    </a>
                </p>
            </section>

        <?php elseif ($mode === 'view' && $project !== null): ?>
            <?php
            $projectStatusLabel = $statusesById[$project->getIdStatusType()] ?? '';
            ?>
            <section>
                <h2><?= htmlspecialchars($project->getName()) ?></h2>

                <p>
                    <strong><?= htmlspecialchars($translations['project_content']['description']) ?></strong>
                    <?= htmlspecialchars($project->getDescription() ?: $translations['project_content']['no_description']) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['project_content']['status']) ?></strong>
                    <?= htmlspecialchars($statusTranslations[$projectStatusLabel] ?? $projectStatusLabel) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['project_content']['creation_date']) ?></strong>
                    <?= htmlspecialchars($project->getCreationDate()) ?>
                </p>

                <?php if ($isManager): ?>
                    <div>
                        <a href="project.php?mode=edit&id=<?= (int) $project->getId() ?>">
                            <button type="button"><?= htmlspecialchars($translations['project_content']['edit_button']) ?></button>
                        </a>

                        <form method="POST" action="project.php?mode=list" style="display:inline;"
                            onsubmit="return confirm(<?= htmlspecialchars(json_encode($translations['project_content']['delete_confirm']), ENT_QUOTES, 'UTF-8') ?>);">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $project->getId() ?>">
                            <button type="submit"><?= htmlspecialchars($translations['project_content']['delete_button']) ?></button>
                        </form>
                    </div>
                <?php endif; ?>
            </section>

            <section>
                <h3><?= htmlspecialchars($translations['project_content']['tasks_title']) ?></h3>

                <?php if (count($projectTasks) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th><?= htmlspecialchars($translations['dashboard_content']['task']) ?></th>
                                <th><?= htmlspecialchars($translations['project_content']['assigned_to']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['deadline']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['priority']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['status']) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projectTasks as $task): ?>
                                <?php
                                $taskPriorityLabel = $prioritiesById[$task->getIdPriorityLevel()] ?? '';
                                $taskStatusLabel = $statusesById[$task->getIdStatusType()] ?? '';
                                $assignedUserName = $task->getIdUser() !== null
                                    ? ($usersById[$task->getIdUser()] ?? $translations['project_content']['unassigned'])
                                    : $translations['project_content']['unassigned'];
                                ?>
                                <tr>
                                    <td><a href="task.php?mode=view&id=<?= (int) $task->getId() ?>">
                                            <?= htmlspecialchars($task->getTitle()) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($assignedUserName) ?></td>
                                    <td><?= htmlspecialchars($task->getDueDate()) ?></td>
                                    <td><?= htmlspecialchars($priorityTranslations[$taskPriorityLabel] ?? $taskPriorityLabel) ?></td>
                                    <td><?= htmlspecialchars($statusTranslations[$taskStatusLabel] ?? $taskStatusLabel) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p><?= htmlspecialchars($translations['project_content']['no_tasks']) ?></p>
                <?php endif; ?>

                <p>
                    <a href="project.php?mode=list">
                        <?= htmlspecialchars($translations['project_content']['back_list']) ?>
                    </a>
                </p>
            </section>

        <?php else: ?>
            <section>
                <h2><?= htmlspecialchars($translations['project_content']['list_title']) ?></h2>

                <?php if ($isManager): ?>
                    <p>
                        <a href="project.php?mode=create">
                            <button type="button"><?= htmlspecialchars($translations['dashboard_content']['new_project']) ?></button>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (count($projects) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th><?= htmlspecialchars($translations['dashboard_content']['project']) ?></th>
                                <th><?= htmlspecialchars($translations['project_content']['description']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['status']) ?></th>
                                <th><?= htmlspecialchars($translations['project_content']['actions']) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $proj): ?>
                                <?php $projStatusLabel = $statusesById[$proj->getIdStatusType()] ?? ''; ?>
                                <tr>
                                    <td>
                                        <a href="project.php?mode=view&id=<?= (int) $proj->getId() ?>">
                                            <?= htmlspecialchars($proj->getName()) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($proj->getDescription() ?: $translations['project_content']['no_description']) ?></td>
                                    <td><?= htmlspecialchars($statusTranslations[$projStatusLabel] ?? $projStatusLabel) ?></td>
                                    <td>
                                        <a href="project.php?mode=view&id=<?= (int) $proj->getId() ?>">
                                            <?= htmlspecialchars($translations['project_content']['view_button']) ?>
                                        </a>

                                        <?php if ($isManager): ?>
                                            |
                                            <a href="project.php?mode=edit&id=<?= (int) $proj->getId() ?>">
                                                <?= htmlspecialchars($translations['project_content']['edit_button']) ?>
                                            </a>
                                            |
                                            <form method="POST" action="project.php?mode=list" style="display:inline;"
                                                onsubmit="return confirm(<?= htmlspecialchars(json_encode($translations['project_content']['delete_confirm']), ENT_QUOTES, 'UTF-8') ?>);">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $proj->getId() ?>">
                                                <button type="submit"><?= htmlspecialchars($translations['project_content']['delete_button']) ?></button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p><?= htmlspecialchars($translations['dashboard_content']['no_projects']) ?></p>
                <?php endif; ?>

                <p>
                    <a href="dashboard.php">
                        <?= htmlspecialchars($translations['project_content']['back_dashboard']) ?>
                    </a>
                </p>
            </section>
        <?php endif; ?>
    </main>

    <?php
    render('footer', [
        'translations' => $translations
    ]);
    ?>
</body>

</html>
