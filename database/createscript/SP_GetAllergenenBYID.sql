DROP PROCEDURE IF EXISTS SP_GetAllergenenBYID;

DELIMITER $$

CREATE PROCEDURE SP_GetAllergenenBYID(
    IN id_param INT
)

BEGIN
    SELECT  
            Id
          , Naam
          , Omschrijving
    FROM allergeen
    WHERE id = id_param;
END$$

DELIMITER ;