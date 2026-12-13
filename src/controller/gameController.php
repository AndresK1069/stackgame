<?php
class GameController {
    private const ESCAPE_GAME_NAME = 'Escape IUT';
    private UserModel $user_model;
    private GameModel $game_model;


    public function __construct(PDO $pdo)
    {
        $this->user_model = new UserModel($pdo);
        $this->game_model = new GameModel($pdo);
    }

    public function showStats() {
        $this->requireRole('adminweb');

        $game = $this->game_model->get_game_by_name(self::ESCAPE_GAME_NAME);
        // if ($game['scoremax'] != 0) {
        //     $score_max = $game['scoremax'];
        // }
        $escape_leaderboard = $this->build_leaderboard("desc");

        include __DIR__ . "/../view/stats.php";
    }

    public function showEscapeGame() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        include __DIR__ . "/../view/escape_iut.php";
    }

    public function saveResult() {
        header('Content-Type: application/json');

        $user = $this->user_model->get_user_from_id($_SESSION['user_id']);
        $data  = json_decode(file_get_contents('php://input'), true);
        $temps_total = filter_var($data['temps_total'] ?? null, FILTER_VALIDATE_INT);
        $game = $this->game_model->get_game_by_name(self::ESCAPE_GAME_NAME);

        $this->game_model->add_score($game['game_id'], $user['login'], $temps_total);

        echo json_encode(['ok' => true, 'score' => $temps_total]);
    }

    public function showEnigme() {
        $allowedZones = ['ba1', 'ba2', 'ba3', 'ba4', 'ba5', 'ba6', 'ba7', 'ba8'];
        $zone = in_array($_GET['zone'] ?? '', $allowedZones, true) ? $_GET['zone'] : 'ba1';

        include __DIR__ . "/../view/enigme.php";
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

    private function build_leaderboard(string $order) {
        $game = $this->game_model->get_game_by_name(self::ESCAPE_GAME_NAME);
        $leaderboard = $this->game_model->get_escape_leaderboard($game['game_id'], $order);
        return $leaderboard;
    }
}
?>