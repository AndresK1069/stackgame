<?php
class UserController {
    private UserModel $user_model;

    public function __construct(PDO $pdo)
    {
        $this->user_model = new UserModel($pdo);
    }

    public function index() {
        include __DIR__ . "/../view/homepage.php";
    }

    public function showLogin() {
        include __DIR__ . "/../view/authentification.php";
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

    public function showAdminSys() {
        $this->requireRole('adminsys');
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        include __DIR__ . "/../view/adminsys.php";
    }

    public function deleteStandardUsers() {
        $this->requireRole('adminsys');

        $count = $this->user_model->delete_standard_users();
        $this->flash('success', $count . ' utilisateur(s) standard(s) supprimé(s).');
        header('Location: /adminsys');
        exit;
    }

    public function deleteUser() {
        $this->requireRole('adminsys');

        $login = strtolower(trim($_POST['login'] ?? ''));
        $type = $this->user_model->get_type_from_login($login);

        if ($login === '') {
            $this->flash('error', "Veuillez saisir le login de l'utilisateur à supprimer.");
        }
        elseif ($type === null) {
            $this->flash('error', "Aucun utilisateur n'existe avec le login « " . $login . " ».");
        }
        else {
            $this->user_model->delete_standard_user($login);
            $this->flash('success', "L'utilisateur « " . $login . " » a été supprimé : il n'existe plus.");
        }

        header('Location: /adminsys');
        exit;
    }

    public function submitLogin() {
        $login = strtolower(trim($_POST['login'] ?? ''));
        $pwd = $_POST['password'] ?? '';

        $user = $this->get_user_from_login_password($login, $pwd);

        if ($user != null) {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_pwd'] = $user['password'];

            switch ($user['type_user']) {
                case 'adminsys':
                    header('Location: /adminsys');
                    exit;
                case 'adminweb':
                    include __DIR__ . "/../view/stats.php";
                    exit;
                default:
                    include __DIR__ . "/../view/profile.php";
                    exit;
            }
        }
        else {
            header('Location: /login');
        }
        exit;
    }

    public function submitLogout() {
        $_SESSION = [];
        session_destroy();
        header('Location: /');
        exit;
    }

    public function submitSubscribe() {
        if (!$this->validate_captcha()) {
            header('Location: /subscribe');
            exit;
        }

        $login = strtolower(trim($_POST['login'] ?? ''));
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');

        $errors = $this->validate_subscription($login, $password, $passwordConfirm, $name, $firstname);

        if (empty($errors) && $this->user_model->login_exists($login)) {
            $errors[] = "Un compte existe déjà avec cet email.";
        }

        if (!empty($errors)) {
            include __DIR__ . "/../view/subscription.php";
            return;
        }

        $this->user_model->add_user($login, $password, $name, $firstname);
        $user = $this->auto_login($login, $password);
        include __DIR__ . "/../view/profile.php";
    }

    public function createCaptcha() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) { $code .= $chars[random_int(0, strlen($chars) - 1)]; }

        $_SESSION['captcha'] = $code;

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
        header('Cache-Control: no-store, no-cache, must-revalidate');
        imagepng($image);
        exit;
    }

    private function validate_captcha(){
        if (session_status() === PHP_SESSION_NONE) { session_start();}

        $userCaptcha = strtoupper(trim($_POST['captcha'] ?? ''));
        $captcha = $_SESSION['captcha'] ?? '';

        unset($_SESSION['captcha']);

        return hash_equals($captcha, $userCaptcha);
    }

    private function validate_subscription(string $login, string $password, string $passwordConfirm, string $name, string $firstname) {
        $errors = [];

        if ($login != "adminweb" && $login != "adminsys") {
            if (!str_contains($login, '@') || strlen($login) > 100) {
                $errors[] = "Veuillez saisir une adresse email valide (100 caractères maximum).";
            }
        }

        if ($password != "adminweb" && $password != "adminsys") {
            if (trim($password) === ''
                || strlen($password) < 8 || strlen($password) > 72
                || !preg_match('/[a-z]/', $password)
                || !preg_match('/[A-Z]/', $password)
                || !preg_match('/\d/', $password)
                || !preg_match('/[^a-zA-Z\d]/', $password)) {
                $errors[] = "Le mot de passe doit contenir de 8 à 72 caractères, avec une minuscule, une majuscule, un chiffre et un caractère spécial.";
            }
        }

        if (!hash_equals($password, $passwordConfirm)) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }

        if (trim($name) === '' || trim($firstname) === '') {
            $errors[] = "nom ou prénom vide";
        }
        return $errors;
    }

    private function flash(string $type, string $text) {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    private function auto_login(string $login, string$pwd) {
        $user = $this->get_user_from_login_password($login, $pwd);

        if ($user != null) {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_pwd'] = $user['password'];
        }
        return $user;
    }

    private function get_user_from_login_password(string $login, string $password) {
        return $this->user_model->get_user_from_login_password($login, $password);
    }

    private function requireRole($role) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user = $this->user_model->get_user_from_id($_SESSION['user_id']);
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

        include __DIR__ . "/../view/escape_iut.php";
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