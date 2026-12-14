<?php 
include_once("dbconn/class.db.php"); 
include_once("class.htmlinfo.php"); 
include_once("class.htmlselect.php"); 
include_once("class.htmltable.php"); 
include_once('class.sqlpart.php');

// XXXX Parametereinbindung Methodenmix noch geradeziehen! 

class Query {

  public string $table_edit=''; // Tabelle, die über den "Bearbeiten"- Link geöffnet werden soll 

  // filter
  public int $Aktiv=0; 
  public string $SchuljahrID=''; 
  public string $SchuelerID=''; 
  public string $UebungtypID=''; 
  public string $BewertungID=''; 
  public string $LookupID=''; 
  public string $Entwurf=''; // Tabelle "uebung" 

  public string $Status_Umkehr=''; 
  public string $StatusID=''; 

  public string $Datum=''; 
  public string $Datum_bis=''; 
  public string $Unterricht_Geplant=''; 
  public string $Unterricht_Protokolliert=''; 
  public string $Berechnen=''; 
  public string $Berechnet=''; 
  public string $Suchtext=''; 

  public string $wochentag_nr=''; 
  public string $Kalenderwoche=''; 
  public bool $NurWochentage=false; // Nur Schüler an Wochentagen - false: Alle Tage; True: nur Montag- Freitag, 

  /* Parameter für Tabellen-Anzeige */
  public string $groupcol=''; 
  public bool $show_ID=true; 

  public bool $add_link_edit=true; 

  public function __construct(){
    $conn=new DBConnection(); 
    $this->db=$conn->db; 
    $this->info=new HTML_Info(); 
  }

  public function print_schueler() {
    
    $sqlpart = new SQLPart();     

    $query="SELECT schueler.ID 
              , schueler.Name
              , schueler.Bemerkung       
              , v_schueler_instrumente.Instrumente
              , IF(schueler.Unterricht_Wochentag=0, '', wochentage.wochentag_name) as   `Unterricht Wochentag` 
              , IF(schueler.Unterricht_Reihenfolge=0, '', schueler.Unterricht_Reihenfolge) as `Unterricht Tag Reihenfolge` 
              -- , IF(schueler.Unterricht_Dauer=0, '', schueler.Unterricht_Dauer) as `Unterricht Dauer` 
              -- , IF(schueler.Unterricht_Gewichtung=0, '', schueler.Unterricht_Gewichtung) as `Unterricht Gewichtung` 
              , schueler_unterichtsinfos.InfoList as `Unterricht Info`   
              , schueler.Unterricht_Seit  as `Datum Unterricht Seit`  
              , TIMESTAMPDIFF(YEAR, schueler.Unterricht_Seit, CURDATE()) as `Unterricht seit Jahre`           
              , schueler.Geburtsdatum 
              , TIMESTAMPDIFF(YEAR, schueler.Geburtsdatum, CURDATE()) as `Alter` 
              , schueler_lookuptypes.LookupList2 as Besonderheiten 
              " 
              ; 

    if ($this->StatusID!='' & !$this->Status_Umkehr) {
        $query.=', '.$sqlpart->getSQL_COL_CONCAT_Noten(200); 
    }

    $query.="
        FROM schueler 
          LEFT JOIN  v_schueler_instrumente ON v_schueler_instrumente.SchuelerID = schueler.ID 
          -- LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID
          LEFT JOIN schueler_satz on  schueler_satz.SchuelerID= schueler.ID 
          LEFT JOIN wochentage ON wochentage.wochentag_nr = schueler.Unterricht_Wochentag 
          LEFT JOIN (".$this->get_querypart_schueler_lookuptypes($this->LookupID).") schueler_lookuptypes ON schueler_lookuptypes.SchuelerID = schueler.ID  
          LEFT JOIN (".$this->get_querypart_schueler_unterrichtinfos().") schueler_unterichtsinfos ON schueler_unterichtsinfos.SchuelerID = schueler.ID  
      ";


    $query.="
          LEFT JOIN status on schueler_satz.StatusID= status.ID             
          LEFT join satz on satz.ID = schueler_satz.SatzID 
          LEFT join musikstueck on musikstueck.ID = satz.MusikstueckID 
          LEFT JOIN sammlung on sammlung.ID = musikstueck.SammlungID 
            
        WHERE 1=1 
        ";

    $query.=($this->Aktiv==1?"AND schueler.Aktiv=1 ".PHP_EOL:"AND schueler.Aktiv=0 "); 

    if ($this->Status_Umkehr) {
      $query.=($this->StatusID!=''?'AND schueler.ID NOT IN (SELECT SchuelerID FROM schueler_satz WHERE StatusID='.$this->StatusID.')  '.PHP_EOL:' ');
    } else {
      $query.=($this->StatusID!=''?'AND schueler.ID IN (SELECT SchuelerID FROM schueler_satz WHERE StatusID='.$this->StatusID.')  '.PHP_EOL:' ');
    }

    if ($this->wochentag_nr > 0 ) {
      $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ";  
    }

    $query.=($this->LookupID!=''?'AND schueler.ID IN (SELECT SchuelerID FROM schueler_lookup WHERE LookupID='.$this->LookupID.') '.PHP_EOL:''); 

    $query.="GROUP By schueler.ID 
            ORDER BY schueler.Unterricht_Wochentag, schueler.Unterricht_Reihenfolge 
            "; 

    $stmt = $this->db->prepare($query);                 

    // $this->show_ID=false; 
    $this->print_table($stmt); 

  }

  public function print_schueler_uebungstage($is_overview=false) {

    if($this->SchuelerID=='') {
        $this->groupcol='Datum'; 
    } 
 
    $query="SELECT "; 

    if($is_overview) {
      $query.="schueler.Name AS `Schüler`, 
               schueler.Bemerkung `Schüler Bemerkung`,  "; 
    }

    $query.="schueler_kalender.Datum     
          , kalender.Wochentag_Name as Wochentag     
          , schueler.Unterricht_Reihenfolge as Reihenfolge  
          , schueler_kalender.Bemerkung `Übungstag Bemerkung`             
          , TIME_FORMAT(SEC_TO_TIME( (".$this->getBerechnung('uebungstag_minuten').") * 60), '%H:%i') AS `Übungstag Stunden`  
          , COUNT(distinct uebung.ID) as `Anzahl Übungen` 
          , TIME_FORMAT(SEC_TO_TIME((".$this->getBerechnung('uebung_minuten').") * 60), '%H:%i') as `Übungen Stunden` 
          , TIME_FORMAT(SEC_TO_TIME( ( ".$this->getBerechnung('uebung_minuten')." - (".$this->getBerechnung('uebungstag_minuten').") )  * 60 ), '%H:%i')  as `Abweichung Übungstag Stunden / Übung Stunden`  
          , GROUP_CONCAT(uebung.Reihenfolge, '. ', uebung.Name, ' (', coalesce(uebungtyp.Name, ''), ')'  order by uebung.Reihenfolge separator '<br>') `Übungen Inhalte`  
          , ferien.Bezeichnung AS Ferientag 
          , feiertag.Bezeichnung AS Feiertag 
          , schuljahr.Bezeichnung AS Schuljahr
          , IF(kalender.Unterricht_Geplant=1, 'X' , '') as `Unterricht geplant`   
          , IF(kalender.Unterricht_Protokolliert=1, 'X' , '') as `Unterricht protokolliert`  
          , IF(schueler_kalender.Berechnen=1, 'X' , '') as `Berechnen` -- Ausgeblendet, Funktion des Werts ist nicht definiert                     
          , schueler_kalender.ID                           
      FROM 
        schueler_kalender
    		INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum         
        INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
		    LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )        
        LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
        LEFT JOIN ferien ON kalender.Datum BETWEEN ferien.Datum_Start AND ferien.Datum_Ende 
        LEFT JOIN feiertag ON kalender.Datum = feiertag.Datum             
        LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID 
            AND schueler_kalender.Datum = uebung.Datum                  
        LEFT join uebungtyp ON uebung.UebungtypID=uebungtyp.ID 
      WHERE schueler.Aktiv=1 "; 
 
    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";      
    }      
      
    if($this->SchuelerID!='') {
      $query.="AND schueler.ID = :SchuelerID " ;       
    }
    
    if($this->wochentag_nr!='') {
      $query.="AND kalender.Wochentag_Nr=".$this->wochentag_nr." ".PHP_EOL;   
    }

    if($this->Kalenderwoche!='') {
      $query.="AND kalender.Kalenderwoche=".$this->Kalenderwoche." ".PHP_EOL;   
    }    

    if ($this->Unterricht_Geplant!='') {
      $query.="AND kalender.Unterricht_Geplant=".$this->Unterricht_Geplant." ".PHP_EOL;  
    }   

    if ($this->Unterricht_Protokolliert!='') {
      $query.="AND kalender.Unterricht_Protokolliert=".$this->Unterricht_Protokolliert." ".PHP_EOL; 
    }       
    // if ($this->Berechnen!='') {
    //   $query.="AND schueler_kalender.Berechnen=".$this->Berechnen." ".PHP_EOL; 
    // }       

    if($this->Suchtext!='') {
      $query.="AND ( schueler.Bemerkung LIKE '%".$this->Suchtext."%' 
                     OR schueler_kalender.Bemerkung LIKE '%".$this->Suchtext."%' 
                  ) "; 
    }  

    if (!empty($this->Datum) & empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum='".$this->Datum."' ".PHP_EOL;  
    }
    if (!empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum BETWEEN '".$this->Datum."' AND '".$this->Datum_bis."' ".PHP_EOL; 
    }
    if (empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum <= '".$this->Datum_bis."' ".PHP_EOL;
    }

                  
    $query.="GROUP BY schueler.ID, schueler_kalender.Datum  
             ORDER BY schueler_kalender.Datum DESC, schueler.Unterricht_Reihenfolge, uebung.Name            
          "; 

    // echo '<pre>'.$query.'</pre>'; // test 

    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->print_table($stmt); 
    
  }

  public function print_schueler_uebungstage_obsolete($is_overview=false) {

    if($this->SchuelerID=='') {
        $this->groupcol='Datum'; 
    } 
 
    $query="SELECT "; 

    if($is_overview) {
      $query.="schueler.Name AS `Schüler`, 
              schueler.Bemerkung `Schueler Bemerkung`,  "; 
    }

    $query.="schueler_kalender.Datum     
          , kalender.Wochentag_Name as Wochentag     
          , schueler.Unterricht_Reihenfolge as Reihenfolge  
          , schueler_kalender.Bemerkung `Übungstag Bemerkung`             
          , TIME_FORMAT(SEC_TO_TIME( 
              ( 
                CASE 
                WHEN schueler_kalender.Berechnen = 1 AND kalender.Unterricht_Protokolliert = 1 
                  THEN  
                      schueler.Unterricht_Dauer
                  ELSE 
                    0 
                END
                ) 
                 * 60  * schueler.Unterricht_Gewichtung 
                ), '%H:%i') AS `Übungstag Stunden`          
          , COUNT(distinct uebung.ID) as `Übungen Anzahl` 
          , TIME_FORMAT(SEC_TO_TIME( SUM(uebung.Anzahl) * 60), '%H:%i')  as `Übungen Stunden`  
          , TIME_FORMAT(SEC_TO_TIME( (SUM(uebung.Anzahl ) - schueler.Unterricht_Dauer ) * 60), '%H:%i')  as `Abweichung Stunden Übungstag / Übung`         
          , GROUP_CONCAT(uebung.Reihenfolge, '. ', uebung.Name, ' (', coalesce(uebungtyp.Name, ''), ')'  order by uebung.Reihenfolge separator '<br>') `Übungen Inhalte`  
          , ferien.Bezeichnung AS Ferientag 
          , feiertag.Bezeichnung AS Feiertag 
          , schuljahr.Bezeichnung AS Schuljahr
          , IF(kalender.Unterricht_Geplant=1, 'X' , '') as `Unterricht geplant`   
          , IF(kalender.Unterricht_Protokolliert=1, 'X' , '') as `Unterricht protokolliert`  
          , IF(schueler_kalender.Berechnen=1, 'X' , '') as `Berechnen`                     
          , schueler_kalender.ID                           
      FROM 
        schueler_kalender
    		INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum         
        INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
        LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
        LEFT JOIN ferien ON kalender.Datum BETWEEN ferien.Datum_Start AND ferien.Datum_Ende 
        LEFT JOIN feiertag ON kalender.Datum = feiertag.Datum             
        LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID 
            AND schueler_kalender.Datum = uebung.Datum                  
        LEFT join uebungtyp ON uebung.UebungtypID=uebungtyp.ID 
      WHERE schueler.Aktiv=1 "; 
 
    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";      
    }      
      
    if($this->SchuelerID!='') {
      $query.="AND schueler.ID = :SchuelerID " ;       
    }
    
    if($this->wochentag_nr!='') {
      $query.="AND kalender.Wochentag_Nr=".$this->wochentag_nr." ".PHP_EOL;   
    }

    if ($this->Unterricht_Geplant!='') {
      $query.="AND kalender.Unterricht_Geplant=".$this->Unterricht_Geplant." ".PHP_EOL;  
    }   

    if ($this->Unterricht_Protokolliert!='') {
      $query.="AND kalender.Unterricht_Protokolliert=".$this->Unterricht_Protokolliert." ".PHP_EOL; 
    }       
    if ($this->Berechnen!='') {
      $query.="AND schueler_kalender.Berechnen=".$this->Berechnen." ".PHP_EOL; 
    }       

    if($this->Suchtext!='') {
      $query.="AND ( schueler.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR schueler_kalender.Bemerkung LIKE '%".$this->Suchtext."%' 
                  ) "; 
    }  

    if (!empty($this->Datum) & empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum='".$this->Datum."' ".PHP_EOL;  
    }
    if (!empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum BETWEEN '".$this->Datum."' AND '".$this->Datum_bis."' ".PHP_EOL; 
    }
    if (empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum <= '".$this->Datum_bis."' ".PHP_EOL;
    }

                  
    $query.="GROUP BY schueler.ID, schueler_kalender.Datum  
            ORDER BY schueler_kalender.Datum DESC, schueler.Unterricht_Reihenfolge, uebung.Name            
          "; 

    // echo '<pre>'.$query.'</pre>'; // test 

    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->print_table($stmt); 
    
  }

  public function print_schueler_uebungen2($is_overview=false) {
    // Übungstage und Übungen 
    $sqlpart = new SQLPart(); 

    $query="SELECT "; 

    if($is_overview) {
      $query.="schueler.Name AS `Schüler`, "; 
    }

    $query.="schueler_kalender.Datum as `Datum`,        
                  schueler_kalender.Bemerkung AS `Übungstag Bemerkung`  ,                               
                  schueler.Unterricht_Reihenfolge as `Schüler Reihen-folge`,  
                  uebung.Reihenfolge as `Übung Reihen-folge`,  
                  uebung.Name as `Uebung Inhalt`  ,  
                  "; 
    $query.=$sqlpart->getSQL_COL_CONCAT_Noten(300).","; 
    $query.="     v_uebung_lookuptypes.LookupList2 as `Übung Besonderheiten`,   
                  uebung.Bemerkung  as `Übung Bemerkung`   , 
                  CONCAT(uebung.Anzahl, ' min') Dauer   , 
                  uebungtyp.Name as `Uebung Typ` , 
                  bewertung.Name as Bewertung   ,           
                  COALESCE(uebung.ID, schueler_kalender.ID) as ID, 
                  CASE WHEN uebung.ID IS NOT NULL THEN 'uebung' ELSE 'schueler_kalender' END as edit_table  
                "; 

    $query.="FROM schueler_kalender 
                  INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum  
                  INNER JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende                     
                  INNER JOIN schueler on schueler.ID=schueler_kalender.SchuelerID
         		      LEFT JOIN uebung ON schueler_kalender.Datum = uebung.Datum
         		  				AND schueler_kalender.Datum = uebung.Datum 
         		  				AND schueler_kalender.SchuelerID  = uebung.SchuelerID "; 

    $query.=" LEFT JOIN uebungtyp on uebung.UebungtypID=uebungtyp.ID 
              LEFT JOIN bewertung on bewertung.ID = uebung.BewertungID 
              LEFT JOIN satz  on satz.ID=uebung.SatzID 
              LEFT JOIN musikstueck on satz.MusikstueckID = musikstueck.ID
              LEFT JOIN sammlung on sammlung.ID = musikstueck.SammlungID
              LEFT JOIN v_uebung_lookuptypes on v_uebung_lookuptypes.UebungID=uebung.ID     
    "; 

    $query.="WHERE 1=1 AND schueler.Aktiv=1 "; 

    $this->groupcol='Schüler';         

    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";  
    }

    if (!empty($this->Datum) & empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum='".$this->Datum."' ".PHP_EOL; 
    }
    if (!empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum BETWEEN '".$this->Datum."' AND '".$this->Datum_bis."' ".PHP_EOL; 
      $this->groupcol='Datum';  
    }
    if (empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND schueler_kalender.Datum <= '".$this->Datum_bis."' ".PHP_EOL;
      $this->groupcol='Datum';         
    }    

    if ($this->SchuelerID!='') {
      $query.="AND schueler_kalender.SchuelerID=:SchuelerID ";  
      $this->groupcol='Datum';      
    }
    if ($this->UebungtypID!='') {
        $query.="AND uebung.UebungtypID=".$this->UebungtypID." ";  
    }      
    if ($this->BewertungID!='') {
      $query.="AND uebung.BewertungID=".$this->BewertungID." ";  
      $this->groupcol='Schüler';            
    }    
                
    if($this->Suchtext!='') {
      $query.="AND ( 
                  schueler_kalender.Bemerkung  LIKE '%".$this->Suchtext."%' 
                  OR uebung.Name LIKE '%".$this->Suchtext."%' 
                  OR uebung.Bemerkung LIKE '%".$this->Suchtext."%' 
                  -- OR v_uebung_lookuptypes.LookupList LIKE '%".$this->Suchtext."%' 
                  OR satz.Name LIKE '%".$this->Suchtext."%' 
                  OR satz.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Name LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Name LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Bemerkung LIKE '%".$this->Suchtext."%' ) "; 
    }    

    $query.="ORDER BY schueler_kalender.Datum DESC, schueler.Unterricht_Reihenfolge, schueler.Name, uebung.Reihenfolge";  

    // echo '<pre>'.$query.'</pre>'; // test 

    $stmt = $this->db->prepare($query); 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 
    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    }     

    $this->show_ID=false; 
    $this->print_table($stmt); 
    
  }

  public function print_schueler_uebungen($is_overview=false) {
    // Nur Übungen, ohne Anbindung an Übungstage 

    if($this->SchuelerID=='') {
        $this->groupcol='Schüler'; 
    } 
    else {
      if (!empty($this->Datum) & !empty($this->Datum_bis)) {
        $this->groupcol='Datum';         
      }
      if (empty($this->Datum) & !empty($this->Datum_bis)) {
        $this->groupcol='Datum';          
      }
    } 
     
    $query=''; 

    $sqlpart = new SQLPart(); 

    $query="SELECT "; 

    if($is_overview) {
      $query.="schueler.Name AS `Schüler`, "; 
    }

    $query.="uebung.Datum as `Datum`,                    
              schueler.Unterricht_Reihenfolge as `Schüler Reihen-folge`,
              uebung.Reihenfolge as `Übung Reihen-folge`,
              uebung.Name as `Uebung Inhalt`  ,
                  "; 

    $query.=$sqlpart->getSQL_COL_CONCAT_Noten(300).',  '; 

    $query.="v_uebung_lookuptypes.LookupList2 as Besonderheiten ,  
                  uebung.Bemerkung  as `Übung Bemerkung`  , 
                  CONCAT(uebung.Anzahl, ' min') Dauer  , 
                  uebungtyp.Name as `Uebung Typ` ,
                  bewertung.Name as Bewertung    ,            
                  uebung.ID
                "; 

    $query.="FROM uebung 
                  INNER JOIN schuljahr ON uebung.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende       
                  INNER join schueler on schueler.ID=uebung.SchuelerID
                                and schueler.Aktiv=1
                  left join uebungtyp on uebung.UebungtypID=uebungtyp.ID 
                  left join bewertung on bewertung.ID = uebung.BewertungID 
                  left join satz  on satz.ID=uebung.SatzID 
                  left join musikstueck on satz.MusikstueckID = musikstueck.ID
                  left JOIN sammlung on sammlung.ID = musikstueck.SammlungID
                  left join v_uebung_lookuptypes on v_uebung_lookuptypes.UebungID=uebung.ID
                  LEFT JOIN kalender ON uebung.Datum = kalender.Datum  "; 

    $query.="WHERE 1=1 "; 


    $this->groupcol='Schueler';         

    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";  
    }    
    
    if (!empty($this->Datum) & empty($this->Datum_bis)) {
      $query.="AND uebung.Datum='".$this->Datum."' ".PHP_EOL;  
    }
    if (!empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND uebung.Datum BETWEEN '".$this->Datum."' AND '".$this->Datum_bis."' ".PHP_EOL; 
    }
    if (empty($this->Datum) & !empty($this->Datum_bis)) {
      $query.="AND uebung.Datum <= '".$this->Datum_bis."' ".PHP_EOL;             
    }

    if ($this->SchuelerID!='') {
      $query.="AND uebung.SchuelerID=".$this->SchuelerID." ";  
    }

    if ($this->Unterricht_Geplant!='') {
      $query.="AND kalender.Unterricht_Geplant=".$this->Unterricht_Geplant." ".PHP_EOL;  
    }
                
    if ($this->Entwurf!='') {
      $query.="AND uebung.Entwurf=".$this->Entwurf." ".PHP_EOL;  
    }   

    if ($this->UebungtypID!='') {
      $query.="AND uebung.UebungtypID=".$this->UebungtypID." ";  
    }
    if ($this->BewertungID!='') {
      $query.="AND uebung.BewertungID=".$this->BewertungID." ";          
    }
    if($this->Suchtext!='') {
      $query.="AND ( uebung.Name LIKE '%".$this->Suchtext."%' 
                  OR uebung.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR uebungtyp.Name LIKE '%".$this->Suchtext."%' 
                  OR v_uebung_lookuptypes.LookupList LIKE '%".$this->Suchtext."%' 
                  OR satz.Name LIKE '%".$this->Suchtext."%' 
                  OR satz.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Name LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Name LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Bemerkung LIKE '%".$this->Suchtext."%' 
                            ) "; 

    }    

    $query.="ORDER BY uebung.Datum DESC, schueler.Unterricht_Reihenfolge, schueler.Name, uebung.Reihenfolge";  

    $stmt = $this->db->prepare($query); 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    // $this->print_query($query); // test 

    $this->show_ID=false; 
    $this->print_table($stmt); 

  }

   public function print_schueler_uebung_entwuerfe($is_overview=false) {

    $query=''; 


    $sqlpart = new SQLPart(); 

    $query="SELECT "; 

    if($is_overview) {
      $query.="schueler.Name AS `Schüler`, "; 
    }

    $query.="uebung.Name as `Uebung Inhalt`  ,
                  "; 
    $query.=$sqlpart->getSQL_COL_CONCAT_Noten(300).',  '; 

    $query.=" v_uebung_lookuptypes.LookupList2 as Besonderheiten ,  
              uebung.Bemerkung  as `Übung Bemerkung`  , 
              CONCAT(uebung.Anzahl, ' min') Dauer  , 
              uebungtyp.Name as `Uebung Typ` ,      
              uebung.ID
                "; 

    $query.="FROM uebung 
                  INNER join schueler on schueler.ID=uebung.SchuelerID
                                and schueler.Aktiv=1
                  left join uebungtyp on uebung.UebungtypID=uebungtyp.ID 
                  left join satz  on satz.ID=uebung.SatzID 
                  left join musikstueck on satz.MusikstueckID = musikstueck.ID
                  left JOIN sammlung on sammlung.ID = musikstueck.SammlungID
                  left join v_uebung_lookuptypes on v_uebung_lookuptypes.UebungID=uebung.ID  "; 

    $query.="      WHERE 1=1 
              AND uebung.Entwurf=1 
    "; 

    $this->groupcol='Schüler';         
    
    if ($this->SchuelerID!='') {
      $query.="AND uebung.SchuelerID=".$this->SchuelerID." ";  
    }
                

    if ($this->UebungtypID!='') {
      $query.="AND uebung.UebungtypID=".$this->UebungtypID." ";  
    }

    if($this->Suchtext!='') {
      $query.="AND ( uebung.Name LIKE '%".$this->Suchtext."%' 
                  OR uebung.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR uebungtyp.Name LIKE '%".$this->Suchtext."%' 
                  OR v_uebung_lookuptypes.LookupList LIKE '%".$this->Suchtext."%' 
                  OR satz.Name LIKE '%".$this->Suchtext."%' 
                  OR satz.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Name LIKE '%".$this->Suchtext."%' 
                  OR musikstueck.Bemerkung LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Name LIKE '%".$this->Suchtext."%' 
                  OR sammlung.Bemerkung LIKE '%".$this->Suchtext."%' 
                            ) "; 
    }    

    $query.="ORDER BY schueler.Name, uebung.Name";  

    $stmt = $this->db->prepare($query); 

    // $this->print_query($query); // test 

    $this->show_ID=false; 
    $this->print_table($stmt); 

  }

  public function print_auswertung_uebungstage_ALT($is_overview=false) {
        // XXXX verworfen, löschen 
    $query="SELECT stunden_plan.Schuljahr, "; 

    if($is_overview) {
      $query.="stunden_plan.Schueler, "; 
    }

    $query.=" stunden_plan.Tage AS `Debutat Tage` , 
              stunden_plan.Stunden AS `Debutat Stunden` , 
              stunden_uebung.Tage_Uebung 'Tage Unterricht gegeben', 
              stunden_uebung.Stunden_Uebung 'Gegebene Unterrichtsstunden', 
              stunden_plan.SchuljahrID as ID 
          FROM 
          (
            SELECT schueler_kalender.SchuelerID
                , schueler.Name as Schueler
                , schuljahr.ID AS SchuljahrID 
                , schuljahr.Bezeichnung  AS Schuljahr 
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage
                , TIME_FORMAT(SEC_TO_TIME( (COUNT(DISTINCT schueler_kalender.Datum) * schueler_unterrichtinfo.Unterricht_Dauer) * 60 * schueler_unterrichtinfo.Unterricht_Gewichtung), '%H:%i')   AS Stunden
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
		        LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )  
            
            WHERE 1=1 AND schueler.Aktiv=1 "; 

            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            } 
            if($this->wochentag_nr!='') {
              $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
            }          
            
      $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) stunden_plan 
          LEFT JOIN 
          ( 
            SELECT uebung.SchuelerID
                , schuljahr.ID AS SchuljahrID
                ,  COUNT(DISTINCT uebung.Datum) as Tage_Uebung 
                ,  TIME_FORMAT(SEC_TO_TIME( SUM(uebung.Anzahl) * 60), '%H:%i')  Stunden_Uebung 
            FROM uebung 
            INNER JOIN schueler ON uebung.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON uebung.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
            WHERE 1=1 "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }  
      $query.="AND Datum IN (SELECT Datum FROM kalender WHERE Unterricht_Protokolliert =1 ) 
            GROUP BY uebung.SchuelerID, schuljahr.ID 
          ) AS stunden_uebung 
          ON stunden_plan.SchuljahrID = stunden_uebung.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebung.SchuelerID            
        ORDER BY stunden_plan.Schueler  ASC, stunden_plan.Schuljahr DESC "; 

    // $this->print_query($query); // test 
    
    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 

    
  }

  /***** XXXX ***/  

    private function getBerechnung($colname) {

    $strSQL=""; 

    switch ($colname) {
      case 'uebung_minuten':
        
            $strSQL="CASE  
                  WHEN uebung.ID IS NOT NULL 
                    THEN  ( SUM(uebung.Anzahl) *  schueler_unterrichtinfo.Unterricht_Gewichtung )
                  WHEN uebung.ID IS NULL 
                      AND schueler_kalender.Datum <= CURDATE() 
                      AND schueler_kalender.Berechnen = 1 
                    THEN (schueler_unterrichtinfo.Unterricht_Dauer * schueler_unterrichtinfo.Unterricht_Gewichtung) 
                  WHEN uebung.ID IS NULL 
                      AND schueler_kalender.Datum <= CURDATE() 
                      AND schueler_kalender.Berechnen = 0 
                    THEN 0 
                END"; 
        break; 

      case 'uebung_tage':
        
            $strSQL="CASE  
                  WHEN uebung.ID IS NOT NULL 
                    THEN  COUNT(DISTINCT uebung.Datum) 
                  WHEN uebung.ID IS NULL 
                      AND schueler_kalender.Datum <= CURDATE() 
                      AND schueler_kalender.Berechnen = 1 
                    THEN COUNT(DISTINCT schueler_kalender.Datum) 
                  WHEN uebung.ID IS NULL 
                      AND schueler_kalender.Datum <= CURDATE() 
                      AND schueler_kalender.Berechnen = 0 
                    THEN 0 
                END"; 
        break; 

      case 'uebungstag_minuten':
        
            $strSQL="schueler_unterrichtinfo.Unterricht_Dauer * schueler_unterrichtinfo.Unterricht_Gewichtung"; 
        
        break;         

    }
    return $strSQL; 
  }


  public function print_auswertung_uebungstage_schuljahr_schueler($is_overview=false) {

    $query="SELECT schuljahr.Bezeichnung AS Schuljahr
          , schueler.Name AS `Schüler` 
          , COUNT(DISTINCT schueler_kalender.Datum) as `Plan Übungstage` 
          -- , schueler_kalender.Datum as Unterricht_Datum 
          -- , ROUND(SUM(".$this->getBerechnung('uebungstag_minuten').") / 60, 2)   as  `Plan Übungstag Stunden` 
          , TIME_FORMAT(SEC_TO_TIME( SUM(".$this->getBerechnung('uebungstag_minuten').") * 60),  '%H:%i') as  `Plan Übungstag Stunden` 
          , ROUND(SUM(".$this->getBerechnung('uebungstag_minuten').") / 45, 2)   as  `Plan Übungstag Debutatstunden`  
          , SUM(uebungen.Uebung_Tage) as `Uebung Tage`            
          , TIME_FORMAT(SEC_TO_TIME( SUM(uebungen.Uebungen_Minuten)  * 60),  '%H:%i') as  `Übung Stunden`
          -- , ROUND(SUM(uebungen.Uebungen_Minuten) / 60, 2) as `Übungsstunden2` 
          , TIME_FORMAT(SEC_TO_TIME( (SUM(uebungen.Uebungen_Minuten) - SUM(".$this->getBerechnung('uebungstag_minuten').")) * 60),  '%H:%i') 
              as `Abweichung Übungsstunden - Übungstag-Stunden `
      FROM 
        schueler_kalender
    		INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum         
        INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
		    LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )        
        LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende           
        LEFT JOIN 
        (
          SELECT schueler_kalender.Datum
              , schueler_kalender.SchuelerID
              , schueler_kalender.Berechnen 
              , schuljahr.ID AS SchuljahrID 
              -- , COUNT(DISTINCT uebung.Datum) AS Anzahl_Uebungstage
              , (".$this->getBerechnung('uebung_tage').") as Uebung_Tage                
              , (".$this->getBerechnung('uebung_minuten').") as Uebungen_Minuten          
          FROM schueler_kalender
                  INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum   
                  INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
                  LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                            AND (2 = 1  
                            OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                            OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                            OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                            OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                          )        
                  LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende           
                  LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID 
                      AND schueler_kalender.Datum = uebung.Datum                   
                  WHERE schueler.Aktiv=1 "; 

                  if($this->SchuljahrID!='') {
                    $query.="AND schuljahr.ID = :SchuljahrID ";      
                  }      
                    
                  if($this->SchuelerID!='') {
                    $query.="AND schueler.ID = :SchuelerID " ;       
                  }
                  
                  if($this->wochentag_nr!='') {
                    $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
                  }
                  if($this->NurWochentage) {
                            $query.=" AND schueler.Unterricht_Wochentag BETWEEN 1 AND 5 ".PHP_EOL;   
                  }                    
                                          
              $query.="GROUP BY schueler_kalender.Datum
                      , schueler_kalender.SchuelerID 
                      , schuljahr.ID 
        )  uebungen 
        ON  schueler_kalender.Datum = uebungen.Datum 
        AND schueler_kalender.SchuelerID = uebungen.SchuelerID 
        AND schuljahr.ID = uebungen.SchuljahrID 
      WHERE schueler.Aktiv=1 "; 
 
    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";      
    }      
      
    if($this->SchuelerID!='') {
      $query.="AND schueler.ID = :SchuelerID " ;       
    }
    
    if($this->wochentag_nr!='') {
      $query.="AND  schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
    }
    if($this->NurWochentage) {
            $query.=" AND schueler.Unterricht_Wochentag BETWEEN 1 AND 5 ".PHP_EOL;   
    }                    
                    
                 
    $query.="GROUP BY schuljahr.ID, schueler_kalender.SchuelerID "; 
    $query.="ORDER BY schueler.Name "; 

    // echo '<pre>'.$query.'</pre>'; // test 

    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 
  }

  public function print_auswertung_uebungstage_kalenderwoche($is_overview=false) {

    $query="SELECT schuljahr.Bezeichnung AS Schuljahr
          , MIN(schueler_kalender.Datum) AS `Datum von`
          , MAX(schueler_kalender.Datum) AS `Datum bis`     
          , kalender.Kalenderwoche 
          , COUNT(DISTINCT schueler_kalender.Datum) as `Plan Übungstage` 
          -- , schueler_kalender.Datum as Unterricht_Datum 
          -- , ROUND(SUM(".$this->getBerechnung('uebungstag_minuten').") / 60, 2)   as  `Plan Übungstag Stunden` 
          , TIME_FORMAT(SEC_TO_TIME( SUM(".$this->getBerechnung('uebungstag_minuten').") * 60),  '%H:%i') as  `Plan Übungstag Stunden` 
          , REPLACE(ROUND(SUM(".$this->getBerechnung('uebungstag_minuten').") / 45, 2), '.', ',')   as  `Plan Übungstag Debutatstunden`           
          , SUM(uebungen.Uebung_Tage) as `Uebung Tage` 
          , TIME_FORMAT(SEC_TO_TIME( SUM(uebungen.Uebungen_Minuten)  * 60),  '%H:%i') as  `Übung Stunden`          
      FROM 
        schueler_kalender
    		INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum     
        -- LEFT JOIN ferien ON kalender.Datum BETWEEN ferien.Datum_Start AND ferien.Datum_Ende 
        -- LEFT JOIN feiertag ON kalender.Datum = feiertag.Datum                
        INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
		    LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )        
        LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende           
        LEFT JOIN 
        (
          SELECT schueler_kalender.Datum
              , schueler_kalender.SchuelerID
              , schueler_kalender.Berechnen 
              , schuljahr.ID AS SchuljahrID 
            -- , COUNT(DISTINCT uebung.Datum) AS Anzahl_Uebungstage
              , (".$this->getBerechnung('uebung_tage').") as Uebung_Tage    
              , (".$this->getBerechnung('uebung_minuten').") as Uebungen_Minuten         
          FROM schueler_kalender
                  INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum   
                  INNER JOIN schueler ON schueler.ID= schueler_kalender.SchuelerID 
                  LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                            AND (2 = 1  
                            OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                            OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                            OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                            OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                          )        
                  LEFT JOIN schuljahr ON kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende           
                  LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID 
                      AND schueler_kalender.Datum = uebung.Datum                   
                WHERE schueler.Aktiv=1 
                "; 
                  if($this->SchuljahrID!='') {
                    $query.="AND schuljahr.ID = :SchuljahrID ";      
                  }      
                  if($this->NurWochentage) {
                    $query.=" AND schueler.Unterricht_Wochentag BETWEEN 1 AND 5 ".PHP_EOL;   
                  }                    
                
            $query.="GROUP BY schueler_kalender.Datum
                    , schueler_kalender.SchuelerID 
                    , schuljahr.ID 
          )   uebungen 
       ON  schueler_kalender.Datum = uebungen.Datum 
        AND schueler_kalender.SchuelerID = uebungen.SchuelerID 
        AND schuljahr.ID = uebungen.SchuljahrID 
      WHERE schueler.Aktiv=1 "; 
 
    if($this->SchuljahrID!='') {
      $query.="AND schuljahr.ID = :SchuljahrID ";      
    }      
    if($this->NurWochentage) {
      $query.=" AND schueler.Unterricht_Wochentag BETWEEN 1 AND 5 ".PHP_EOL;   
    }    
          
                 
    $query.=" GROUP BY kalender.Kalenderwoche "; 
    $query.="ORDER BY `Datum von` DESC  "; 

    // echo '<pre>'.$query.'</pre>'; // test 

    $stmt = $this->db->prepare($query); 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 
  }

  public function print_auswertung_uebungstage_kalenderwoche_ALT($is_overview=false) {
        // XXXX löschen 
    $query=''; 

    $query.="SELECT Schuljahr
      , Kalenderwoche as KW 
      , MIN(Datum) AS `Datum von`
      , MAX(Datum) AS `Datum bis` 
      -- , ROUND(SUM(Dauer_Minuten_Uebungstag),0)  AS `Plan Minuten` 
      , REPLACE(ROUND(SUM(Dauer_Minuten_Uebungstag) / 60.00, 2), '.', ',')  AS `Plan Stunden (Übungstage)`   
      , REPLACE(ROUND(SUM(Dauer_Minuten_Uebungen) / 60.00, 2), '.', ',')  AS `Ist Stunden (Übungen)`  
      , REPLACE(ROUND(SUM(Dauer_Minuten_Uebungen_Berechnet) / 60.00, 2), '.', ',')  AS `Ist Stunden Berechnet `  
      -- , REPLACE(ROUND((SUM(Dauer_Minuten_Uebungen) - SUM(Dauer_Minuten_Uebungstag)) / 60.00, 2), '.', ',')  AS `Abweichung Stunden`  
      , REPLACE(ROUND((SUM(Dauer_Minuten_Uebungen_Berechnet) - SUM(Dauer_Minuten_Uebungstag)) / 60.00, 2), '.', ',')  AS `Abweichung Stunden`  

      , REPLACE(ROUND(SUM(Dauer_Minuten_Uebungstag) / 45.00, 2), '.', ',')  AS `Plan Debutat Stunden (Übungstage)` 
      -- , ROUND(SUM(Dauer_Minuten_Uebungen),0)  AS `Unterricht Minuten` 
 
      , REPLACE(ROUND(SUM(Dauer_Minuten_Uebungen_Berechnet) / 45.00, 2), '.', ',')  AS `Ist Debutat Stunden (Übungen)` 
      
      -- , (SUM(Dauer_Minuten_Uebungen) - SUM(Dauer_Minuten_Uebungstag)) 

      , count(DISTINCT Datum) AS `Anzahl Tage` 
      , count(DISTINCT SchuelerID) `Anzahl Schüler` 

      -- , SUM(Dauer_Minuten_Uebungen) - SUM(Dauer_Minuten_Uebungstag)


    FROM 
    (
        SELECT schueler_kalender.Datum 
            , kalender.Kalenderwoche 
            , schueler_kalender.SchuelerID  
            , schuljahr.Bezeichnung AS Schuljahr 
            , (schueler_unterrichtinfo.Unterricht_Dauer * schueler_unterrichtinfo.Unterricht_Gewichtung) AS Dauer_Minuten_Uebungstag  
            , ( SUM(uebung.Anzahl) *  schueler_unterrichtinfo.Unterricht_Gewichtung ) as Dauer_Minuten_Uebungen 
            -- wenn keine Übung eingetragen wurde (Schüler entschuldigt oder unentschuldigt gefehlet hat), der Übungstag dann berechnet werden soll
            , CASE  
                WHEN schueler_kalender.Datum <= CURDATE() 
                  AND schueler_kalender.Berechnen = 1 
                  AND uebung.ID IS NULL 
                THEN (schueler_unterrichtinfo.Unterricht_Dauer * schueler_unterrichtinfo.Unterricht_Gewichtung) 
                WHEN uebung.ID IS NOT NULL THEN  ( SUM(uebung.Anzahl) *  schueler_unterrichtinfo.Unterricht_Gewichtung ) 
              END as Dauer_Minuten_Uebungen_Berechnet 
 
        FROM schueler_kalender
        INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
        INNER JOIN schuljahr ON kalender.Datum BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
        INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
        INNER JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
          AND (2 = 1  
          OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
          OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
          OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
          OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
          )
          LEFT JOIN uebung ON schueler.ID = uebung.SchuelerID 
          AND schueler_kalender.Datum = uebung.Datum     
      WHERE 1=1 
          AND schueler.Aktiv =1  
          "; 

          if($this->SchuljahrID!=''){
            $query.="AND schuljahr.ID = :SchuljahrID "; 
          } 
          if($this->Kalenderwoche!='') {
            $query.="AND kalender.Kalenderwoche = :Kalenderwoche ".PHP_EOL;   
          }    
          if($this->NurWochentage) {
            $query.=" AND schueler.Unterricht_Wochentag BETWEEN 1 AND 5 ".PHP_EOL;   
          }    
                                
      $query.="GROUP BY schueler_kalender.Datum, schueler_kalender.SchuelerID
              ORDER BY schueler_kalender.Datum DESC, schueler_kalender.SchuelerID   
          ) tage 
          GROUP BY schuljahr, Kalenderwoche
          ORDER BY `Datum von` DESC 
      "; 

    // $this->print_query($query); // test 
    
    $stmt = $this->db->prepare($query); 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    if($this->Kalenderwoche!=''){
      $stmt->bindParam(':Kalenderwoche', $this->Kalenderwoche); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 

    
  }

  public function print_auswertung_schuljahr_debutatstunden($is_overview=false) {
    // "Auswertung Übungstage" 

    $query="SELECT stunden_plan.Schuljahr, "; 

    if($is_overview) {
      $query.="stunden_plan.Schueler, "; 
    }

    $query.=" stunden_plan.Tage AS `Debutat Tage` , 
              stunden_plan.Stunden AS `Debutat Stunden` , 
              stunden_uebung.Tage_Uebung 'Tage Unterricht gegeben', 
              stunden_uebung.Stunden_Uebung 'Gegebene Unterrichtsstunden', 
              stunden_plan.SchuljahrID as ID  
          FROM 
          (
            SELECT schueler_kalender.SchuelerID
                , schueler.Name as Schueler
                , schuljahr.ID AS SchuljahrID 
                , schuljahr.Bezeichnung  AS Schuljahr 
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage
                , TIME_FORMAT(SEC_TO_TIME( (COUNT(DISTINCT schueler_kalender.Datum) * schueler_unterrichtinfo.Unterricht_Dauer) * 60 * schueler_unterrichtinfo.Unterricht_Gewichtung), '%H:%i')   AS Stunden
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
		        LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )  
            
            WHERE 1=1 AND schueler.Aktiv=1 "; 

            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            } 
            if($this->wochentag_nr!='') {
              $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
            }          
            
      $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) stunden_plan 
          LEFT JOIN 
          ( 
            SELECT uebung.SchuelerID
                , schuljahr.ID AS SchuljahrID
                ,  COUNT(DISTINCT uebung.Datum) as Tage_Uebung 
                ,  TIME_FORMAT(SEC_TO_TIME( SUM(uebung.Anzahl) * 60), '%H:%i')  Stunden_Uebung 
            FROM uebung 
            INNER JOIN schueler ON uebung.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON uebung.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
            WHERE 1=1 "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }  
      $query.="AND Datum IN (SELECT Datum FROM kalender WHERE Unterricht_Protokolliert =1 ) 
            GROUP BY uebung.SchuelerID, schuljahr.ID 
          ) AS stunden_uebung 
          ON stunden_plan.SchuljahrID = stunden_uebung.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebung.SchuelerID            
        ORDER BY stunden_plan.Schueler  ASC, stunden_plan.Schuljahr DESC "; 

    // $this->print_query($query); // test 
    
    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 

    
  }

  public function print_auswertung_uebungstage_obsolete2($is_overview=false) {

    $query="SELECT stunden_plan.Schuljahr, "; 

    if($is_overview) {
      $query.="stunden_plan.Schueler, "; 
    }

    $query.=" stunden_plan.Tage AS `Debutat Tage` , 
              stunden_plan.Stunden AS `Debutat Stunden` , 
              stunden_uebungstage.Tage AS `Tage berechnet`, 
              stunden_uebungstage.Stunden_berechnet AS 'Stunden berechnet',  
              stunden_uebung.Stunden_uebung 'Stunden Übung', 
              stunden_plan.SchuljahrID as ID  
          FROM 
          (
            SELECT schueler_kalender.SchuelerID
                , schueler.Name as Schueler
                , schuljahr.ID AS SchuljahrID 
                , schuljahr.Bezeichnung  AS Schuljahr 
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage
                , TIME_FORMAT(SEC_TO_TIME( (COUNT(DISTINCT schueler_kalender.Datum) * schueler_unterrichtinfo.Unterricht_Dauer) * 60 * schueler_unterrichtinfo.Unterricht_Gewichtung), '%H:%i')   AS Stunden
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
		        LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )  
            
            WHERE 1=1 AND schueler.Aktiv=1 "; 

            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            } 
            if($this->wochentag_nr!='') {
              $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
            }          
            
      $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) stunden_plan 
          LEFT JOIN 
          ( 
            SELECT schueler_kalender.SchuelerID
                , schuljahr.ID AS SchuljahrID  
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage 
                , TIME_FORMAT(SEC_TO_TIME( (COUNT(schueler_kalender.Datum) * schueler_unterrichtinfo.Unterricht_Dauer) * 60), '%H:%i')   AS Stunden_berechnet  
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
		        LEFT JOIN schueler_unterrichtinfo ON schueler_kalender.SchuelerID = schueler_unterrichtinfo.SchuelerID 
                  AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                )              
            WHERE 1=1 
            AND kalender.Unterricht_Protokolliert = 1
            -- AND schueler_kalender.Berechnen = 1  "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }                    
            $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) AS stunden_uebungstage 
          ON stunden_plan.SchuljahrID = stunden_uebungstage.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebungstage.SchuelerID  
          LEFT JOIN 
          ( 
            SELECT uebung.SchuelerID
                , schuljahr.ID AS SchuljahrID  
                ,  TIME_FORMAT(SEC_TO_TIME( SUM(uebung.Anzahl) * 60), '%H:%i')  Stunden_Uebung 
            FROM uebung 
            INNER JOIN schueler ON uebung.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON uebung.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
            WHERE 1=1 "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }  
      $query.="AND Datum IN (SELECT Datum FROM kalender WHERE Unterricht_Protokolliert =1 ) 
            GROUP BY uebung.SchuelerID, schuljahr.ID 
          ) AS stunden_uebung 
          ON stunden_plan.SchuljahrID = stunden_uebung.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebung.SchuelerID            
        ORDER BY stunden_plan.Schueler  ASC, stunden_plan.Schuljahr DESC "; 

    // $this->print_query($query); // test 
    
    $stmt = $this->db->prepare($query); 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 

    
  }

  public function print_auswertung_uebungstage_obsolete($is_overview=false) {

    $query="SELECT stunden_plan.Schuljahr, "; 

    if($is_overview) {
      $query.="stunden_plan.Schueler, "; 
    }

    $query.=" stunden_plan.Tage AS `Tage Plan` , 
              stunden_plan.Stunden AS `Stunden Plan` , 
              stunden_uebungstage.Tage AS `Tage berechnet`, 
              stunden_uebungstage.Stunden_berechnet AS 'Stunden berechnet',  
              stunden_uebung.Stunden_uebung 'Stunden Übung', 
              stunden_plan.SchuljahrID as ID  
          FROM 
          (
            SELECT schueler_kalender.SchuelerID
                , schueler.Name as Schueler
                , schuljahr.ID AS SchuljahrID 
                , schuljahr.Bezeichnung  AS Schuljahr 
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage
                , TIME_FORMAT(SEC_TO_TIME( (COUNT(DISTINCT schueler_kalender.Datum) * schueler.Unterricht_Dauer) * 60 * schueler.Unterricht_Gewichtung), '%H:%i')   AS Stunden
            
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 

            
            WHERE 1=1 AND schueler.Aktiv=1 "; 

            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            } 
            if($this->wochentag_nr!='') {
              $query.="AND schueler.Unterricht_Wochentag=".$this->wochentag_nr." ".PHP_EOL;   
            }          
            
      $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) stunden_plan 
          LEFT JOIN 
          ( 
            SELECT schueler_kalender.SchuelerID
                , schuljahr.ID AS SchuljahrID  
                , COUNT(DISTINCT schueler_kalender.Datum) AS Tage 
                ,  TIME_FORMAT(SEC_TO_TIME( (COUNT(schueler_kalender.Datum) * schueler.Unterricht_Dauer) * 60), '%H:%i')   AS Stunden_berechnet  
            FROM schueler_kalender
            INNER JOIN kalender ON schueler_kalender.Datum = kalender.Datum 
            INNER JOIN schueler ON schueler_kalender.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON schueler_kalender.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
            WHERE 1=1 
            AND kalender.Unterricht_Protokolliert = 1
            AND schueler_kalender.Berechnen = 1  "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }                    
            $query.="GROUP BY schueler_kalender.SchuelerID, schuljahr.ID 
          ) AS stunden_uebungstage 
          ON stunden_plan.SchuljahrID = stunden_uebungstage.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebungstage.SchuelerID  
          LEFT JOIN 
          ( 
            SELECT uebung.SchuelerID
                , schuljahr.ID AS SchuljahrID  
                ,  TIME_FORMAT(SEC_TO_TIME( SUM(uebung.Anzahl) * 60), '%H:%i')  Stunden_Uebung 
            FROM uebung 
            INNER JOIN schueler ON uebung.SchuelerID  = schueler.ID
            INNER JOIN schuljahr ON uebung.Datum  BETWEEN schuljahr.Datum_Start AND schuljahr.Datum_Ende 
            WHERE 1=1 "; 
            if($this->SchuelerID!=''){
              $query.="AND schueler.ID = :SchuelerID "; 
            } 
            if($this->SchuljahrID!=''){
              $query.="AND schuljahr.ID = :SchuljahrID "; 
            }  
      $query.="AND Datum IN (SELECT Datum FROM kalender WHERE Unterricht_Protokolliert =1 ) 
            GROUP BY uebung.SchuelerID, schuljahr.ID 
          ) AS stunden_uebung 
          ON stunden_plan.SchuljahrID = stunden_uebung.SchuljahrID 
          AND stunden_plan.SchuelerID = stunden_uebung.SchuelerID            
        ORDER BY stunden_plan.Schueler  ASC "; 

    // $this->print_query($query); // test 
    
    $stmt = $this->db->prepare($query); 

    if($this->SchuljahrID!=''){
      $stmt->bindParam(':SchuljahrID', $this->SchuljahrID, PDO::PARAM_INT); 
    } 

    if($this->SchuelerID!=''){
      $stmt->bindParam(':SchuelerID', $this->SchuelerID, PDO::PARAM_INT); 
    } 

    $this->show_ID=false; 
    $this->add_link_edit=false; 
    $this->print_table($stmt); 

    
  }

  private function get_querypart_schueler_lookuptypes($LookupID) {

      $tmpSQL="SELECT SchuelerID
                , GROUP_CONCAT(LookupList SEPARATOR ' / ') LookupList
                , GROUP_CONCAT(LookupList2 SEPARATOR '<br /><br />') LookupList2
              FROM 
              (
                  SELECT schueler_lookup.SchuelerID 
                      , lookup_type.ID as LookupTypeID
                      , concat(lookup_type.Name,': ', GROUP_CONCAT(DISTINCT lookup.Name  order by lookup.Name SEPARATOR ', ')) LookupList          
                      , concat(lookup_type.Name,':<br />', GROUP_CONCAT(DISTINCT lookup.Name  order by lookup.Name SEPARATOR ',<br >')) LookupList2       
                  FROM schueler_lookup 
                      left join lookup on lookup.ID = schueler_lookup.LookupID 
                      left join lookup_type on lookup_type.ID = lookup.LookupTypeID
                  WHERE 1=1 ".PHP_EOL; 
      
      $tmpSQL.= $LookupID!=''?"AND schueler_lookup.LookupID=".$LookupID." ".PHP_EOL:" ".PHP_EOL; 
    
      $tmpSQL.="GROUP BY schueler_lookup.SchuelerID ,  lookup_type.ID 
                ORDER BY schueler_lookup.SchuelerID, lookup_type.type_key
                ) schueler_lookuptype 
            GROUP BY SchuelerID ".PHP_EOL ; 

      return $tmpSQL;             
  }

  private function get_querypart_schueler_unterrichtinfos() {

    $tmpSQL="SELECT SchuelerID 
                  , GROUP_CONCAT(CASE 
                      WHEN Datum_von IS NULL AND Datum_bis IS NULL 
                        THEN CONCAT('Dauer: ', Unterricht_Dauer, ' min, Gewichtung: ', Unterricht_Gewichtung)
                      WHEN Datum_von IS NULL AND Datum_bis IS NOT NULL 
                        THEN CONCAT('Dauer: ', Unterricht_Dauer, ' min, Gewichtung: ', Unterricht_Gewichtung, ' (bis ', DATE_FORMAT(Datum_bis, '%d.%m.%Y'), ')')
                      WHEN Datum_von IS NOT NULL AND Datum_bis IS NULL 
                        THEN CONCAT('Dauer: ', Unterricht_Dauer, ' min, Gewichtung: ', Unterricht_Gewichtung, ' (ab ', DATE_FORMAT(Datum_von, '%d.%m.%Y'), ')')	  
                      WHEN Datum_von IS NOT NULL AND Datum_bis IS NOT NULL 
                        THEN CONCAT('Dauer: ', Unterricht_Dauer, ' min, Gewichtung: ', Unterricht_Gewichtung, ' (', DATE_FORMAT(Datum_von, '%d.%m.%Y'),' - ',DATE_FORMAT(Datum_bis, '%d.%m.%Y') , ')')		    			
                  END 
                  ORDER BY Datum_von
                  SEPARATOR '<br> '
                ) InfoList
          FROM schueler_unterrichtinfo 
          -- WHERE SchuelerID =35 
          GROUP BY SchuelerID ".PHP_EOL; 

    return $tmpSQL;             
  }

  private function print_table($stmt, $test=false) {

    try {
      $stmt->execute(); 
      if ($test) {
        echo '<pre>'; 
        $stmt->DebugDumpParams(); // Test    
        echo '</pre>'; 
      }
      $html = new HTML_Table($stmt); 
      $html->add_link_edit=$this->add_link_edit;      
      $html->edit_link_table=$this->table_edit; 
      $html->edit_link_open_newpage=true; 
      $html->show_missing_data_message=false;      
      $html->group_col=$this->groupcol; 
      // $html->show_row_count=true; 
      $html->show_ID= $this->show_ID; 
      $html->print_table2(); 

    }
    catch (PDOException $e) {
      $this->info->print_user_error(); 
      $this->info->print_error($stmt, $e); 
    }

  }

  public function print_query($sql) { 
    echo '<pre>'.$sql.'</pre>'; 
  }

}

?>