<?php 
include_once('classes/class.schueler.php');
include_once("classes/class.htmlinfo.php"); 
include_once("classes/class.unterrichtinfo.php"); 

$option=$_REQUEST["option"]; 

$html= new HTML_Info(); 
$unterrichtinfo=new Unterrichtsinfo(); 
$Fehlerinfo=''; 

// $ID=null; 
// $SatzID=null;
// $SchuelerID=null; 
// $StatusID=''; 
// $Datum_bis=null; 
// $Datum_bis=null; 
// $Bemerkung=''; 


switch($option) {

  case 'edit': 
    $unterrichtinfo->ID =  $_REQUEST["ID"]; 
    $unterrichtinfo->load_row(); 
    break; 

  case 'insert': 
    $SchuelerID=$_REQUEST["SchuelerID"]; 
    $unterrichtinfo->insert_row($SchuelerID); 
    $unterrichtinfo->load_row(); 
    break;     

  case 'update':  
    $unterrichtinfo->ID =  $_REQUEST["ID"]; 
    $SchuelerID= $_POST["SchuelerID"];    
    $Unterricht_Dauer= $_POST["Unterricht_Dauer"];        
    $Unterricht_Gewichtung= $_POST["Unterricht_Gewichtung"];         
    $Datum_von= $_POST["Datum_von"];     
    $Datum_bis= $_POST["Datum_bis"];     
    $unterrichtinfo->update_row($SchuelerID, $Unterricht_Dauer, $Unterricht_Gewichtung, $Datum_von, $Datum_bis );  
    header('Location: edit_schueler_unterrichtinfos.php?SchuelerID='.$SchuelerID);
    exit;

    break;


  case "delete_1": 
    $unterrichtinfo->ID =  $_REQUEST["ID"]; 
    $unterrichtinfo->load_row(); 
    if($unterrichtinfo->is_deletable()) {
      $html->print_form_delete_confirm(basename(__FILE__), 'Verknüpfung', $unterrichtinfo->ID, '');   
    } else {
      $Fehlerinfo= $unterrichtinfo->Fehlerinfo; 
    }  
    
    break; 

  case 'delete_2': // after confirm 
    $unterrichtinfo->ID =  $_REQUEST["ID"]; 
    $unterrichtinfo->load_row(); 
    $unterrichtinfo->delete(); 
    header('Location: edit_schueler_unterrichtinfos.php?SchuelerID='.$unterrichtinfo->SchuelerID);
    exit;

    break;



}

include_once('head_raw.php');

if($Fehlerinfo!='') {
  $html->print_user_error($Fehlerinfo); 
}

?> 

<form action="" method="post">
<table class="eingabe2">

<tr>
  <td class="eingabe2 eingabe2_1">ID:</td>
  <td class="eingabe2 eingabe2_2"><?php echo $unterrichtinfo->ID ; ?></td>  
  <td class="eingabe2 eingabe2_3"></td>    
</tr>

<tr>
  <td class="eingabe2 eingabe2_1">Unterricht Dauer:</td>
  <td class="eingabe2 eingabe2_2">
    <input type="text" name="Unterricht_Dauer" value="<?php echo $unterrichtinfo->Unterricht_Dauer ; ?>" size="10" oninput="changeBackgroundColor(this)">
  </td>  
  <td class="eingabe2 eingabe2_3"></td>    
</tr>

<tr>
  <td class="eingabe2 eingabe2_1">Unterricht Gewichtung:</td>
  <td class="eingabe2 eingabe2_2">
    <input type="text" name="Unterricht_Gewichtung" value="<?php echo $unterrichtinfo->Unterricht_Gewichtung ; ?>" size="10" oninput="changeBackgroundColor(this)">
  </td>  
  <td class="eingabe2 eingabe2_3"></td>    
</tr>

<tr>    
  <td class="eingabe2 eingabe2_1">Datum von: </td>  
  <td class="eingabe2 eingabe2_2"> <input type="date" name="Datum_von" value="<?php echo $unterrichtinfo->Datum_von; ?>" oninput="changeBackgroundColor(this)"></td>
  <td class="eingabe2 eingabe2_3"></td>  
</tr> 

<tr>    
  <td class="eingabe2 eingabe2_1">Datum bis: </td>    
  <td class="eingabe2 eingabe2_2"> <input type="date" name="Datum_bis" value="<?php echo  $unterrichtinfo->Datum_bis; ?>" oninput="changeBackgroundColor(this)"></td>
  <td class="eingabe2 eingabe2_3"></td>  
</tr> 

<tr>
  <td class="eingabe2 eingabe2_1"> 
  </td>
  <td class="eingabe2 eingabe2_2"><input class="btnSave" type="submit" value="Speichern"></td>  
  <td class="eingabe2 eingabe2_3"></td>    
</tr>


<input type="hidden" name="ID" value="<?php echo $unterrichtinfo->ID; ?>">  
 <input type="hidden" name="SchuelerID" value="<?php echo $unterrichtinfo->SchuelerID; ?>">  
 <input type="hidden" name="option" value="update">

</form>

<tr>    
  <td class="eingabe2 eingabe2_1"></td>    
  <td class="eingabe2 eingabe2_2">
      <form action="#" method="post">
      <input type="hidden" name="ID" value="<?php echo $unterrichtinfo->ID; ?>">
      <input type="hidden" name="option" value="delete_1">      
      <input type="submit" name="senden" value="Löschen">             
      </form>
  </td>
  <td class="eingabe2 eingabe2_3"></td>  
</tr> 

</table>


<?php 

include_once('foot_raw.php');

?>
