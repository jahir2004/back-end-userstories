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

CALL SP_GetAllergenenBYID(1);


DROP PROCEDURE IF EXISTS SP_UpdateAllergenen;

DELIMITER $$

CREATE PROCEDURE SP_UpdateAllergenen(
    IN id INT,
    IN naam VARCHAR(50),
    IN Omschrijving VARCHAR(255)
)

show tables;

BEGIN
    UPDATE allergenen
    SET 
        Naam = naam,
        Omschrijving = Omschrijving,
        DatumGewijzigd = SYSDATE(6)
    WHERE Id = id;

    SELECT ROW_COUNT() AS affected;
END$$

DELIMITER ;

DELIMITER $$

DROP PROCEDURE IF EXISTS SP_DeleteAllergenen$$

CREATE PROCEDURE SP_DeleteAllergenen(IN p_ID INT)
BEGIN
    DECLARE deleted_links INT DEFAULT 0;
    DECLARE deleted_allergenen INT DEFAULT 0;

    DELETE FROM productperallergeen WHERE AllergeenId = p_ID;
    SET deleted_links = ROW_COUNT();

    DELETE FROM allergeen WHERE ID = p_ID;
    SET deleted_allergenen = ROW_COUNT();

    SELECT (deleted_links + deleted_allergenen) AS affected_rows;
END$$

DELIMITER ;

CALL SP_DeleteAllergenen(12);
