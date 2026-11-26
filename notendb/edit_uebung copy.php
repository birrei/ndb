
<?php 
include_once("classes/class.htmlinfo.php");
include_once("classes/class.uebung.php");
include_once("classes/class.kalendertag.php");
include_once("classes/class.uebungtyp.php");
include_once("classes/class.schueler.php");
include_once("classes/class.bewertung.php");

$Entwurf=(isset($_POST["Entwurf"])?1:0); 
$PageTitle=$Entwurf==0?'Übung':'Übung Entwurf';
include_once('head.php');


$option=isset($_REQUEST["option"])?$_REQUEST["option"]:'edit';
$show_data=true; 


$uebung = new Uebung(); 
$info= new HTML_Info(); 


switch($option) {
  
  case 'edit': // über "Bearbeiten"-Link    
    $uebung->ID=$_REQUEST["ID"];
    $show_data = $uebung->load_row();
    $Entwurf = $uebung->Entwurf;    


    break; 

  case 'insert':

    $SchuelerID=isset($_REQUEST["SchuelerID"])?$_REQUEST["SchuelerID"]:'';

    if(empty($_REQUEST["SchuelerID"])) {
      // ggf. aus "Übersicht Übungen", falls Schüler-Filter nicht gesetzt 
      $info->print_user_error('Es wurde kein Schüler ausgewählt!');
      $show_data=false; 
      goto pagefoot;  
    }

    $Datum=isset($_REQUEST["Datum"])?$_REQUEST["Datum"]:'';    
    $uebung->insert_row($SchuelerID, $Datum); 
    $show_data = $uebung->load_row();  
    $Datum = $uebung->Datum;   
    $Entwurf = $uebung->Entwurf;        

    break; 

  case 'update':  

    $uebung->ID =$_REQUEST["ID"]; 

    if($Entwurf==0) {

      $uebung->load_row(); // bereits gespeicherte Werte zum Vergleich holen 
      $Datum_gespeichert = $uebung->Datum; 
      $Datum = $_REQUEST["Datum"]; 

      if(empty($Datum)) { 
        $info->print_user_error('Das Datum darf nicht leer sein!'); 
        $Datum = $Datum_gespeichert;
        // goto exec_update; 
      } 
    
      if(!empty($Datum)) { 

        $Datum_Date = new Datetime($Datum); 
        $Datum_DE = $Datum_Date->format('d.m.Y');   

        $kalender = new SchuelerKalender(); 
        $kalender -> SchuelerID = $_REQUEST["SchuelerID"]; 

        if (!$kalender->date_exists($Datum) ) {
          $info->print_user_error('Das Datum "'.$Datum_DE.'" ist kein gültiger Übungstag für den Schüler. 
                                        Das Datum wird auf den zuvor gespeicherten Wert zurückgesetzt.');            
          $Datum = $Datum_gespeichert;  
        }
      }

      $uebung->update_row(
        $_REQUEST["SchuelerID"],
        $Datum, 
        $_REQUEST["Name"], 
        $_REQUEST["Bemerkung"], 
        $_REQUEST["UebungtypID"], 
        $_REQUEST["Anzahl"], 
        $_REQUEST["SatzID"], 
        $_REQUEST["Reihenfolge"], 
        $_REQUEST["BewertungID"],
        $Entwurf
      ); 
      $show_data = $uebung->load_row(); 
      $Entwurf = $uebung->Entwurf;    

    } elseif ($Entwurf==1) {

      $uebung->update_row_entwurf(
        $_REQUEST["SchuelerID"],
        $_REQUEST["Name"], 
        $_REQUEST["Bemerkung"], 
        $_REQUEST["UebungtypID"], 
        $_REQUEST["Anzahl"], 
        $_REQUEST["SatzID"], 
        $Entwurf
      ); 
      $show_data = $uebung->load_row(); 
      $Entwurf = $uebung->Entwurf;    

    }
    break; 


  case 'update_uebung_default': 
    // aktuelle Übung als Übung "ohne Doku" festlegen 
    // bei Entwürfen nicht möglich  


    $uebung->ID =$_REQUEST["ID"]; 
    $uebung->load_row(); 
    $Entwurf = $uebung->Entwurf; 

    if($Entwurf) {
       $info->print_user_error('Entwürfe können nicht ohne Doku gespeichert werden!'); 
       break; 
    }

    // echo 'TEST'; 

    $Name='(ohne Dokumentation)'; 
    $Bemerkung = ''; 
    $UebungtypID = ''; 
    $SatzID = ''; 
    $BewertungID = ''; 
    $Anzahl=0; 
    $Reihenfolge=0; 
    

    $uebung->update_row(
      $uebung->SchuelerID,
      $uebung->Datum, 
      $Name, 
      $Bemerkung, 
      $UebungtypID, 
      $Anzahl, 
      $SatzID, 
      $Reihenfolge, 
      $BewertungID,
      $Entwurf
    ); 

    $uebung->load_row(); 
    
    break; 


  case 'delete_1':        
    $uebung->ID = $_POST["ID"];  
    $uebung->load_row(); 
    if($uebung->is_deletable()) {
      $info->print_form_delete_confirm(basename(__FILE__), $uebung->Title, $uebung->ID, $uebung->Name);   
    }     
    break; 

  case 'delete_2':    
    $uebung->ID=$_REQUEST["ID"]; 
    $uebung->delete(); 
    $show_data=false; 
    break; 

  case 'copy': 
    unset($_GET); 
    $uebung = new Uebung();          
    $uebung->ID=$_REQUEST["ID"]; 
    $uebung->copy();   
    $uebung->load_row();   
    $Entwurf = $uebung->Entwurf;        
    break; 
}

if (!$show_data) {goto pagefoot;}

$info->print_screen_header($PageTitle.' bearbeiten'); 

$info->print_form_inline('delete_1',$uebung->ID,$uebung->Title, 'löschen'); 
$info->print_form_inline('copy',$uebung->ID,$uebung->Title, 'kopieren'); 
$info->print_form_inline('update_uebung_default',$uebung->ID,$uebung->Title, 'ohne Doku definieren'); 


echo '<form action="edit_uebung.php" method="post">
  <table class="form-edit" width="100%"> 
  <tr>
    <td class="form-edit form-edit-col1">ID:</td>  
    <td class="form-edit form-edit-col2">'.$uebung->ID.' 
        &nbsp; <label><input type="checkbox" name="Entwurf" '.($Entwurf==1?'checked':'').' onchange="this.form.submit()" > Entwurf </label> 

    <br><br></td>
  </tr> '; 
  
echo '
  <tr>    
  <td class="form-edit form-edit-col1">Schüler Name:</td>  
  <td class="form-edit form-edit-col2"><b>'; 
    echo $uebung->SchuelerName; 
    echo '</b> &nbsp; &nbsp; '; 
    $info->print_link_edit('schueler', $uebung->SchuelerID);

echo '
   </td>
    </tr> '; 

if ($Entwurf==0) {
  echo '<tr>    
      <label>
      <td class="form-edit form-edit-col1"><br>Datum:</td>   
      <td class="form-edit form-edit-col2">
          <br><input type="date" name="Datum" value="'.$uebung->Datum.'" oninput="changeBackgroundColor(this)" requested> 
          <a href="edit_schueler_kalender.php?SchuelerID='.$uebung->SchuelerID.'&Datum='.$uebung->Datum.'" target="_blank" class="form-link">Übungstag öffnen</a>     
          <a href="edit_kalender.php?Datum='.$uebung->Datum.'" target="_blank" class="form-link">Kalenderdatum öffnen</a> 
          </td>
      </label>    
    </tr> '; 
}

if ($Entwurf==0) {
  echo '
    <tr>    
      <label>
      <td class="form-edit form-edit-col1">Übung Reihenfolge:</td>  
      <td class="form-edit form-edit-col2">
      <input type="number" name="Reihenfolge" value="'.$uebung->Reihenfolge.'" oninput="changeBackgroundColor(this)"> 
        <i> (Reihenfolge innerhalb Schüler / Datum) </i> 
      </td>
      </label>
    </tr>     
  '; 
}

echo '
  <tr>    
    <label>
    <td class="form-edit form-edit-col1">Übung Inhalt:</td>  
    <td class="form-edit form-edit-col2"><input type="text" name="Name" value="'.htmlentities($uebung->Name ?? '').'" size="100" autofocus="autofocus" oninput="changeBackgroundColor(this)"></td>
    </label>
  </tr>     

'; 

echo '
  <tr>    
  <label>  
  <td class="form-edit form-edit-col1">Uebung Typ:</td>  
  <td class="form-edit form-edit-col2">  
        ';  
        $typ=new UebungTyp(); 
        $typ->print_select($uebung->UebungtypID); 

echo ' </label>  
      '; 
      $info->print_link_edit($typ->table_name, $uebung->UebungtypID,$typ->Title, true); 
      $info->print_link_table2('uebungstypen',true); 
echo '</td>
    </tr>'; 


echo '
  <tr>    
    <td class="form-edit form-edit-col1">Anzahl: </td>  
      <td class="form-edit form-edit-col2"><input type="number" name="Anzahl" value="'.$uebung->Anzahl.'" oninput="changeBackgroundColor(this)"> 
      </td>
  </tr>  
  '; 

echo '
  <tr>    
    <label>  
    <td class="form-edit form-edit-col1">Satz:</td>  
    <td class="form-edit form-edit-col2">  '; 
    
        $schueler = new Schueler(); 
        $schueler->ID = $uebung->SchuelerID; 
        $schueler->print_select_saetze($uebung->SatzID); 
        echo ' </label> ';             
        $info->print_link_edit('satz',$uebung->SatzID,true);   

echo '</td>
      </tr>'; 


if ($Entwurf==0) {
            
    echo '
      <tr>    
      <label>  
      <td class="form-edit form-edit-col1">Bewertung:</td>  
      <td class="form-edit form-edit-col2">  
            ';  
            $bewertung=new Bewertung(); 
            $bewertung->print_select($uebung->BewertungID); 

    echo ' </label>  
          '; 
          $info->print_link_edit($bewertung->table_name, $uebung->BewertungID,$bewertung->Title, true); 
          $info->print_link_table2('bewertungen'); 

    echo '</td>
        </tr>'; 
}
    
      ?>
  <tr>    
    <label>
    <td class="form-edit form-edit-col1">Bemerkung:</td>  
    <td class="form-edit form-edit-col2">
      <textarea name="Bemerkung" rows=2 cols=100 oninput="changeBackgroundColor(this)"><?php echo htmlentities($uebung->Bemerkung ?? '') ;?></textarea> 
    </td>
    </label>
  </tr>    

  <tr> 
    <td class="form-edit form-edit-col1"></td> 
    <td class="form-edit form-edit-col2">
      <input class="btnSave" type="submit" name="senden" value="Speichern">  

      <button type="submit" name="aktion" value="update_uebung_default">als Übung ohne Doku speichern</button>


    </td>
  </tr> 

  <tr> 
    <td class="form-edit form-edit-col1">
        <a href="edit_uebung_lookups.php?UebungID=<?php echo $uebung->ID; ?>" target="Info">Besonderheiten:</a>
      </td>  
    <td class="form-edit form-edit-col2">
    <iframe src="edit_uebung_lookups.php?UebungID=<?php echo $uebung->ID; ?>&source=iframe" height="200" id="subform1" name="Info" class="form-iframe-var2"></iframe>
  </td>
  </tr> 

  <input type="hidden" name="option" value="update">
  <input type="hidden" name="ID" value="<?php echo $uebung->ID; ?>">
  <input type="hidden" name="SchuelerID" value="<?php echo $uebung->SchuelerID; ?>">  
  <input type="hidden" name="SchuelerName" value="<?php echo $uebung->SchuelerName; ?>">  
        
<?php 

if ($Entwurf==1) {
    echo '  <input type="hidden" name="Datum" value="">'; 
    echo '  <input type="hidden" name="BewertungID" value="">'; 
    echo '  <input type="hidden" name="Reihenfolge" value="">'; 
}

?>

  </form>

  </table> 

<?php 

pagefoot: 

include_once('foot.php');


?>
