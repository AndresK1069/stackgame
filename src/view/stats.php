<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';

$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();
?>

<header>
    <a href="/logout">Se déconnecter</a>
</header>

<main>
    <h1>LeaderBoard <?= htmlspecialchars($game['name']) ?></h1>

    <table>
        <thead>
        <tr>
            <th>Classement</th>
            <th>Utilisateur</th>
            <th>nombre de jeux résolus</th>
        </tr>
        </thead>
        <tbody>
            <?php if ($escape_leaderboard === NULL || $escape_leaderboard === []): ?>
                <tr>
                    <td colspan="3">Aucun score enregistré.</td>
                </tr>
            <?php else: ?>
                <?php for ($i = 0; $i < count($escape_leaderboard); $i++): ?>
                    <tr>
                        <td><?= htmlspecialchars($i + 1) ?></td>
                        <td><?= htmlspecialchars($escape_leaderboard[$i]['user']) ?></td>
                        <td><?= htmlspecialchars($escape_leaderboard[$i]['score']) ?></td>
                    </tr>
                <?php endfor; ?>
            <?php endif; ?>
        </tbody>
    </table>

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
        </tbody>
    </table>
</main>

<?php
$footer = new Footer(copyrightText: "StackGame", year: 2026, className: "site-footer");
$footer->render();
?>