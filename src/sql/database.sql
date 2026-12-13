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

-- CREATE TABLE IF NOT EXISTS game_launches (
--     launch_id INT AUTO_INCREMENT PRIMARY KEY,
--     game_id INT NOT NULL,
--     login VARCHAR(100) NOT NULL,
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     CONSTRAINT fk_launches_login FOREIGN KEY (login)
--     REFERENCES users(login)
--     ON UPDATE CASCADE
--     ON DELETE CASCADE,
--     CONSTRAINT fk_launches_game FOREIGN KEY (game_id)
--     REFERENCES games(game_id)
--     ON UPDATE CASCADE
--     ON DELETE CASCADE);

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

-- INSERT INTO users (login, password, name, firstname, type_user) VALUES
--     ('adminweb', UPPER(MD5('adminweb')), 'Admin', 'Web', 'adminweb'),
--     ('adminsys', UPPER(MD5('adminsys')), 'Admin', 'Sys', 'adminsys')
-- ON DUPLICATE KEY UPDATE
--     password = VALUES(password),
--     type_user = VALUES(type_user);


-- INSERT INTO games (game_name, scoremax) VALUES
--     ('Escape IUT', 8)
-- ON DUPLICATE KEY UPDATE
--     scoremax = VALUES(scoremax);