-- Step: 01
-- Goal: Create a new database laravel3
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025     jahir                       New
-- **********************************************************************************/

-- Check if the database exists
--DROP DATABASE IF EXISTS `laravel3`;

-- Create a new Database
--CREATE DATABASE IF NOT EXISTS `laravel3`;

-- Use database laravel3
Use `laravel3`;


-- Step: 02
-- Goal: Create a new table Allergeen
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025     jahir                             New
-- **********************************************************************************/

-- Drop table Allergeen
DROP TABLE IF EXISTS Allergeen;

CREATE TABLE IF NOT EXISTS Allergeen
(
    Id              SMALLINT         UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam            VARCHAR(30)                     NOT NULL
   ,Omschrijving    VARCHAR(60)                     NOT NULL
   ,IsActief        BIT                             NOT NULL    DEFAULT 1
   ,Opmerkingen     VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt DateTime(6)                     NOT NULL    DEFAULT SYSDATE(6)
   ,DatumGewijzigd  DateTime(6)                     NOT NULL    DEFAULT SYSDATE(6)

   ,CONSTRAINT      PK_Allergeen_Id   PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;


-- Step: 03
-- Goal: Fill table Allergeen with data
-- **********************************************************************************

-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

INSERT INTO Allergeen
(
     Naam
    ,Omschrijving
)

VALUES
     ('Gluten', 'Dit product bevat Gluten'),
     ('Gelatine', 'Dit product bevat Gelatine'),
     ('AZO-Kleurstof', 'Dit product bevat AZO-Kleurstof'),
     ('Lactose', 'Dit product bevat Lactose'),
     ('Soja', 'Dit product bevat Soja');





-- Step: 06
-- Goal: Create a new table LEVERANCIER
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/



-- Drop table LEVERANCIER
DROP TABLE IF EXISTS LEVERANCIER;

CREATE TABLE IF NOT EXISTS Leverancier
(
    Id                  TINYINT         UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(100)                  NOT NULL
   ,ContactPersoon      VARCHAR(100)                  NOT NULL
   ,LeverancierNummer   VARCHAR(20)                   NOT NULL
   ,Mobiel              VARCHAR(15)                   NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_LEVERANCIER_Id   PRIMARY KEY CLUSTERED(Id)
) ENGINE=InnoDB;



-- Step: 07
-- Goal: Fill table Leverancier with data
-- **********************************************************************************

-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

INSERT INTO Leverancier
(
     Naam
     ,ContactPersoon
     ,LeverancierNummer
     ,Mobiel
)
VALUES
('Venco', 'Bert van Linge', 'L1029384719', '06-28493827'),
('Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734'),
('Haribo', 'Sven Stalman', 'L1029324748', '06-24383291'),
('Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823'),
('De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234');

-- Step: 08
-- Goal: Create a new table product
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

-- Drop table product
DROP TABLE IF EXISTS product;

CREATE TABLE IF NOT EXISTS product
(
    Id                  INT PRIMARY KEY AUTO_INCREMENT,
    Naam                VARCHAR(100) NOT NULL,
    Barcode             VARCHAR(13) NOT NULL,
    IsActief            BIT DEFAULT 1,
    Opmerking           VARCHAR(250),
    DatumAangemaakt     DATETIME(6) DEFAULT SYSDATE(6),
    DatumGewijzigd      DATETIME(6) DEFAULT SYSDATE(6)
);


-- Step: 09
-- Goal: Fill table product with product
-- **********************************************************************************

-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

INSERT INTO Product
(
        Naam
        ,Barcode
)
VALUES
( 'Mintnopjes', '8719587231278'),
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


-- Step: 07
-- Goal: Create a new table Magazijn
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

-- Drop table Magazijn

DROP TABLE IF EXISTS Magazijn;

CREATE TABLE IF NOT EXISTS Magazijn
(
    Id                  TINYINT         UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,ProductId           INT NOT NULL                     NOT NULL
   ,VerpakkingsEenheid  DECIMAL(5,2)                      NOT NULL
   ,AantalAanwezig      INT        UNSIGNED        NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerkingen         VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DateTime(6)                     NOT NULL
   ,DatumGewijzigd      DateTime(6)                     NOT NULL

   ,CONSTRAINT      PK_Magazijn_Id   PRIMARY KEY CLUSTERED(Id)  
   ,CONSTRAINT FK_Magazijn_Product FOREIGN KEY (ProductId)
        REFERENCES Producten(Id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- Step: 05
-- Goal: Fill table Magazijn with data
-- **********************************************************************************

-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

INSERT INTO Magazijn
(
     
        ProductId
        ,VerpakkingsEenheid
        ,AantalAanwezig
        
)
VALUES
     (1, 5, 453),
     (2, 2.5, 400),
     (3, 5, 1),
     (4, 1, 800),
     (5, 3, 234),
     (6, 2, 345),
     (7, 1, 795),
     (8, 10, 233),
     (9, 2.5, 123),
     (10, 3, NULL),
     (11, 2, 367),
     (12, 1, 467),
     (13, 5, 20);


    -- Step: 05
-- Goal: Fill table ProductperAllergeen with data
-- **********************************************************************************

-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            19-09-2025    jahir                       New
-- **********************************************************************************/

-- Drop table ProductPerAllergeen

DROP TABLE IF EXISTS ProductPerAllergeen;

CREATE TABLE IF NOT EXISTS ProductPerAllergeen
(
    Id              INT PRIMARY KEY AUTO_INCREMENT,
    ProductId       INT NOT NULL,
    AllergeenId     INT NOT NULL,
    IsActief        BIT DEFAULT 1,
    Opmerking      VARCHAR(250),
    DatumAangemaakt DATETIME(6),
    DatumGewijzigd DATETIME(6),
    FOREIGN KEY (ProductId) REFERENCES Product(Id),
    FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id)
);

INSERT INTO ProductPerAllergeen
(
     
        ProductId
        ,AllergeenId
        
)
VALUES
( 1, 2),
( 1, 1),
( 1, 3),
( 3, 4),
( 6, 5),
( 9, 2),
( 9, 5),
( 10, 2),
( 12, 4),
( 13, 1),
( 13, 4),
( 13, 5);

DROP TABLE IF EXISTS ProductPer:Leverancier;

CREATE TABLE IF NOT EXISTS ProductPerLeverancier 
(
    Id              INT PRIMARY KEY AUTO_INCREMENT,
    LeverancierId   INT NOT NULL,
    ProductId       INT NOT NULL,
    DatumLevering   DATE,
    Aantal         INT,
    DatumEerstVolgendeLevering DATE,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(250),
    DatumAangemaakt DATETIME(6),
    DatumGewijzigd DATETIME(6),
    FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id),
    FOREIGN KEY (ProductId) REFERENCES Product(Id)
);

INSERT INTO ProductPerLeverancier
 ( 

    LeverancierId, 
    ProductId, 
    DatumLevering, 
    Aantal, 
    DatumEerstVolgendeLevering

)

VALUES
 (1, 1, '2024-10-09', 23, '2024-10-16'),
 (1, 1, '2024-10-18', 21, '2024-10-25'),
 (1, 2, '2024-10-09', 12, '2024-10-16'),
 (1, 3, '2024-10-10', 11, '2024-10-17'),
 (2, 4, '2024-10-14', 16, '2024-10-21'),
 (2, 4, '2024-10-21', 23, '2024-10-28'),
 (2, 5, '2024-10-14', 45, '2024-10-21'),
 (2, 6, '2024-10-14', 30, '2024-10-21'),
 (3, 7, '2024-10-12', 12, '2024-10-19'),
 (3, 7, '2024-10-19', 23, '2024-10-26'),
 (3, 8, '2024-10-10', 12, '2024-10-17'),
 (3, 9, '2024-10-11', 1,  '2024-10-18'),
 (4, 10,'2024-10-16', 24, '2024-10-30'),
 (5, 11,'2024-10-10', 47, '2024-10-17'),
 (5, 11,'2024-10-19', 60, '2024-10-26'),
 (5, 12,'2024-10-11', 45, NULL),
 (5, 13,'2024-10-12', 23, NULL);






