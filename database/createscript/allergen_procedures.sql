USE jamin;

-- SP: Get allergen by ID
DELIMITER //

DROP PROCEDURE IF EXISTS SP_GetAllergenenBYID//

CREATE PROCEDURE SP_GetAllergenenBYID(IN p_Id INT)
BEGIN
    SELECT
        a.Id,
        a.Naam,
        a.Omschrijving
    FROM Allergeen a
    WHERE a.Id = p_Id AND a.IsActief = 1;
END //

DELIMITER ;

-- SP: Create new allergen
DELIMITER //

DROP PROCEDURE IF EXISTS SP_CreateAllergenen//

CREATE PROCEDURE SP_CreateAllergenen(
    IN p_Naam VARCHAR(100),
    IN p_Omschrijving VARCHAR(255)
)
BEGIN
    INSERT INTO Allergeen (Naam, Omschrijving, IsActief)
    VALUES (p_Naam, p_Omschrijving, 1);
    
    SELECT LAST_INSERT_ID() AS New_ID;
END //

DELIMITER ;

-- SP: Update allergen
DELIMITER //

DROP PROCEDURE IF EXISTS SP_UpdateAllergenen//

CREATE PROCEDURE SP_UpdateAllergenen(
    IN p_Id INT,
    IN p_Naam VARCHAR(100),
    IN p_Omschrijving VARCHAR(255)
)
BEGIN
    UPDATE Allergeen
    SET Naam = p_Naam,
        Omschrijving = p_Omschrijving
    WHERE Id = p_Id;
    
    SELECT ROW_COUNT() AS affected_rows;
END //

DELIMITER ;

-- SP: Delete allergen
DELIMITER //

DROP PROCEDURE IF EXISTS SP_DeleteAllergenen//

CREATE PROCEDURE SP_DeleteAllergenen(IN p_Id INT)
BEGIN
    DELETE FROM Allergeen WHERE Id = p_Id;
    
    SELECT ROW_COUNT() AS affected_rows;
END //

DELIMITER ;
