DROP PROCEDURE IF EXISTS SP_UpdateAllergenen;

DELIMITER $$

CREATE PROCEDURE SP_UpdateAllergenen(
    IN id_param INT,
    IN naam_param VARCHAR(50),
    IN omschrijving_param VARCHAR(255)
)
BEGIN
    UPDATE allergeen
    SET Naam = naam_param,
        Omschrijving = omschrijving_param
    WHERE Id = id_param;
END$$

DELIMITER ;