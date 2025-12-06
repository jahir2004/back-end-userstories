-- =====================================================
-- JAMIN DATABASE - STORED PROCEDURES
-- User Story 1 & 2
-- =====================================================

USE jamin;

-- =====================================================
-- USER STORY 1 - LEVERANCIERS OVERZICHT
-- =====================================================

-- SP: Get all active leveranciers with product count sorted by product count DESC
-- Used for Wireframe-01
DELIMITER //

DROP PROCEDURE IF EXISTS SP_GetLeveranciersOverzicht//

CREATE PROCEDURE SP_GetLeveranciersOverzicht()
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier ppl ON l.Id = ppl.LeverancierId AND ppl.IsActief = 1
    WHERE l.IsActief = 1
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC;
END //

DELIMITER ;

-- =====================================================

-- SP: Get products delivered by specific leverancier with magazine info
-- Used for Wireframe-02 (Scenario_01 - Success case)
DELIMITER //

DROP PROCEDURE IF EXISTS SP_GetGeleverdeProdukten//

CREATE PROCEDURE SP_GetGeleverdeProdukten(IN p_LeverancierId INT)
BEGIN
    SELECT 
        ppl.Id,
        ppl.ProductId,
        p.Naam AS ProductNaam,
        p.Barcode,
        m.AantalAanwezig AS AantalInMagazijn,
        m.VerpakkingsEenheid,
        MAX(ppl.DatumLevering) AS LaasteLevering,
        ppl.DatumEerstVolgendeLevering
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    INNER JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId 
        AND ppl.IsActief = 1
        AND p.IsActief = 1
    GROUP BY ppl.ProductId, p.Naam, p.Barcode, m.AantalAanwezig, m.VerpakkingsEenheid
    ORDER BY m.AantalAanwezig DESC;
END //

DELIMITER ;

-- =====================================================

-- SP: Check if leverancier has products
-- Helper for Scenario_02 (No products case)
DELIMITER //

DROP PROCEDURE IF EXISTS SP_LeverancierHeeftProducten//

CREATE PROCEDURE SP_LeverancierHeeftProducten(IN p_LeverancierId INT)
BEGIN
    SELECT COUNT(DISTINCT ppl.ProductId) AS ProductCount
    FROM ProductPerLeverancier ppl
    WHERE ppl.LeverancierId = p_LeverancierId 
        AND ppl.IsActief = 1;
END //

DELIMITER ;

-- =====================================================
-- USER STORY 2 - TOEVOEGEN ZENDINGEN
-- =====================================================

-- SP: Add new product delivery and update magazine stock
-- Used for Wireframe-04 (Scenario_01 - Success case)
DELIMITER //

DROP PROCEDURE IF EXISTS SP_AddProductDelivery//

CREATE PROCEDURE SP_AddProductDelivery(
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_AantalProdukten INT,
    IN p_DatumEerstVolgende DATE
)
BEGIN
    DECLARE v_IsProductActive INT;
    
    -- Check if product is active
    SELECT IsActief INTO v_IsProductActive 
    FROM Product 
    WHERE Id = p_ProductId;
    
    -- If product is not active, throw error
    IF v_IsProductActive = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Het product wordt niet meer geproduceerd';
    END IF;
    
    -- Insert new delivery record
    INSERT INTO ProductPerLeverancier 
    (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering)
    VALUES (p_LeverancierId, p_ProductId, CURDATE(), p_AantalProdukten, p_DatumEerstVolgende);
    
    -- Update magazine stock
    UPDATE Magazijn 
    SET AantalAanwezig = AantalAanwezig + p_AantalProdukten
    WHERE ProductId = p_ProductId;
END //

DELIMITER ;

-- =====================================================

-- SP: Get product details for delivery form
DELIMITER //

DROP PROCEDURE IF EXISTS SP_GetProductForDelivery//

CREATE PROCEDURE SP_GetProductForDelivery(
    IN p_ProductId INT,
    IN p_LeverancierId INT
)
BEGIN
    SELECT 
        p.Id,
        p.Naam,
        l.Naam AS LeverancierNaam,
        l.ContactPersoon,
        l.Mobiel,
        m.AantalAanwezig,
        m.VerpakkingsEenheid,
        p.IsActief
    FROM Product p
    INNER JOIN Magazijn m ON p.Id = m.ProductId
    CROSS JOIN Leverancier l
    WHERE p.Id = p_ProductId 
        AND l.Id = p_LeverancierId;
END //

DELIMITER ;

-- =====================================================

-- SP: Validate product before delivery
DELIMITER //

DROP PROCEDURE IF EXISTS SP_ValidateProductForDelivery//

CREATE PROCEDURE SP_ValidateProductForDelivery(IN p_ProductId INT)
BEGIN
    SELECT 
        p.Id,
        p.Naam,
        p.IsActief
    FROM Product p
    WHERE p.Id = p_ProductId;
END //

DELIMITER ;
