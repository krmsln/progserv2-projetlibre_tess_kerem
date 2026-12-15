<?php
use Core\Database;
use Core\SessionManager;
use Managers\DashboardManager;

require_once __DIR__ . '/../src/autoload.php';
// Pour gérer la langue et le cookie.
require_once __DIR__ . '/../src/i18n/init.php';
//Pour la réutilisation d'interfaces (fonction render).
require_once __DIR__ . '/../src/functions.php';

// Bloque les utilisateurs non connectés
SessionManager::requireLogin();

// Connexion à la base de données
$db = new Database();

$dashboardManager = new DashboardManager($db);

// Récupérer les informations de l'utilisateur connecté
$userId = SessionManager::getUserId();
$userName = SessionManager::getUserName();
$userRole = SessionManager::getUserRole();

// Vérifier le rôle de l'utilisateur
$isManager = false;

if ($userRole == SessionManager::ROLE_MANAGER) {
    $isManager = true;
}

// Récupérer les données du tableau de bord
if ($isManager) {

    // Données du manager
    $projectCount = $dashboardManager->getProjectCount();
    $taskCounts = $dashboardManager->getTaskCounts();
    $upcomingTasks = $dashboardManager->getUpcomingTasks();
    $projects = $dashboardManager->getDashboardProjects();
} else {

    // Données du collaborateur
    $taskCounts = $dashboardManager->getTaskCounts($userId);
    $upcomingTasks = $dashboardManager->getUpcomingTasks($userId);
    $projects = $dashboardManager->getDashboardProjects($userId);
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<?php
//head: utilisation de la fonction render() afin d'afficher le contenue du fichier head
render('head', [
    'title' => $translations['dashboard']['title'],
    'description' => $translations['dashboard']['description'],
    'translations' => $translations
]);
?>

<body>
    <?php
    // Header : utilisation de la fonction render() afin d'intégrer le contenu du fichier header.
    // true ou false définissent si un lien de navigation vers la page XY est affiché sur la page dashboard.php.
    render('header', [
        'showIndex' => true,
        'showDashboard' => false,
        'showProjects' => true,
        'showTasks' => true,
        'showProfile' => true,
        'showAuth' => false,
        'showLogout' => true,
        // Gestion multilingue
        'lang' => $lang,
        'translations' => $translations
    ]);
    ?>

    <main>

        <h2>
            <?= htmlspecialchars($translations['dashboard_content']['greeting']) ?>
            <?= htmlspecialchars($userName) ?> !
        </h2>

        <?php if ($isManager): ?>

            <!-- isManager === true => Tableau de bord manager -->

            <section>
                <h2><?= htmlspecialchars($translations['dashboard_content']['overview']) ?></h2>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['total_projects']) ?></strong>
                    <?= $projectCount ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_todo']) ?></strong>
                    <?= $taskCounts['À faire'] ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_in_progress']) ?></strong>
                    <?= $taskCounts['En cours'] ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_completed']) ?></strong>
                    <?= $taskCounts['Terminé'] ?>
                </p>
            </section>

        <?php else: ?>

            <!-- //isManager === false => Tableau de bord collaborateur -->

            <section>
                <h2><?= htmlspecialchars($translations['dashboard_content']['overview']) ?></h2>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_todo']) ?></strong>
                    <?= $taskCounts['À faire'] ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_in_progress']) ?></strong>
                    <?= $taskCounts['En cours'] ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($translations['dashboard_content']['tasks_completed']) ?></strong>
                    <?= $taskCounts['Terminé'] ?>
                </p>
            </section>

        <?php endif; ?>


        <!-- échéances des 7 prochain jours -->

        <section>
            <h2><?= htmlspecialchars($translations['dashboard_content']['upcoming_deadlines']) ?></h2>

            <?php if (count($upcomingTasks) > 0): ?>

                <table>
                    <thead>
                        <tr>
                            <th><?= htmlspecialchars($translations['dashboard_content']['task']) ?></th>
                            <th><?= htmlspecialchars($translations['dashboard_content']['project']) ?></th>
                            <th><?= htmlspecialchars($translations['dashboard_content']['deadline']) ?></th>
                            <th><?= htmlspecialchars($translations['dashboard_content']['priority']) ?></th>
                            <th><?= htmlspecialchars($translations['dashboard_content']['status']) ?></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($upcomingTasks as $task): ?>

                            <tr>
                                <td>
                                    <a href="task.php?mode=view&id=<?= (int) $task['id'] ?>">
                                        <?= htmlspecialchars($task['title']) ?>
                                    </a>
                                </td>

                                <td>
                                    <?= htmlspecialchars($task['project_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($task['due_date']) ?>
                                </td>

                                <!-- Traduction des statuts de priorité définis dans la table priority_levels de la base de données. -->
                                <td>
                                    <?php
                                    if ($task['priority'] === 'Faible') {
                                        echo htmlspecialchars($translations['task_values']['low']);
                                    } elseif ($task['priority'] === 'Urgente') {
                                        echo htmlspecialchars($translations['task_values']['urgent']);
                                    }
                                    ?>
                                </td>

                                <!-- Traduction des statuts de priorité définis dans la table status_types de la base de données. -->
                                <td>
                                    <?php
                                    if ($task['status'] === 'À faire') {
                                        echo htmlspecialchars($translations['task_values']['todo']);
                                    } elseif ($task['status'] === 'En cours') {
                                        echo htmlspecialchars($translations['task_values']['in_progress']);
                                    } elseif ($task['status'] === 'Terminé') {
                                        echo htmlspecialchars($translations['task_values']['completed']);
                                    }
                                    ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php else: ?>

                <p>
                    <?= htmlspecialchars($translations['dashboard_content']['no_upcoming_tasks']) ?>
                </p>

            <?php endif; ?>
        </section>


        <!-- Liste des projets -->

        <section>
            <h2><?= htmlspecialchars($translations['dashboard_content']['my_projects']) ?></h2>

            <?php if (count($projects) > 0): ?>

                <ul>
                    <?php foreach ($projects as $project): ?>

                        <li>
                            <a href="project.php?mode=view&id=<?= (int) $project['id'] ?>">
                                <?= htmlspecialchars($project['name']) ?>
                            </a>
                        </li>

                    <?php endforeach; ?>
                </ul>

            <?php else: ?>

                <p>
                    <?= htmlspecialchars($translations['dashboard_content']['no_projects']) ?>
                </p>

            <?php endif; ?>
        </section>


        <!-- Bouton manager -->

        <?php if ($isManager): ?>

            <section>
                <h2><?= htmlspecialchars($translations['dashboard_content']['management']) ?></h2>

                <a href="project.php?mode=create">
                    <button type="button">
                        <?= htmlspecialchars($translations['dashboard_content']['new_project']) ?>
                    </button>
                </a>

                <a href="task.php?mode=create">
                    <button type="button">
                        <?= htmlspecialchars($translations['dashboard_content']['new_task']) ?>
                    </button>
                </a>
            </section>

        <?php endif; ?>

    </main>

</body>

</html>
