<?php
class GameController {

    public function __construct(PDO $pdo)
    {
    }

    public function showEscapeGame() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        include __DIR__ . "/../view/escape_iut.php";
    }

    public function showEnigme() {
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