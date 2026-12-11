<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';
require_once __DIR__ . '/../controller/pdo.php';
require_once __DIR__.'/../utils/core_bricks/form/Form.php';
require_once __DIR__.'/../utils/core_bricks/form/FormElement.php';

$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();

?>
    <header>
        <a href="/logout">Se déconnecter</a>
    </header>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flush_user_table'])) {
    flush_user_table();
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$form = new Form("", Method::POST, "adminsys-bd-control-form");
$form->addElement(new FormElement(
        name: "flush_user_table",
        type: ElementType::SUBMIT,
        value: "Supprimer tous les utilisateurs standards",
        attributes: ["class" => "btn btn-primary"]
));
$form->render();

?>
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