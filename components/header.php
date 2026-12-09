<!--Menu de navigation
en-tête de la page web-->

<?php
//Valeurs par défaut
$showIndex = $showIndex ?? false;
$showDashboard = $showDashboard ?? false;
$showProjects = $showProjects ?? false;
$showTasks = $showTasks ?? false;
$showProfile = $showProfile ?? false;
$showAuth = $showAuth ?? false;
$showLogout = $showLogout ?? false;
?>

<header>
    <h1>TeamBoard</h1>
    <nav>
        <?php if ($showIndex == true) { ?>
            <a href="index.php"><?= htmlspecialchars($translations['nav']['home']) ?></a>
        <?php } ?>

        <?php if ($showDashboard == true) { ?>
            <a href="dashboard.php">
                <?= htmlspecialchars($translations['nav']['dashboard']) ?>
            </a>
        <?php } ?>

        <?php if ($showProjects == true) { ?>
            <a href="project.php?mode=list">
                <?= htmlspecialchars($translations['nav']['projects']) ?>
            </a>
        <?php } ?>

        <?php if ($showTasks == true) { ?>
            <a href="task.php?mode=list">
                <?= htmlspecialchars($translations['nav']['tasks']) ?>
            </a>
        <?php } ?>

        <?php if ($showProfile == true) { ?>
            <a href="profile.php">
                <?= htmlspecialchars($translations['nav']['profile']) ?>
            </a>
        <?php } ?>

        <?php if ($showAuth == true) { ?>
            <a href="auth.php?mode=login">
                <?= htmlspecialchars($translations['nav']['login']) ?>
            </a>

            <a href="auth.php?mode=register">
                <?= htmlspecialchars($translations['nav']['register']) ?>
            </a>
        <?php } ?>

        <?php if ($showLogout == true) { ?>
            <a href="logout.php">
                <?= htmlspecialchars($translations['nav']['logout']) ?>
            </a>
        <?php } ?>

    </nav>

    <!-- Choix de la langue -->
    <form method="POST" action="set-language.php">

        <label for="language">
            <?= htmlspecialchars($translations['choose_language']) ?>
        </label>

        <select name="language" id="language">

            <option value="fr"
                <?php if ($lang === 'fr') { ?>
                selected
                <?php } ?>>
                Français
            </option>

            <option value="en"
                <?php if ($lang === 'en') { ?>
                selected
                <?php } ?>>
                English
            </option>

        </select>

        <button type="submit">
            <?= htmlspecialchars($translations['change_language']) ?>
        </button>

    </form>
</header>
