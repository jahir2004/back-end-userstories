CREATE DATABASE laravel_be;

DELETE FROM migrations WHERE migration LIKE '%create_sessions_table%';

DELETE FROM migrations WHERE migration LIKE '%create_sessions_table%';

USE laravel_be;

DROP TABLE sessions;


DROP PROCEDURE IF EXISTS SP_GetAllAllergenen;

DELIMITER $$

CREATE PROCEDURE SP_GetAllAllergenen()
BEGIN

    SELECT ALGE.Id
          ,ALGE.Naam
          ,ALGE.Omschrijving
    FROM Allergeen as ALGE;

END$$

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_CreateAllergeen;

DELIMITER $$

CREATE PROCEDURE sp_CreateAllergeen(
    IN p_name         VARCHAR(50)
   ,IN p_description  VARCHAR(255)
)
BEGIN

    INSERT INTO Allergeen(
        naam
       ,omschrijving 
    )
    VALUES (p_name, p_description);

    SELECT LAST_INSERT_ID() AS new_id;

END$$

DELIMITER ;