<?php 
// hier nur noch "Übungsentwürfe", "Übungen" siehe edit_schueler_uebungen2.php.  
include_once('head_raw.php');
include_once("classes/class.schueler.php");

echo '<div style="display: grid; grid-template-columns: auto auto;">'; 

$schueler=new Schueler();
$schueler->ID=$_GET["SchuelerID"]; 
$schueler->print_table_uebungen_entwuerfe(); 

echo '</div>'; 
    
include_once('foot_raw.php');

?>
