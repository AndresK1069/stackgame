<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';

$flash ??= null;

$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();

?>
    <header>
        <a href="/logout">Se déconnecter</a>
    </header>

    <details class="adminsys-delete"<?= $flash !== null ? ' open' : '' ?>>
        <summary>Supprimer utilisateur</summary>

        <form action="/adminsys/delete-all" method="post">
            <p>Supprimer <strong>tous</strong> les utilisateurs standards (les comptes administrateurs sont conservés).</p>
            <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Êtes-vous sûr ? Cette action supprimera définitivement tous les utilisateurs standards.');">
                Supprimer tous les utilisateurs standards
            </button>
        </form>

        <form action="/adminsys/delete-user" method="post">
            <label for="delete-login">Ou supprimer un utilisateur précis : saisissez son login</label>
            <input id="delete-login" type="text" name="login" placeholder="ex: johndoe@example.com" required autocomplete="off">
            <button type="submit" class="btn btn-danger">Supprimer cet utilisateur</button>
        </form>
    </details>

    <?php if ($flash !== null): ?>
        <div class="message message-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
            <?= htmlspecialchars($flash['text'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <main>
        <h2>Live Updates</h2>
        <div id="content">
            Loading...
        </div>
    </main>

<?php
$footer = new Footer(copyrightText: "StackGame", year: 2026, className: "site-footer");
$footer->render();
?>