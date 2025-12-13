-- =====================================================
-- JAMIN DATABASE - CREATE SCRIPT
-- User Story 1 & 2 - Leveranciers en Zendingen
-- =====================================================

-- Drop existing database to start fresh
DROP DATABASE IF EXISTS jamin;

-- Create database
CREATE DATABASE IF NOT EXISTS jamin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jamin;

-- =====================================================
-- TABLE: sessions (Laravel requirement)
-- =====================================================
CREATE TABLE sessions (
    id varchar(255) NOT NULL,
    user_id bigint unsigned NULL,
    ip_address varchar(45) NULL,
    user_agent text NULL,
    payload longtext NOT NULL,
    last_activity int NOT NULL,
    PRIMARY KEY (id),
    KEY sessions_user_id_index (user_id),
    KEY sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: cache (Laravel requirement)
-- =====================================================
CREATE TABLE cache (
    `key` varchar(255) NOT NULL,
    `value` mediumtext NOT NULL,
    `expiration` int NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: cache_locks (Laravel requirement)
-- =====================================================
CREATE TABLE cache_locks (
    `key` varchar(255) NOT NULL,
    `owner` varchar(255) NOT NULL,
    `expiration` int NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: Leverancier
-- =====================================================
CREATE TABLE IF NOT EXISTS Leverancier (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Naam VARCHAR(100) NOT NULL,
    ContactPersoon VARCHAR(100) NOT NULL,
    LeverancierNummer VARCHAR(20) NOT NULL UNIQUE,
    Mobiel VARCHAR(20),
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- =====================================================
-- TABLE: Product
-- =====================================================
CREATE TABLE IF NOT EXISTS Product (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Naam VARCHAR(100) NOT NULL,
    Barcode VARCHAR(20) UNIQUE,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- =====================================================
-- TABLE: Allergeen
-- =====================================================
CREATE TABLE IF NOT EXISTS Allergeen (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Naam VARCHAR(100) NOT NULL,
    Omschrijving VARCHAR(255),
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- =====================================================
-- TABLE: ProductPerAllergeen
-- =====================================================
CREATE TABLE IF NOT EXISTS ProductPerAllergeen (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    ProductId INT NOT NULL,
    AllergeenId INT NOT NULL,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE,
    FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id) ON DELETE CASCADE
);

-- =====================================================
-- TABLE: Magazijn
-- =====================================================
CREATE TABLE IF NOT EXISTS Magazijn (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    ProductId INT NOT NULL UNIQUE,
    VerpakkingsEenheid DECIMAL(5,2) NOT NULL,
    AantalAanwezig INT,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE
);

-- =====================================================
-- TABLE: ProductPerLeverancier
-- =====================================================
CREATE TABLE IF NOT EXISTS ProductPerLeverancier (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    LeverancierId INT NOT NULL,
    ProductId INT NOT NULL,
    DatumLevering DATE NOT NULL,
    Aantal INT NOT NULL,
    DatumEerstVolgendeLevering DATE,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(255),
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id) ON DELETE CASCADE,
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE
);

-- =====================================================
-- DATA: Insert Leveranciers
-- =====================================================
INSERT INTO Leverancier (Naam, ContactPersoon, LeverancierNummer, Mobiel) VALUES
('Venco', 'Bert van Linge', 'L1029384719', '06-28493827'),
('Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734'),
('Haribo', 'Sven Stalman', 'L1029324748', '06-24383291'),
('Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823'),
('De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234'),
('Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456');

-- =====================================================
-- DATA: Insert Products
-- =====================================================
INSERT INTO Product (Naam, Barcode) VALUES
('Mintnopjes', '8719587231278'),
('Schoolkrijt', '8719587326713'),
('Honingdrop', '8719587327836'),
('Zure Beren', '8719587321441'),
('Cola Flesjes', '8719587321237'),
('Turtles', '8719587322245'),
('Witte Muizen', '8719587328256'),
('Reuzen Slangen', '8719587325641'),
('Zoute Rijen', '8719587322739'),
('Winegums', '8719587327527'),
('Drop Munten', '8719587322345'),
('Kruis Drop', '8719587322265'),
('Zoute Ruitjes', '8719587323256');

-- Set Winegums as inactive
UPDATE Product SET IsActief = 0 WHERE Id = 10;

-- =====================================================
-- DATA: Insert Allergenen
-- =====================================================
INSERT INTO Allergeen (Naam, Omschrijving) VALUES
('Gluten', 'Dit product bevat gluten'),
('Gelatine', 'Dit product bevat gelatine'),
('AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen'),
('Lactose', 'Dit product bevat lactose'),
('Soja', 'Dit product bevat soja');

-- =====================================================
-- DATA: Insert Magazijn
-- =====================================================
INSERT INTO Magazijn (ProductId, VerpakkingsEenheid, AantalAanwezig) VALUES
(1, 5.00, 453),
(2, 2.50, 400),
(3, 5.00, 1),
(4, 1.00, 800),
(5, 3.00, 234),
(6, 2.00, 345),
(7, 1.00, 795),
(8, 10.00, 233),
(9, 2.50, 123),
(10, 3.00, NULL),
(11, 2.00, 367),
(12, 1.00, 467),
(13, 5.00, 20);

-- =====================================================
-- DATA: Insert ProductPerAllergeen
-- =====================================================
INSERT INTO ProductPerAllergeen (ProductId, AllergeenId) VALUES
(1, 2), (1, 1), (1, 3),
(3, 4),
(6, 5),
(9, 2), (9, 5),
(10, 2),
(12, 4),
(13, 1), (13, 4), (13, 5);

-- =====================================================
-- DATA: Insert ProductPerLeverancier
-- =====================================================
INSERT INTO ProductPerLeverancier (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering) VALUES
(1, 1, '2024-11-09', 23, '2024-11-16'),
(1, 1, '2024-11-18', 21, '2024-11-25'),
(1, 2, '2024-11-09', 12, '2024-11-16'),
(1, 3, '2024-11-10', 11, '2024-11-17'),
(2, 4, '2024-11-14', 16, '2024-11-21'),
(2, 4, '2024-11-21', 23, '2024-11-28'),
(2, 5, '2024-11-14', 45, '2024-11-21'),
(2, 6, '2024-11-14', 30, '2024-11-21'),
(3, 7, '2024-11-12', 12, '2024-11-19'),
(3, 7, '2024-11-19', 23, '2024-11-26'),
(3, 8, '2024-11-10', 12, '2024-11-17'),
(3, 9, '2024-11-11', 1, '2024-11-18'),
(4, 10, '2024-11-16', 24, '2024-11-30'),
(5, 11, '2024-11-10', 47, '2024-11-17'),
(5, 11, '2024-11-19', 60, '2024-11-26'),
(5, 12, '2024-11-11', 45, NULL),
(5, 13, '2024-11-12', 23, NULL);

-- Note: Leverancier 6 (Quality Street) has no products delivered yet (for scenario testing)

-- =====================================================
-- STORED PROCEDURES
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
      --  ppl.Id,
        ppl.ProductId,
        p.Naam AS ProductNaam,
        p.Barcode,
        m.AantalAanwezig AS AantalInMagazijn,
        m.VerpakkingsEenheid,
        p.IsActief,
        MAX(ppl.DatumLevering) AS LaasteLevering,
        ppl.DatumEerstVolgendeLevering
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    INNER JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId 
        AND ppl.IsActief = 1
        AND p.IsActief = 1
    GROUP BY ppl.ProductId, p.Naam, p.Barcode, m.AantalAanwezig, m.VerpakkingsEenheid, p.IsActief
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
    INNER JOIN Product p ON ppl.ProductId = p.Id
    WHERE ppl.LeverancierId = p_LeverancierId 
        AND ppl.IsActief = 1
        AND p.IsActief = 1;
END //

DELIMITER ;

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

-- =====================================================
-- ALLERGEEN STORED PROCEDURES (compatibility with Allergeen pages)
-- =====================================================

DELIMITER //

DROP PROCEDURE IF EXISTS SP_GetAllAllergenen//

CREATE PROCEDURE SP_GetAllAllergenen()
BEGIN
    SELECT
        a.Id,
        a.Naam,
        a.Omschrijving
    FROM Allergeen a
    WHERE a.IsActief = 1;
END //

DELIMITER ;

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
