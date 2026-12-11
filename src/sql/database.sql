DROP DATABASE IF EXISTS stackgame_bd;
CREATE DATABASE IF NOT EXISTS stackgame_bd;
USE stackgame_bd;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(50) DEFAULT NULL,
    firstname VARCHAR(50) DEFAULT NULL,
    type_user ENUM('user', 'adminsys', 'adminweb') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_login CHECK (TRIM(login) <> ''),
    CONSTRAINT chk_name CHECK (TRIM(name) <> ''),
    CONSTRAINT chk_firstname CHECK (TRIM(firstname) <> ''));

CREATE TABLE IF NOT EXISTS games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    game_name VARCHAR(100) NOT NULL UNIQUE,
    scoremax INT NOT NULL);

CREATE TABLE IF NOT EXISTS player_scores (
    score_id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    login VARCHAR(100) NOT NULL,
    score BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_scores_login FOREIGN KEY (login)
    REFERENCES users(login)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
    CONSTRAINT fk_scores_game FOREIGN KEY (game_id)
    REFERENCES games(game_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE);
