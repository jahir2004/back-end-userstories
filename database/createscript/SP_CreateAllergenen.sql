DELIMITER $$

DROP PROCEDURE IF EXISTS SP_CreateAllergenen$$

CREATE PROCEDURE SP_CreateAllergenen(
    IN p_Naam VARCHAR(50),
    IN p_Omschrijving VARCHAR(255)
)
BEGIN
    INSERT INTO Allergeen (
        Naam, 
        Omschrijving
    ) VALUES (
        p_Naam, 
        p_Omschrijving
    );

    SELECT LAST_INSERT_ID() AS New_ID;
END$$

DELIMITER ;
