<?php

use Core\Database;
use Core\SessionManager;
use Managers\ProjectManager;
use Managers\TaskManager;
use Managers\UserManager;
use Models\Task;
use Managers\MailManager;

require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
// Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';

// Tout utilisateur connecté peut accéder aux tâches (les actions d'écriture vérifient les droits)
SessionManager::requireLogin();

$db = new Database();
$taskManager = new TaskManager($db);
$projectManager = new ProjectManager($db);
$userManager = new UserManager($db);
$mailManager = new MailManager();

$userId = SessionManager::getUserId();
$isManager = (SessionManager::getUserRole() == SessionManager::ROLE_MANAGER);

// Listes de référence et tables de correspondance
$projects = $projectManager->getProjects();
$projectsById = [];
foreach ($projects as $proj) {
    $projectsById[(int) $proj->getId()] = $proj->getName();
}

$users = $userManager->getUsers();

$usersById = [];
$usersObjectsById = [];

foreach ($users as $usr) {
    $usersById[(int) $usr->getId()] = $usr->getName();
    $usersObjectsById[(int) $usr->getId()] = $usr;
}

$statusTypes = $taskManager->getStatusTypes();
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
    $success = $translations['task_content']['created_success'];
} elseif (isset($_GET['updated'])) {
    $success = $translations['task_content']['updated_success'];
} elseif (isset($_GET['status_updated'])) {
    $success = $translations['task_content']['status_updated_success'];
} elseif (isset($_GET['deleted'])) {
    $success = $translations['task_content']['deleted_success'];
}

$title = '';
$description = '';
$dueDate = '';
$idProject = '';
$idUser = '';
$idPriorityLevel = '';
$idStatusType = '';
$task = null;
$tasks = [];

// Traitement des formulaires POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $taskId = (int) ($_POST['id'] ?? 0);
        $newStatusId = (int) ($_POST['id_status_type'] ?? 0);
        $redirectTo = ($_POST['redirect_to'] ?? 'view') === 'list' ? 'list' : 'view';

        $targetTask = $taskManager->getTaskById($taskId);

        if ($targetTask === null) {
            $error = $translations['task_content']['not_found'];
            $mode = 'list';
        } elseif ($targetTask->getIdUser() !== $userId) {
            // Seul l'utilisateur assigné à la tâche peut modifier son statut via cette action
            header('Location: dashboard.php?error=forbidden');
            exit;
        } elseif (!isset($statusesById[$newStatusId])) {
            $error = $translations['task_content']['status_not_found'];
            $mode = $redirectTo;
            $_GET['id'] = $taskId;
        } else {
            if ($taskManager->updateTaskStatusForUser($taskId, $userId, $newStatusId)) {
                $targetUrl = $redirectTo === 'list'
                    ? 'task.php?mode=list&status_updated=1'
                    : 'task.php?mode=view&id=' . $taskId . '&status_updated=1';
                header('Location: ' . $targetUrl);
                exit;
            } else {
                $error = $translations['task_content']['update_error'];
                $mode = $redirectTo;
                $_GET['id'] = $taskId;
            }
        }
    } elseif ($action === 'delete') {
        SessionManager::requireManager();
        $deleteId = (int) ($_POST['id'] ?? 0);
        $taskToDelete = $taskManager->getTaskById($deleteId);

        if ($taskToDelete === null) {
            $error = $translations['task_content']['not_found'];
            $mode = 'list';
        } else {
            if ($taskManager->removeTask($deleteId)) {
                header('Location: task.php?mode=list&deleted=1');
                exit;
            } else {
                $error = $translations['task_content']['delete_error'];
                $mode = 'list';
            }
        }
    } elseif ($action === 'create' || $action === 'edit') {
        SessionManager::requireManager();
        $mode = $action;

        $taskId = (int) ($_POST['id'] ?? 0);
        if ($action === 'edit') {
            $task = $taskManager->getTaskById($taskId);
            if ($task === null) {
                $error = $translations['task_content']['not_found'];
                $mode = 'list';
            }
        }

        if ($action === 'create' || $task !== null) {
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
                $projectExists = isset($projectsById[(int) $idProject]);

                $assignedUserId = null;
                $userValid = true;
                if ($idUser !== '') {
                    $assignedUserId = (int) $idUser;
                    if (!isset($usersById[$assignedUserId])) {
                        $userValid = false;
                    }
                }

                $priorityExists = isset($prioritiesById[(int) $idPriorityLevel]);
                $statusExists = isset($statusesById[(int) $idStatusType]);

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
                        if ($action === 'create') {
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
                            //===========================================================================
                            //IA --> a relire
                            //===========================================================================
                            if ($taskManager->addTask($newTask)) {

                                // Envoie un e-mail uniquement si un collaborateur est assigné.
                                if ($assignedUserId !== null && isset($usersObjectsById[$assignedUserId])) {

                                    // Récupère l'objet User du collaborateur.
                                    $assignedUser = $usersObjectsById[$assignedUserId];

                                    // Sécurise les données avant leur insertion dans le HTML.
                                    $safeName = htmlspecialchars(
                                        $assignedUser->getName(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    $safeTitle = htmlspecialchars(
                                        $title,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    // Récupère les traductions selon la langue sélectionnée.
                                    $emailTranslations = $translations['email_notifications'];

                                    // Prépare le contenu de l'e-mail.
                                    $subject = $emailTranslations['task_subject'];

                                    $greeting = sprintf(
                                        $emailTranslations['task_greeting'],
                                        $safeName
                                    );

                                    $body = '
            <h2>' . $greeting . '</h2>
            <p>' . $emailTranslations['task_assigned'] . '</p>
            <p><strong>' . $emailTranslations['task_label'] . '</strong> ' . $safeTitle . '</p>
            <p>' . $emailTranslations['task_footer'] . '</p>
        ';

                                    // Envoie l'e-mail au collaborateur.
                                    $emailSent = $mailManager->sendEmail(
                                        $assignedUser->getEmailAddress(),
                                        $assignedUser->getName(),
                                        $subject,
                                        $body
                                    );

                                    // Enregistre une erreur si l'e-mail n'a pas pu être envoyé.
                                    if (!$emailSent) {
                                        error_log('Impossible d’envoyer l’e-mail de notification.');
                                    }
                                }

                                // Redirige vers la liste des tâches.
                                header('Location: task.php?mode=list&created=1');
                                exit;
                            } else {
                                $error = $translations['task_content']['creation_error'];
                            }


                        } else {
                            // Mémorise l'ancien collaborateur avant la modification.
                            $oldAssignedUserId = $task->getIdUser();

                            $updatedTask = new Task(
                                $task->getId(),
                                $title,
                                $description,
                                $task->getCreationDate(),
                                $dueDate,
                                $assignedUserId,
                                (int) $idProject,
                                (int) $idStatusType,
                                (int) $idPriorityLevel
                            );

                            if ($taskManager->updateTask($updatedTask)) {

                                // Vérifie si le collaborateur assigné a changé.
                                if (
                                    $assignedUserId !== null
                                    && $assignedUserId !== $oldAssignedUserId
                                    && isset($usersObjectsById[$assignedUserId])
                                ) {
                                    // Récupère le nouveau collaborateur.
                                    $assignedUser = $usersObjectsById[$assignedUserId];

                                    // Sécurise les données insérées dans le HTML.
                                    $safeName = htmlspecialchars(
                                        $assignedUser->getName(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    $safeTitle = htmlspecialchars(
                                        $title,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    // Récupère les traductions.
                                    $emailTranslations = $translations['email_notifications'];

                                    $subject = $emailTranslations['task_subject'];

                                    $greeting = sprintf(
                                        $emailTranslations['task_greeting'],
                                        $safeName
                                    );

                                    $body = '
                <h2>' . $greeting . '</h2>
                <p>' . $emailTranslations['task_assigned'] . '</p>
                <p><strong>' . $emailTranslations['task_label'] . '</strong> ' . $safeTitle . '</p>
                <p>' . $emailTranslations['task_footer'] . '</p>
            ';

                                    // Envoie l'e-mail au nouveau collaborateur.
                                    $emailSent = $mailManager->sendEmail(
                                        $assignedUser->getEmailAddress(),
                                        $assignedUser->getName(),
                                        $subject,
                                        $body
                                    );

                                    if (!$emailSent) {
                                        error_log('Impossible d’envoyer l’e-mail de réattribution.');
                                    }
                                }

                                //================================================================
                                //=====================================
                                //================================================================


                                // Redirige après la modification.
                                header('Location: task.php?mode=view&id=' . (int) $task->getId() . '&updated=1');
                                exit;
                            } else {
                                $error = $translations['task_content']['update_error'];
                            }
                        }
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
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

    if ($task === null) {
        $taskId = (int) ($_GET['id'] ?? 0);
        $task = $taskManager->getTaskById($taskId);
    }

    if ($task === null) {
        $error = $translations['task_content']['not_found'];
        $mode = 'list';
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $title = $task->getTitle();
        $description = $task->getDescription() ?? '';
        $dueDate = substr($task->getDueDate(), 0, 10);
        $idProject = (string) $task->getIdProject();
        $idUser = $task->getIdUser() !== null ? (string) $task->getIdUser() : '';
        $idPriorityLevel = (string) $task->getIdPriorityLevel();
        $idStatusType = (string) $task->getIdStatusType();
    }
} elseif ($mode === 'view') {
    $taskId = (int) ($_GET['id'] ?? 0);
    $task = $taskManager->getTaskById($taskId);

    if ($task === null) {
        $error = $translations['task_content']['not_found'];
        $mode = 'list';
    } elseif (!$isManager && $task->getIdUser() !== $userId) {
        // Un collaborateur ne peut consulter que les tâches qui lui sont assignées
        header('Location: dashboard.php?error=forbidden');
        exit;
    }
}

if ($mode === 'list') {
    if ($isManager) {
        $tasks = $taskManager->getTasks();
    } else {
        $tasks = $taskManager->getTasksByUserId($userId);
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<!-- head: utilisation de la fonction render() afin d'afficher le contenue du fichier head -->
<?php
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
        'showTasks' => ($mode !== 'list'),
        'showProfile' => true,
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

        <?php if ($mode === 'create' || ($mode === 'edit' && $task !== null)): ?>
            <section>
                <h2>
                    <?= htmlspecialchars(
                        $mode === 'edit'
                            ? $translations['task_content']['edit_title']
                            : $translations['task_content']['create_title']
                    ) ?>
                </h2>

                <form method="POST" action="task.php?mode=<?= htmlspecialchars($mode) ?><?= $mode === 'edit' ? '&id=' . (int) $task->getId() : '' ?>">
                    <input type="hidden" name="action" value="<?= htmlspecialchars($mode) ?>">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="id" value="<?= (int) $task->getId() ?>">
                    <?php endif; ?>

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
                                <option value="<?= (int) $project->getId() ?>"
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
                                <option value="<?= (int) $user->getId() ?>"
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
                                <?php $pLabel = $priority['label']; ?>
                                <option value="<?= (int) $priority['id'] ?>"
                                    <?= (string) $idPriorityLevel === (string) $priority['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($priorityTranslations[$pLabel] ?? $pLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="id_status_type"><?= htmlspecialchars($translations['task_content']['status']) ?></label>
                        <select id="id_status_type" name="id_status_type" required>
                            <option value=""><?= htmlspecialchars($translations['task_content']['choose_status']) ?></option>
                            <?php foreach ($statusTypes as $status): ?>
                                <?php $sLabel = $status['label']; ?>
                                <option value="<?= (int) $status['id'] ?>"
                                    <?= (string) $idStatusType === (string) $status['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($statusTranslations[$sLabel] ?? $sLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit">
                        <?= htmlspecialchars(
                            $mode === 'edit'
                                ? $translations['task_content']['save_button']
                                : $translations['task_content']['create_button']
                        ) ?>
                    </button>
                </form>

                <p>
                    <a href="task.php?mode=list">
                        <?= htmlspecialchars($translations['task_content']['back_list']) ?>
                    </a>
                </p>
            </section>

        <?php elseif ($mode === 'view' && $task !== null): ?>
            <?php
            $taskProjectName = $projectsById[$task->getIdProject()] ?? '';
            $taskAssignedName = $task->getIdUser() !== null
                ? ($usersById[$task->getIdUser()] ?? $translations['task_content']['unassigned'])
                : $translations['task_content']['unassigned'];
            $taskPriorityLabel = $prioritiesById[$task->getIdPriorityLevel()] ?? '';
            $taskStatusLabel = $statusesById[$task->getIdStatusType()] ?? '';
            ?>
            <section>
                <h2><?= htmlspecialchars($task->getTitle()) ?></h2>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['project']) ?></strong>
                    <a href="project.php?mode=view&id=<?= (int) $task->getIdProject() ?>">
                        <?= htmlspecialchars($taskProjectName) ?>
                    </a>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['description']) ?></strong>
                    <?= htmlspecialchars($task->getDescription() ?: $translations['task_content']['no_description']) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['assign_user']) ?></strong>
                    <?= htmlspecialchars($taskAssignedName) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['due_date']) ?></strong>
                    <?= htmlspecialchars($task->getDueDate()) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['creation_date']) ?></strong>
                    <?= htmlspecialchars($task->getCreationDate()) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['priority']) ?></strong>
                    <?= htmlspecialchars($priorityTranslations[$taskPriorityLabel] ?? $taskPriorityLabel) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['task_content']['status']) ?></strong>
                    <?= htmlspecialchars($statusTranslations[$taskStatusLabel] ?? $taskStatusLabel) ?>
                </p>

                <?php if ($task->getIdUser() === $userId): ?>
                    <form method="POST" action="task.php?mode=view&id=<?= (int) $task->getId() ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= (int) $task->getId() ?>">
                        <input type="hidden" name="redirect_to" value="view">

                        <label for="status_select"><?= htmlspecialchars($translations['task_content']['status']) ?></label>
                        <select id="status_select" name="id_status_type" required>
                            <?php foreach ($statusTypes as $status): ?>
                                <?php $sLabel = $status['label']; ?>
                                <option value="<?= (int) $status['id'] ?>"
                                    <?= (int) $task->getIdStatusType() === (int) $status['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($statusTranslations[$sLabel] ?? $sLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">
                            <?= htmlspecialchars($translations['task_content']['update_status_button']) ?>
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($isManager): ?>
                    <div>
                        <a href="task.php?mode=edit&id=<?= (int) $task->getId() ?>">
                            <button type="button"><?= htmlspecialchars($translations['task_content']['edit_button']) ?></button>
                        </a>

                        <form method="POST" action="task.php?mode=list" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $task->getId() ?>">
                            <button type="submit"><?= htmlspecialchars($translations['task_content']['delete_button']) ?></button>
                        </form>
                    </div>
                <?php endif; ?>

                <p>
                    <a href="task.php?mode=list">
                        <?= htmlspecialchars($translations['task_content']['back_list']) ?>
                    </a>
                </p>
            </section>

        <?php else: ?>
            <section>
                <h2>
                    <?= htmlspecialchars(
                        $isManager
                            ? $translations['task_content']['list_title']
                            : $translations['task_content']['my_tasks_title']
                    ) ?>
                </h2>

                <?php if ($isManager): ?>
                    <p>
                        <a href="task.php?mode=create">
                            <button type="button"><?= htmlspecialchars($translations['dashboard_content']['new_task']) ?></button>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (count($tasks) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th><?= htmlspecialchars($translations['dashboard_content']['task']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['project']) ?></th>
                                <?php if ($isManager): ?>
                                    <th><?= htmlspecialchars($translations['project_content']['assigned_to']) ?></th>
                                <?php endif; ?>
                                <th><?= htmlspecialchars($translations['dashboard_content']['deadline']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['priority']) ?></th>
                                <th><?= htmlspecialchars($translations['dashboard_content']['status']) ?></th>
                                <th><?= htmlspecialchars($translations['task_content']['actions']) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $t): ?>
                                <?php
                                // Récupérer le nom du projet
                                $projectId = $t->getIdProject();

                                if (isset($projectsById[$projectId])) {
                                    $tProjectName = $projectsById[$projectId];
                                } else {
                                    $tProjectName = '';
                                }

                                // Récupérer le nom de l'utilisateur
                                $userId = $t->getIdUser();

                                if ($userId !== null && isset($usersById[$userId])) {
                                    $tAssignedName = $usersById[$userId];
                                } else {
                                    $tAssignedName = $translations['task_content']['unassigned'];
                                }

                                // Récupérer la priorité
                                $priorityId = $t->getIdPriorityLevel();

                                if (isset($prioritiesById[$priorityId])) {
                                    $tPriorityLabel = $prioritiesById[$priorityId];
                                } else {
                                    $tPriorityLabel = '';
                                }

                                // Récupérer le statut
                                $statusId = $t->getIdStatusType();

                                if (isset($statusesById[$statusId])) {
                                    $tStatusLabel = $statusesById[$statusId];
                                } else {
                                    $tStatusLabel = '';
                                }
                                ?>
                                <tr>
                                    <td>
                                        <a href="task.php?mode=view&id=<?= (int) $t->getId() ?>">
                                            <?= htmlspecialchars($t->getTitle()) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="project.php?mode=view&id=<?= (int) $t->getIdProject() ?>">
                                            <?= htmlspecialchars($tProjectName) ?>
                                        </a>
                                    </td>
                                    <?php if ($isManager): ?>
                                        <td><?= htmlspecialchars($tAssignedName) ?></td>
                                    <?php endif; ?>
                                    <td><?= htmlspecialchars($t->getDueDate()) ?></td>
                                    <td><?= htmlspecialchars($priorityTranslations[$tPriorityLabel] ?? $tPriorityLabel) ?></td>
                                    <td>
                                        <?php if ($t->getIdUser() === $userId): ?>
                                            <form method="POST" action="task.php?mode=list" style="display:inline;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= (int) $t->getId() ?>">
                                                <input type="hidden" name="redirect_to" value="list">
                                                <select name="id_status_type" aria-label="<?= htmlspecialchars($translations['task_content']['status']) ?>">
                                                    <?php foreach ($statusTypes as $status): ?>
                                                        <?php $sLabel = $status['label']; ?>
                                                        <option value="<?= (int) $status['id'] ?>"
                                                            <?= (int) $t->getIdStatusType() === (int) $status['id'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($statusTranslations[$sLabel] ?? $sLabel) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit">OK</button>
                                            </form>
                                        <?php else: ?>
                                            <?= htmlspecialchars($statusTranslations[$tStatusLabel] ?? $tStatusLabel) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="task.php?mode=view&id=<?= (int) $t->getId() ?>">
                                            <?= htmlspecialchars($translations['task_content']['view_button']) ?>
                                        </a>

                                        <?php if ($isManager): ?>
                                            |
                                            <a href="task.php?mode=edit&id=<?= (int) $t->getId() ?>">
                                                <?= htmlspecialchars($translations['task_content']['edit_button']) ?>
                                            </a>
                                            |
                                            <form method="POST" action="task.php?mode=list" style="display:inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $t->getId() ?>">
                                                <button type="submit"><?= htmlspecialchars($translations['task_content']['delete_button']) ?></button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p><?= htmlspecialchars($translations['task_content']['no_tasks']) ?></p>
                <?php endif; ?>

                <p>
                    <a href="dashboard.php">
                        <?= htmlspecialchars($translations['task_content']['back_dashboard']) ?>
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
