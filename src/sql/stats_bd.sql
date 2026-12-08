USE stackgame_bd;

CREATE TABLE IF NOT EXISTS games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    game_name VARCHAR(100) NOT NULL UNIQUE);

CREATE TABLE IF NOT EXISTS player_scores (
    score_id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT,
    login VARCHAR(100),
    score VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    FOREIGN KEY (login)
    REFERENCES users(login)
    FOREIGN KEY (game_id)
    REFERENCES games(game_id));
