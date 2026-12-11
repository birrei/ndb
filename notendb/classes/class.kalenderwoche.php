<?php 

include_once("dbconn/class.db.php"); 
include_once("class.htmlinfo.php"); 
include_once("class.htmlselect.php"); 
include_once("class.kalender.php"); 

class Kalenderwoche {

  public $table_name=''; // 
  public $ID;
  public $Name;

  public $Title='Kalenderwoche';
  public $Titles='Kalenderwochen';  
  public string $infotext=''; 
  public $titles_selected_list; 


  private $db; 
  private $info; 

  public function __construct(){
    $conn=new DBConnection(); 
    $this->db=$conn->db; 
    $this->info=new HTML_Info(); 
  }
 
  function print_preselect($value_selected=''){

    $query="SELECT DISTINCT Kalenderwoche, Kalenderwoche as KW
            FROM kalender
            ORDER BY Kalenderwoche 
          "; 
    
    $stmt = $this->db->prepare($query); 

    try {
      $stmt->execute(); 
      $html = new HTML_Select($stmt); 
      $html->print_preselect("Kalenderwoche", $value_selected, true); 
    }
    catch (PDOException $e) {
      $this->info->print_user_error(); 
      $this->info->print_error($stmt, $e); 
    }
  }  




}

 



?>