<?php
class UserController {
    private const ESCAPE_GAME_NAME = 'Escape IUT';

    private UserModel $user_model;
    private GameModel $game_model;

    public function __construct(PDO $pdo)
    {
        $this->user_model = new UserModel($pdo);
        $this->game_model = new GameModel($pdo);
    }

    public function index() {
        include __DIR__ . "/../view/homepage.php";
    }

    public function showLogin() {
        include __DIR__ . "/../view/authentification.php";
    }

    public function showStats(): void {
        $this->requireRole('adminweb');

        $usersStats = $this->game_model->get_users_stats();
        $gamesStats = $this->game_model->get_games_stats();
        include __DIR__ . "/../view/stats.php";
    }

    public function showSubscribe() {
        include __DIR__ . "/../view/subscription.php";
    }

    public function showProfile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }

        $user = $this->user_model->get_user_from_id($_SESSION['user_id']);
        include __DIR__ . "/../view/profile.php";
    }

    public function showAdminSys(): void {
        $this->requireRole('adminsys');

        // Message laissé par la dernière action (suppression), affiché une seule fois
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        include __DIR__ . "/../view/adminsys.php";
    }

    public function deleteStandardUsers(): void {
        $this->requireRole('adminsys');

        $count = $this->user_model->delete_standard_users();
        $this->flash('success', $count . ' utilisateur(s) standard(s) supprimé(s).');
        header('Location: /adminsys');
        exit;
    }

    public function deleteUser(): void {
        $this->requireRole('adminsys');

        $login = strtolower(trim($_POST['login'] ?? ''));
        $type = $login === '' ? null : $this->user_model->get_type_from_login($login);

        if ($login === '') {
            $this->flash('error', "Veuillez saisir le login de l'utilisateur à supprimer.");
        }
        elseif ($type === null) {
            $this->flash('error', "Aucun utilisateur n'existe avec le login « " . $login . " ».");
        }
        elseif ($type !== 'user') {
            $this->flash('error', "Le compte « " . $login . " » est un compte administrateur : il ne peut pas être supprimé.");
        }
        elseif ($this->user_model->delete_standard_user($login)) {
            $this->flash('success', "L'utilisateur « " . $login . " » a été supprimé : il n'existe plus.");
        }
        else {
            $this->flash('error', "La suppression de « " . $login . " » a échoué.");
        }

        header('Location: /adminsys');
        exit;
    }

    private function flash(string $type, string $text): void {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    public function submitLogin() {
        $login = strtolower(trim($_POST['login'] ?? ''));
        $pwd = $_POST['password'] ?? '';

        $user = $this->get_user_from_login_password($login, $pwd);

        if ($user === false || $user === null) {
            $error = "Identifiant ou mot de passe incorrect.";
            include __DIR__ . "/../view/authentification.php";
            return;
        }

        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_pwd'] = $user['password'];

        // Chaque rôle est envoyé vers sa page (le rôle vient de la colonne type_user)
        $destination = match ($user['type_user']) {
            'adminsys' => '/adminsys',
            'adminweb' => '/stats',
            default    => '/profile',
        };
        header('Location: ' . $destination);
        exit;
    }

    public function submitLogout() {
        $_SESSION = [];
        session_destroy();
        header('Location: /');
        exit;
    }

    public function submitSubscribe() {
        $captchaOk = $this->validate_captcha();

        $login = strtolower(trim($_POST['login'] ?? ''));
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');

        $errors = $this->validate_subscription($login, $password, $passwordConfirm, $name, $firstname);

        if (!$captchaOk) {
            $errors[] = "Le code de sécurité est incorrect.";
        }

        if (empty($errors) && $this->user_model->login_exists($login)) {
            $errors[] = "Un compte existe déjà avec cet email.";
        }

        if (empty($errors) && !$this->user_model->add_user($login, $password, $name, $firstname)) {
            $errors[] = "Impossible de créer le compte, veuillez réessayer.";
        }

        $success = empty($errors);
        if ($success) {
            // Compte créé : on vide le formulaire, la page affiche le lien vers la connexion
            $login = $name = $firstname = '';
        }

        include __DIR__ . "/../view/subscription.php";
    }

    public function createCaptcha() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) { $code .= $chars[random_int(0, strlen($chars) - 1)]; }

        $_SESSION['captcha'] = $code;

        // Toute sortie parasite (espace, avertissement PHP...) corromprait l'image : on la supprime
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Cache-Control: no-store, no-cache, must-revalidate');

        // Image PNG si l'extension GD est installée, sinon image SVG (aucune extension requise)
        if (function_exists('imagecreatetruecolor')) {
            $this->captcha_png($code);
        } else {
            $this->captcha_svg($code);
        }
        exit;
    }

    private function captcha_png(string $code): void {
        $width = 180;
        $height = 50;
        $image = imagecreatetruecolor($width, $height);

        $backgroundColor = imagecolorallocate($image, 244, 244, 244);
        $textColor = imagecolorallocate($image, 30, 30, 30);
        $pointsColor = imagecolorallocate($image, 150, 150, 150);

        imagefilledrectangle($image, 0, 0, $width, $height, $backgroundColor);

        for ($i = 0; $i < 150; $i++) {
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $pointsColor);
        }

        for ($i = 0; $i < strlen($code); $i++) {
            $x = 22 + ($i * 30);
            $y = random_int(12, 22);
            imagestring($image, 5, $x, $y, $code[$i], $textColor);
        }

        header('Content-Type: image/png');
        imagepng($image);
    }

    private function captcha_svg(string $code): void {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="180" height="50" viewBox="0 0 180 50">';
        $svg .= '<rect width="180" height="50" fill="#f4f4f4"/>';

        for ($i = 0; $i < 6; $i++) {
            $svg .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#969696" stroke-width="1"/>',
                random_int(0, 180), random_int(0, 50), random_int(0, 180), random_int(0, 50)
            );
        }

        for ($i = 0; $i < strlen($code); $i++) {
            $x = 16 + ($i * 30);
            $y = random_int(32, 40);
            $svg .= sprintf(
                '<text x="%d" y="%d" font-family="monospace" font-size="28" font-weight="bold" fill="#1e1e1e" transform="rotate(%d %d %d)">%s</text>',
                $x, $y, random_int(-20, 20), $x, $y, $code[$i]
            );
        }

        header('Content-Type: image/svg+xml; charset=utf-8');
        echo $svg . '</svg>';
    }

    private function validate_captcha(): bool {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        $userCaptcha = strtoupper(trim($_POST['captcha'] ?? ''));
        $captcha = $_SESSION['captcha'] ?? '';

        // Un code ne sert qu'une fois
        unset($_SESSION['captcha']);

        // Sans code généré, la saisie vide ne doit pas être acceptée
        return $captcha !== '' && hash_equals($captcha, $userCaptcha);
    }

    private function validate_subscription(string $login, string $password, string $passwordConfirm, string $name, string $firstname): array {
        $errors = [];

        if (!str_contains($login, '@') || strlen($login) > 100) {
            $errors[] = "Veuillez saisir une adresse email valide (100 caractères maximum).";
        }

        if (trim($password) === ''
            || strlen($password) < 8 || strlen($password) > 72
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/\d/', $password)
            || !preg_match('/[^a-zA-Z\d]/', $password)) {
            $errors[] = "Le mot de passe doit contenir de 8 à 72 caractères, avec une minuscule, une majuscule, un chiffre et un caractère spécial.";
        }

        if (!hash_equals($password, $passwordConfirm)) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        if ($name === '' || $firstname === '') {
            $errors[] = "Le nom et le prénom sont obligatoires.";
        }
        elseif (strlen($name) > 50 || strlen($firstname) > 50) {
            $errors[] = "Le nom et le prénom ne doivent pas dépasser 50 caractères.";
        }

        return $errors;
    }

    private function get_user_from_login_password(string $login, string $password) {
        return $this->user_model->get_user_from_login_password($login, $password);
    }

    private function requireRole(string $role): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user = $this->user_model->get_user_from_id((int) $_SESSION['user_id']);
        if ($user === null || $user['type_user'] !== $role) {
            header('Location: /login');
            exit;
        }
    }

    public function showEscapeGame(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Chaque ouverture de la page est une nouvelle partie. Seuls les joueurs standards sont comptés.
        unset($_SESSION['escape_play']);
        $user = $this->user_model->get_user_from_id((int) $_SESSION['user_id']);
        $game = $this->game_model->get_game_by_name(self::ESCAPE_GAME_NAME);

        if ($user !== null && $user['type_user'] === 'user' && $game !== null) {
            $this->game_model->add_launch((int) $game['game_id'], $user['login']);
            $_SESSION['escape_play'] = ['game_id' => (int) $game['game_id'], 'score' => (int) $game['scoremax']];
        }

        include __DIR__ . "/../view/escape_iut.php";
    }

    /** Appelée par le navigateur quand les 8 énigmes sont résolues : enregistre le score. */
    public function finishEscapeGame(): void {
        header('Content-Type: application/json');

        $play = $_SESSION['escape_play'] ?? null;
        $user = isset($_SESSION['user_id']) ? $this->user_model->get_user_from_id((int) $_SESSION['user_id']) : null;

        if ($play === null || $user === null || $user['type_user'] !== 'user') {
            http_response_code(403);
            echo json_encode(['ok' => false]);
            return;
        }

        // Une partie ne s'enregistre qu'une seule fois
        unset($_SESSION['escape_play']);
        $this->game_model->add_score($play['game_id'], $user['login'], $play['score']);

        echo json_encode(['ok' => true, 'score' => $play['score']]);
    }

    public function showEnigme(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $allowedZones = ['ba1', 'ba2', 'ba3', 'ba4', 'ba5', 'ba6', 'ba7', 'ba8'];
        $zone = in_array($_GET['zone'] ?? '', $allowedZones, true) ? $_GET['zone'] : 'ba1';

        include __DIR__ . "/../view/enigme.php";
    }
}
?>