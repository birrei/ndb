
SELECT SchuelerID 
    , GROUP_CONCAT(CASE 
    		WHEN Datum_von IS NULL AND Datum_bis IS NULL 
    			THEN CONCAT('Dauer: ', Unterricht_Dauer, ', Gewichtung: ', Unterricht_Gewichtung)
    		WHEN Datum_von IS NULL AND Datum_bis IS NOT NULL 
    			THEN CONCAT('Dauer: ', Unterricht_Dauer, ', Gewichtung: ', Unterricht_Gewichtung, ' (bis ', DATE_FORMAT(Datum_bis, '%d.%m.%Y'), ')')
    		WHEN Datum_von IS NOT NULL AND Datum_bis IS NULL 
    			THEN CONCAT('Dauer: ', Unterricht_Dauer, ', Gewichtung: ', Unterricht_Gewichtung, ' (ab ', DATE_FORMAT(Datum_von, '%d.%m.%Y'), ')')	  
    		WHEN Datum_von IS NOT NULL AND Datum_bis IS NOT NULL 
    			THEN CONCAT('Dauer: ', Unterricht_Dauer, ', Gewichtung: ', Unterricht_Gewichtung, ' (', DATE_FORMAT(Datum_von, '%d.%m.%Y'),' - ',DATE_FORMAT(Datum_bis, '%d.%m.%Y') , ')')		    			
    END 
    ORDER BY Datum_von
    SEPARATOR ', '
    ) Unterricht_Info
FROM schueler_unterrichtinfo 
-- WHERE SchuelerID =35 
GROUP BY SchuelerID 
ORDER BY SchuelerID 



