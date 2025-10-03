DROP PROCEDURE IF EXISTS SP_GetAllAllergenen;

DELIMITER $$

CREATE PROCEDURE SP_GetAllAllergenen()
BEGIN
    SELECT
        ALGE.ID,
        ALGE.Naam,
        ALGE.Omschrijving
    FROM
        allergeen AS ALGE; -- let op: zonder 's'
END $$

DELIMITER ;
