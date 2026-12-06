<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';


$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();
?>

<header>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/logout">Se déconnecter</a>
        <a href="/profile">Votre profile</a>
    <?php else: ?>
        <a href="/login">Se connecter</a>
        <a href="/subscribe">Inscription</a>
    <?php endif; ?>
</header>
<main>
    <section class="hero">
        <img class="hero-logo" src="<?= LOGO_URL ?>" width="160" height="160" alt="Logo <?= htmlspecialchars(SITE_NAME) ?>">
        <h1><?= htmlspecialchars(SITE_NAME) ?></h1>
        <p class="description">Jeux, défis et énigmes : relève-les tous.</p>
    </section>

<?php if (isset($_SESSION['user_id'])): ?>
    <h3>Voici nos jeux disponibles :</h3>
    <ul>
        <li><a href="/escape-iut">Lancer le mini escape game (Plan de l'IUT)</a></li>
    </ul>
<?php else: ?>
    <p class="hero-cta">
        <a class="classic-button" href="/login">Se connecter</a>
        <a class="classic-button classic-button-secondary" href="/subscribe">Créer un compte</a>
    </p>
<?php endif; ?>
</main>

<?php
$footer = new Footer(copyrightText: "StackGame", year: 2026, className: "site-footer");
$footer->render();
?>