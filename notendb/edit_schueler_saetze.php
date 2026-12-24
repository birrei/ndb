<?php 
include_once('head_raw.php');
include_once("classes/class.query.php");

echo '<div style="display: grid; grid-template-columns: auto auto;">'; 

$SchuelerID = $_GET["SchuelerID"]; 

$Suchtext=(isset($_REQUEST["Suchtext"])?$_REQUEST["Suchtext"]:'');   

echo '<form action="" method="get">'.PHP_EOL;   
echo '<input type="hidden" name="SchuelerID" value="'.$SchuelerID.'">'; 
echo 'Suchtext: <input type="text" name="Suchtext" value="'.$Suchtext.'" onchange="this.form.submit()">';  
echo '<input type="submit" value="Suchen">'; 
echo '</form><br>'; 


echo '</div>'; 

$query = new Query();
$query->table_edit='schueler_satz'; 
$query->SchuelerID=$SchuelerID; 
$query->Suchtext=$Suchtext; 
$query->edit_link_open_newpage=false; 
$query->print_schueler_saetze(); 



include_once('foot_raw.php');

?>
