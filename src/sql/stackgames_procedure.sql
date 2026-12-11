USE stackgame_bd;

DELIMITER //

CREATE PROCEDURE delete_standard_users()
BEGIN
DELETE FROM users
WHERE type_user = 'user';
END //

DELIMITER ;


DELIMITER //

CREATE PROCEDURE clear_user_data()
BEGIN
DELETE FROM player_scores;
END //

DELIMITER ;
