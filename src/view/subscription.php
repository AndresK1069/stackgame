<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/ui_bricks/header.php';
require_once __DIR__ . '/../utils/ui_bricks/footer.php';
require_once __DIR__.'/../utils/core_bricks/form/Form.php';
require_once __DIR__.'/../utils/core_bricks/form/FormElement.php';

$errors    ??= [];
$success   ??= false;
$login     ??= '';
$name      ??= '';
$firstname ??= '';

$header = new Header(title: SITE_NAME, lang: Language::FRENCH->value, stylesheet: BASE_URL . '/assets/style.css');
$header->render();
?>

    <header>
    <a href="/">Accueil</a>
    </header>

<?php
// "#message" : après l'envoi, la page défile directement jusqu'au message de résultat
$form = new Form(action: "/subscribe#message", method: Method::POST, className: "");

$form->addElement(new FormElement(
    name: "login",
    type: ElementType::EMAIL,
    label: "Email",
    value: $login,
    attributes: ["class" => "input", "required" => true]
));

$form->addElement(new FormElement(
    name: "password",
    type: ElementType::PASSWORD,
    label: "Mot de passe",
    attributes: ["class" => "input", "required" => true]
));

$form->addElement(new FormElement(
    name: "password_confirm",
    type: ElementType::PASSWORD,
    label: "Confirmer le mot de passe",
    attributes: ["class" => "input", "required" => true]
));

$form->addElement(new FormElement(
    name: "name",
    type: ElementType::TEXT,
    label: "Nom",
    value: $name,
    attributes: ["class" => "input"]
));

$form->addElement(new FormElement(
    name: "firstname",
    type: ElementType::TEXT,
    label: "Prénom",
    value: $firstname,
    attributes: ["class" => "input"]
));

$form->addElement(new FormElement(
    name: "captcha_image",
    type: ElementType::RAW,
    value: '<img src="/captcha" width="180" height="50" alt="Code de sécurité à recopier">'
));

$form->addElement(new FormElement(
    name: "captcha",
    type: ElementType::TEXT,
    label: "Code de sécurité",
    attributes: ["placeholder" => "code", "maxlength" => "5", "required" => true, "autocomplete" => "off"]
));

$form->addElement(new FormElement(
    name: "submit_btn",
    type: ElementType::SUBMIT,
    value: "S'inscrire",
    attributes: ["class" => "classic-button", "style" => "color: #121212;"]
));

$form->render();
?>

<?php if ($success): ?>
    <div id="message" class="message message-success" role="status">
        Votre inscription est enregistrée, veuillez vous connecter en <a href="/login">cliquant ici</a>.
    </div>
<?php elseif (!empty($errors)): ?>
    <div id="message" class="message message-error" role="alert">
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$footer = new Footer(copyrightText: "StackGame", year: 2026, className: "site-footer");
$footer->render();
?>