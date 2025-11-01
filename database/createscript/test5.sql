DROP database if exists school;
/**********************************************************************************
-- Doel : Maak een database aan genaamd school.
-- *********************************************************************************
-- Versie     	Datum                           Auteur                         Omschrijving
-- ******     **********                      **********                      **************
-- 01        Datum(24-9-2025)      				Jahir                   een  database gemaakt
************************************************************************************/

Create DATABASE school;

use school;

create table student (
 Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,Voornaam VARCHAR(50) NOT NULL
    ,Tussenvoegsel VARCHAR(10) DEFAULT NULL
    ,Achternaam VARCHAR(50) NOT NULL
    ,Nummer INT NOT NULL
    ,Mobiel VARCHAR(20) NOT NULL
    ,Email VARCHAR(100) NOT NULL
    ,IsActief BIT NOT NULL DEFAULT 1
    ,Opmerking VARCHAR(250) DEFAULT NULL
   ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
);    

INSERT INTO student (Voornaam, Tussenvoegsel, Achternaam, Nummer, Mobiel, Email, IsActief, Opmerking)
VALUES 
('Jan', NULL, 'Jansen', 12345678, '0612345678', 'jan.jansen@email.com', 1, NULL)
,('Sara', 'de', 'Vries', 23456789, '0687654321', 'sara.devries@email.com', 1, 'Excellente student')
,('Ali', NULL, 'Bakir', 34567890, '0666666666', 'ali.bakir@email.com', 1, NULL)
,('Lisa', NULL, 'Peters', 45678901, '0699999999', 'lisa.peters@email.com', 1, NULL)
,('Tom', 'van', 'Dijk', 56789012, '0677777777', 'tom.vandijk@email.com', 1, 'Nieuw ingeschreven');

select * from student;

/**********************************************************************************
-- Doel : Maak een nieuwe tabel aan heet Adres.
-- *********************************************************************************
-- Versie     	Datum                           Auteur                         Omschrijving
-- ******     **********                      **********                      **************
-- 01        Datum(17-9-2025)      				Jahir                   een nieuwe tabel aangemaakt
************************************************************************************/

CREATE TABLE IF NOT EXISTS adres (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    StudentId INT NOT NULL,
    Straatnaam VARCHAR(100) NOT NULL,
    Huisnummer VARCHAR(10) NOT NULL,
    Toevoeging VARCHAR(10) DEFAULT NULL,
    Postcode VARCHAR(10) NOT NULL,
    Plaats VARCHAR(100) NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(255) DEFAULT NULL,
    DatumAangemaakt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DatumGewijzigd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (StudentId) REFERENCES student(Id)
);

/**********************************************************************************
-- Doel : Vul tabel Adres met gegevens.
-- *********************************************************************************
-- Versie     Datum                           Auteur                          Omschrijving
-- ******     **********                      **********                      **************
-- 01         Datum(17-9-2025)					Jahir                    adresgegevens ingevoerd
************************************************************************************/ 

INSERT INTO adres 
    (StudentId, Straatnaam, Huisnummer, Toevoeging, Postcode, Plaats, IsActief, Opmerking)
VALUES
    (1, 'Lindelaan', '14', NULL, '1234AB', 'Amsterdam', 1, 'Hoofdadres')
    ,(2, 'Waterlooslaan', '55', 'A', '3062CD', 'Rotterdam', 1, NULL)
    ,(3, 'Dorpsstraat', '101', NULL, '9012EF', 'Utrecht', 0, 'Verhuisd')
    ,(4, 'Parklaan', '2', 'bis', '3456GH', 'Den Haag', 1, 'Tijdelijk adres')
    ,(5, 'Kerkstraat', '8', NULL, '7890IJ', 'Eindhoven', 1, NULL);

-- Controleer of alles klopt:
SELECT * FROM adres;
	
-- Selectiequery volgens de opdracht:
 
   SELECT
    CONCAT_WS(' ', s.Voornaam, IFNULL(s.Tussenvoegsel, ''), s.Achternaam) AS VolledigNaam,
    s.Nummer,
    s.Mobiel,
    s.Email,
    CONCAT_WS(' ', a.Straatnaam, a.Huisnummer, IFNULL(a.Toevoeging, '')) AS Adres,
    a.Postcode,
    a.Plaats
FROM student s
JOIN adres a ON s.Id = a.StudentId;

-- Tabel: adres
CREATE TABLE adres (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    StudentId INT NOT NULL,
    Straatnaam VARCHAR(100) NOT NULL,
    Huisnummer VARCHAR(10) NOT NULL,
    Toevoeging VARCHAR(10) DEFAULT NULL,
    Postcode VARCHAR(10) NOT NULL,
    Plaats VARCHAR(100) NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(255) DEFAULT NULL,
    DatumAangemaakt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DatumGewijzigd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (StudentId) REFERENCES student(Id)
);

-- Gegevens: adres
INSERT INTO adres (StudentId, Straatnaam, Huisnummer, Toevoeging, Postcode, Plaats, IsActief, Opmerking)
VALUES
(1, 'Lindelaan', '14', NULL, '1234AB', 'Amsterdam', 1, 'Hoofdadres'),
(2, 'Waterlooslaan', '55', 'A', '3062CD', 'Rotterdam', 1, NULL),
(3, 'Dorpsstraat', '101', NULL, '9012EF', 'Utrecht', 0, 'Verhuisd'),
(4, 'Parklaan', '2', 'bis', '3456GH', 'Den Haag', 1, 'Tijdelijk adres'),
(5, 'Kerkstraat', '8', NULL, '7890IJ', 'Eindhoven', 1, NULL);

-- Tabel: vak
CREATE TABLE vak (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Naam VARCHAR(100) NOT NULL,
    Code VARCHAR(10) NOT NULL UNIQUE,
    IsActief BOOLEAN NOT NULL,
    Opmerking TEXT,
    DatumAangemaakt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DatumGewijzigd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

/**********************************************************************************
-- Doel : Vul tabel Vak met gegevens.
-- *********************************************************************************
-- Versie     Datum                           Auteur                          Omschrijving
-- ******     **********                      **********                      **************
-- 01         Datum(29-9-2025)					Jahir                    lesvakken ingevoerd
************************************************************************************/ 

-- Gegevens: vak
INSERT INTO vak (Naam, Code, IsActief, Opmerking)
VALUES
('Wiskunde', 'WIS101', TRUE, 'Basis wiskunde'),
('Biologie', 'BIO102', TRUE, 'Menselijk lichaam'),
('Geschiedenis', 'GES103', TRUE, 'Wereldoorlogen'),
('Informatica', 'INF104', TRUE, 'Programmeren basis'),
('Scheikunde', 'SCH105', FALSE, 'Niet meer aangeboden');

-- Tabel: toets
CREATE TABLE toets (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    StudentId INT NOT NULL,
    VakId INT NOT NULL,
    Afnamemoment DATETIME NOT NULL,
    Cijfer DECIMAL(4,2) NOT NULL,
    IsActief BOOLEAN NOT NULL,
    Opmerking TEXT,
    DatumAangemaakt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DatumGewijzigd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (StudentId) REFERENCES student(Id),
    FOREIGN KEY (VakId) REFERENCES vak(Id)
);

/**********************************************************************************
-- Doel : Vul tabel toest met gegevens.
-- *********************************************************************************
-- Versie     Datum                           Auteur                          Omschrijving
-- ******     **********                      **********                      **************
-- 01         Datum(29-9-2025)					Jahir                    toetsen ingevoerd
************************************************************************************/ 

-- Gegevens: toets
INSERT INTO toets (StudentId, VakId, Afnamemoment, Cijfer, IsActief, Opmerking)
VALUES
(1, 1, '2025-09-01 10:00:00', 7.5, TRUE, 'Goede prestatie'),
(2, 2, '2025-09-02 11:00:00', 6.8, TRUE, ''),
(3, 3, '2025-09-03 09:30:00', 8.2, TRUE, 'Uitstekend'),
(4, 4, '2025-09-04 13:00:00', 5.4, TRUE, 'Herkansing nodig'),
(5, 1, '2025-09-05 14:00:00', 9.0, TRUE, 'Topscore');

-- Selectiequery volgens opdracht
SELECT
    CONCAT_WS(' ', s.Voornaam, IFNULL(s.Tussenvoegsel, ''), s.Achternaam) AS VolledigNaam,
    s.Nummer,
    CONCAT_WS(' ', a.Straatnaam, a.Huisnummer, IFNULL(a.Toevoeging, '')) AS Adres,
    a.Postcode,
    a.Plaats,
    v.Naam AS VakNaam,
    v.Code AS VakCode,
    t.Afnamemoment,
    t.Cijfer
FROM student s
JOIN adres a ON s.Id = a.StudentId
JOIN toets t ON s.Id = t.StudentId
JOIN vak v ON t.VakId = v.Id;


CALL SP_DeleteAllergenen(5);
SELECT * FROM allergeen WHERE ID = 12;
