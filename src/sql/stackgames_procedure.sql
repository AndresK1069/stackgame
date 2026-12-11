USE stackgame_bd;

DELIMITER //

CREATE PROCEDURE delete_standard_users()
BEGIN
DELETE FROM users
WHERE type_user = 'user';
END //

DELIMITER ;

