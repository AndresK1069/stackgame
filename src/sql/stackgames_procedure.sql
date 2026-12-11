USE stackgame_bd;

DROP PROCEDURE IF EXISTS delete_standard_users;
DELIMITER //
CREATE PROCEDURE delete_standard_users()
BEGIN
DELETE FROM users
WHERE type_user = 'user';
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS clear_user_data;
DELIMITER //
CREATE PROCEDURE clear_user_data()
BEGIN
DELETE FROM player_scores;
END //
DELIMITER ;