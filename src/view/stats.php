<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';

$usersStats ??= [];
$gamesStats ??= [];

$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();
?>

<header>
    <a href="/logout">Se déconnecter</a>
</header>

<main>
    <h1>Statistiques d'utilisation</h1>

    <table>
        <thead>
        <tr>
            <th>utilisateur</th>
            <th>nombre de jeux joués</th>
            <th>nombre de jeux résolus</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($usersStats as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['login']) ?></td>
                <td><?= (int) $row['played'] ?></td>
                <td><?= (int) $row['solved'] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($usersStats)): ?>
            <tr><td colspan="3">Aucun utilisateur pour le moment.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <table>
        <thead>
        <tr>
            <th>jeu</th>
            <th>nombre de fois joué</th>
            <th>nombre de fois résolu</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($gamesStats as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['game_name']) ?></td>
                <td><?= (int) $row['launched'] ?></td>
                <td><?= (int) $row['solved'] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($gamesStats)): ?>
            <tr><td colspan="3">Aucun jeu enregistré.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<?php
$footer = new Footer(copyrightText: "StackGame", year: 2026, className: "site-footer");
$footer->render();
?>