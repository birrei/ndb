-- test auswertung schueler_unterrichtinfo
	
	SELECT * 
	FROM schueler_unterrichtinfo 
	WHERE SchuelerID = 35

	
	SELECT DISTINCT schueler_kalender.Datum
			, schueler_kalender.ID
			, schueler_unterrichtinfo.Unterricht_Dauer 
			, schueler_unterrichtinfo.Unterricht_Gewichtung 
			, schueler_unterrichtinfo.Datum_von 
			, schueler_unterrichtinfo.Datum_bis 
	FROM schueler_kalender 
		 LEFT JOIN 
		 schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
		 AND (2 = 1  
		 	 OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
		 	 OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
		 	 OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
		 	 OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
		     )
	WHERE schueler_kalender.Datum between '2026-09-01' AND '2026-12-31'   
	-- AND schueler_kalender.SchuelerID = 35 -- mit Testdaten 
	AND schueler_kalender.SchuelerID = 26 -- mit Testdaten 
	
	ORDER BY schueler_kalender.Datum DESC 

	
	