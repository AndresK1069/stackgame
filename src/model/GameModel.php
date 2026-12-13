<?php
class GameModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function get_game_by_name(string $name) {
        $req = $this->pdo->prepare('select game_id, game_name, scoremax from games where game_name = :name');
        $req->bindValue(':name', $name, PDO::PARAM_STR);
        $req->execute();

        return $req->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    
    public function add_score(int $gameId, string $login, int $score) {
        try {
            $req = $this->pdo->prepare('insert into player_scores (game_id, login, score) values (:game_id, :login, :score)');
            $req->bindValue(':game_id', $gameId, PDO::PARAM_INT);
            $req->bindValue(':login', $login, PDO::PARAM_STR);
            $req->bindValue(':score', $score, PDO::PARAM_INT);
            $req->execute();
            return True;
        }
        catch (PDOException $e) {
            error_log("Error adding score: " . $e->getMessage());
            return False;
        }
    }

    public function get_escape_leaderboard(string $game_id, string $order) {
        $req = $this->pdo->prepare("select login as user, score from player_scores where game_id = :game_id order by score :order");
        $req->bindValue(':game_id', $game_id, PDO::PARAM_STR);
        $req->bindValue(':order', $order, PDO::PARAM_STR);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    
    // public function get_users_stats() {
    //     $req = $this->pdo->query(
    //         "select u.login,
    //             (select count(*) from games g
    //                 where exists (select 1 from game_launches l where l.login = u.login and l.game_id = g.game_id)
    //                    or exists (select 1 from player_scores s where s.login = u.login and s.game_id = g.game_id)) as played,
    //             (select count(*) from games g
    //                 where exists (select 1 from player_scores s where s.login = u.login and s.game_id = g.game_id)) as solved
    //          from users u
    //          where u.type_user = 'user'
    //          order by u.login"
    //     );
    //     return $req->fetchAll(PDO::FETCH_ASSOC);
    // }

    
    // public function get_games_stats() {
    //     $req = $this->pdo->query(
    //         "select g.game_name,
    //             (select count(*) from game_launches l where l.game_id = g.game_id) as launched,
    //             (select count(*) from player_scores s where s.game_id = g.game_id) as solved
    //          from games g
    //          order by g.game_name"
    //     );
    //     return $req->fetchAll(PDO::FETCH_ASSOC);
    // }
}
?>