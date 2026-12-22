
-- Entfernung der Spalten, da diese in Tabelle "schueler_unterichtinfo" gewandert sind 

ALTER TABLE schueler DROP COLUMN IF EXISTS Unterricht_Dauer; 

ALTER TABLE schueler DROP COLUMN IF EXISTS Unterricht_Gewichtung; 

