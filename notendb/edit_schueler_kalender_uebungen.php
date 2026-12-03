
<?php 
include_once('head_raw.php');
include_once("classes/class.kalendertag.php");
include_once("classes/class.uebung.php");
include_once("classes/class.query.php");

echo '<div style="display: grid; grid-template-columns: auto auto;">'; 

$SchuelerID = $_GET["SchuelerID"]; 

$Datum=(isset($_REQUEST["Datum"])?$_REQUEST["Datum"]:''); 

$Datum_date = date($Datum); 

$option=isset($_REQUEST["option"])?$_REQUEST["option"]:'';

$show_data=true; 

if(empty($Datum)){
    $show_data=false; 
    goto foot; 
}

switch($option) {
  case 'insert_uebung_default': 
    $uebung = new Uebung(); 
    $uebung->insert_row_default($SchuelerID, $Datum); 
    break; 
}

$uebungstag=new SchuelerKalendertag();
$uebungstag->SchuelerID=$SchuelerID; 
$uebungstag->Datum_EN=$Datum; 
$uebungstag->print_table_uebungen(); //  

echo '</div>'; 

foot: 

include_once('foot_raw.php');

?>
