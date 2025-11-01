use laravel3;
DROP PROCEDURE IF EXISTS SP_GetAllergenenBYID;

DELIMITER $$

CREATE PROCEDURE SP_GetAllergenenBYID(
    IN id_param INT
)
BEGIN
    SELECT Id 
          ,Naam
          ,Omschrijving
    FROM allergeen
    WHERE Id = id_param;
END$$

DELIMITER ;