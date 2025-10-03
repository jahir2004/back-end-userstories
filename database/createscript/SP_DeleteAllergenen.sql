DELIMITER $$

DROP PROCEDURE IF EXISTS SP_DeleteAllergenen$$

CREATE PROCEDURE SP_DeleteAllergenen(
    IN p_ID INT
)
BEGIN
    DELETE FROM allergeen 
    WHERE ID = p_ID;

    SELECT ROW_COUNT() AS affected_rows;
END$$

DELIMITER ;
