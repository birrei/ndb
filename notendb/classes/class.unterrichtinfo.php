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

  function delete(){

    // echo '<p>Lösche schueler_unterrichtinfo ID: '.$this->ID.':</p>';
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
    $this->Fehlerinfo='Info kann aktuell nicht gelöscht werden XXXX';
    // XXXX Bedingungen für löschbarkeit müssen noch definiert werden  
    return false; 

    // $select = $this->db->prepare("SELECT * FROM uebung 
    //                               WHERE SatzID=:SatzID 
    //                               AND SchuelerID=:SchuelerID");
    // $select->bindValue(':SatzID', $this->SatzID); 
    // $select->bindValue(':SchuelerID', $this->SchuelerID); 

    // $select->execute();  

    // if ($select->rowCount() > 0 ){
    //   $this->load_row(); 
    //   $this->info->print_warning('Die Verknüpfung kann nicht gelöscht werden, 
    //                               da bereits '.$select->rowCount().' Übungen zum Satz mit dem Schüler verknüpft sind.<br>'); 
    //   return false;       
    // } else {
    //   return true; 
    // }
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