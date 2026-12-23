<?php 

include_once("dbconn/class.db.php"); 
include_once("class.htmlinfo.php"); 
include_once("class.htmlselect.php"); 
include_once("class.htmltable.php"); 

class Unterrichtsinfo {

  public $table_name='schueler_unterrichtinfo'; 

  public $ID='';
  public $SchuelerID=''; 
  public $Datum_von='' ; 
  public $Datum_bis='' ; 
  public $Unterricht_Dauer='' ; 
  public $Unterricht_Gewichtung='' ; 

  public $titles_selected_list; 
  public $Title='Unterichtsinfo';
  public $Titles='Unterichtsinfos';  

  public string $Fehlerinfo=''; 

  private $db; 
  private $info; 

  public function __construct(){
    $conn=new DBConnection(); 
    $this->db=$conn->db; 
    $this->info=new HTML_Info(); 
  }  

  function insert_row ($SchuelerID) {
 
    $insert = $this->db->prepare("INSERT INTO `schueler_unterrichtinfo` 
                                  SET SchuelerID  = :SchuelerID "
                                 );

    $insert->bindParam(':SchuelerID', $SchuelerID, PDO::PARAM_INT);  

    try {
      $insert->execute(); 
      $this->ID=$this->db->lastInsertId();
      // $this->load_row();   
    }
      catch (PDOException $e) {
      $this->info->print_user_error(); 
      $this->info->print_error($insert, $e);  ; 
    }
  }  
   
  function load_row() {

    $select = $this->db->prepare("SELECT ID
                          , SchuelerID
                          , Datum_von
                          , Datum_bis
                          , Unterricht_Dauer
                          , Unterricht_Gewichtung 
                          FROM `schueler_unterrichtinfo` 
                          WHERE `ID` = :ID");

    $select->bindParam(':ID', $this->ID, PDO::PARAM_INT);
    $select->execute(); 

    if ($select->rowCount()==1) {
      $row_data=$select->fetch();
      $this->SchuelerID=$row_data["SchuelerID"];     
      $this->Datum_von=$row_data["Datum_von"];
      $this->Datum_bis=$row_data["Datum_bis"];     
      $this->Unterricht_Dauer=$row_data["Unterricht_Dauer"];                    
      $this->Unterricht_Gewichtung=$row_data["Unterricht_Gewichtung"];                    
      return true; 
    } 
    else {
      return false; 
    }  
  }  

  function load_row_akt($SchuelerID) {

    $Datum_Heute=date('Y-m-d');     

    $sql = "SELECT ID
                  , SchuelerID
                  , Datum_von
                  , Datum_bis
                  , Unterricht_Dauer
                  , Unterricht_Gewichtung 
                FROM `schueler_unterrichtinfo` 
                WHERE SchuelerID = :SchuelerID 
                    AND ( 
                    2=1 
                      OR ( Datum_von IS NULL AND Datum_bis IS NULL ) 
                      OR ( Datum_von IS NULL AND :Datum <= Datum_bis )   
                      OR ( :Datum >= Datum_von AND Datum_bis IS NULL  ) 
                      OR ( :Datum BETWEEN Datum_von AND Datum_bis) 		                                       
                    ) "; 
    $select = $this->db->prepare($sql);

    $select->bindParam(':Datum', $Datum_Heute);
    $select->bindParam(':SchuelerID', $SchuelerID);

    $select->execute(); 

    if ($select->rowCount()==1) {
      $row_data=$select->fetch();
      $this->SchuelerID=$row_data["SchuelerID"];     
      $this->Datum_von=$row_data["Datum_von"];
      $this->Datum_bis=$row_data["Datum_bis"];     
      $this->Unterricht_Dauer=$row_data["Unterricht_Dauer"];                    
      $this->Unterricht_Gewichtung=$row_data["Unterricht_Gewichtung"];                    
      return true; 
    } 
    else {
      return false; 
    }  
  }  


  function delete(){

    $delete = $this->db->prepare("DELETE FROM `schueler_unterrichtinfo` WHERE ID=:ID"); 
    $delete->bindValue(':ID', $this->ID);  

    try {
      $delete->execute(); 
      return true;        
    }
    catch (PDOException $e) {
      $this->info->print_user_error(); 
      $this->info->print_error($delete, $e);  
      return false; 
    }  
  }  

  function is_deletable() {
    $is_deletable = true; 

    $this->load_row(); 

    $select = $this->db->prepare("SELECT * FROM schueler_unterrichtinfo  
                                  WHERE SchuelerID=:SchuelerID");
    $select->bindValue(':SchuelerID', $this->SchuelerID); 

    $select->execute();  

    if ($select->rowCount() == 1 ){
      $this->Fehlerinfo='Eintrag kann nicht gelöscht werden, da mindestens ein Eintrag pro Schüler verbleiben muss'; 
      return false;       
    } 

    return true; 
;
    // XXXX Bedingungen für löschbarkeit müssen noch definiert werden  
    // mind. 1 Eintrag muss vorhanden sein. 

  }

  function update_row($SchuelerID, $Unterricht_Dauer, $Unterricht_Gewichtung, $Datum_von, $Datum_bis) {

    $update = $this->db->prepare("UPDATE `schueler_unterrichtinfo` 
                            SET `SchuelerID`=:SchuelerID,
                                Datum_von=:Datum_von, 
                                Datum_bis=:Datum_bis, 
                                Unterricht_Dauer=:Unterricht_Dauer, 
                                Unterricht_Gewichtung=:Unterricht_Gewichtung 
                            WHERE `ID` = :ID"); 

    $update->bindParam(':ID', $this->ID, PDO::PARAM_INT);

    $update->bindParam(':SchuelerID', $SchuelerID, ($SchuelerID==''? PDO::PARAM_NULL:PDO::PARAM_INT));
    $update->bindParam(':Datum_von', $Datum_von, ($Datum_von==''? PDO::PARAM_NULL:PDO::PARAM_STR));
    $update->bindParam(':Datum_bis', $Datum_bis, ($Datum_bis==''? PDO::PARAM_NULL:PDO::PARAM_STR));
    $update->bindParam(':Unterricht_Dauer', $Unterricht_Dauer); 
    $update->bindParam(':Unterricht_Gewichtung', $Unterricht_Gewichtung); 

    try {
      $update->execute(); 
      // $this->load_row();  
    }
    catch (PDOException $e) {
      $this->info->print_user_error(); 
      $this->info->print_error($update, $e);  
    }
  }
}


?>