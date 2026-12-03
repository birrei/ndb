
-- Initialbefüllung 

DELETE FROM schueler_unterrichtinfo; 

INSERT INTO schueler_unterrichtinfo (SchuelerID, Unterricht_Dauer, Unterricht_Gewichtung) 
SELECT schueler.ID
	, schueler.Unterricht_Dauer 
	, schueler.Unterricht_Gewichtung
FROM schueler 
	LEFT JOIN schueler_unterrichtinfo 
	ON schueler.ID = schueler_unterrichtinfo.SchuelerID 
WHERE schueler_unterrichtinfo.ID IS NULL 


SELECT * 
FROM schueler_unterrichtinfo 
-- WHERE SchuelerID = 35



/*
 * 
DROP TABLE schueler_unterrichtinfo; 

CREATE TABLE `schueler_unterrichtinfo` (
  `ID` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `SchuelerID` int(11) DEFAULT NULL,
  `Unterricht_Dauer` tinyint(4) DEFAULT 0, 
  `Unterricht_Gewichtung` decimal(3,2) DEFAULT 1.00,
  `Datum_von` date DEFAULT NULL,
  `Datum_bis` date DEFAULT NULL,
  `ts_insert` datetime DEFAULT current_timestamp(),
  `ts_update` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  CONSTRAINT `fkey_schueler_unterrichtinfo_SchuelerID` FOREIGN KEY (`SchuelerID`) REFERENCES `schueler` (`ID`)
) 

-- testdaten 
INSERT INTO schueler_unterrichtinfo (SchuelerID, Unterricht_Dauer, Unterricht_Gewichtung, Datum_von, Datum_bis) 
	VALUES (83, 30, 1, '2026-01-01', '2026-06-30')

 * */


 


	
	
	