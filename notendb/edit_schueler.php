
<?php 

include_once("classes/class.schueler.php");
include_once("classes/class.wochentage.php"); 
include_once("classes/class.htmlinfo.php");

$schueler = new Schueler();
$info= new HTML_Info(); 

$option=isset($_REQUEST["option"])?$_REQUEST["option"]:'edit';
$show_data=true; 

$SchuelerName=''; // separater Parameter (erforderlich wegen Anzeige Schüler-Name in Seitentitel)
$fehler_ID_fehlt=false; 
$Infotext= ''; 
$print_form_delete_confirm=false; 

switch($option) {
  case 'edit': // über "Bearbeiten"-Link
    if (empty($_GET["ID"])) {
        $fehler_ID_fehlt=true; 
        goto pagehead; 
    }
    $schueler->ID=$_GET["ID"];
    $show_data = $schueler->load_row();  
    $SchuelerName=$schueler->Name; 
    break; 

  case 'insert': 
    $schueler->insert_row('');
    $SchuelerName=$schueler->Name;     
    break; 
  
  case 'update': 
    // echo  'Geburtsdatum:'.$_POST["Geburtsdatum"]  ; // TEST 
    $Aktiv=(isset($_POST["Aktiv"])?1:0);       
    $schueler->ID = $_POST["ID"];    
    $schueler->update_row($_POST["Name"]
          , $_POST["Bemerkung"]
          , $Aktiv
          , $_POST["wochentag_nr"]
          , $_POST["Unterricht_Reihenfolge"]
          , $_POST["Unterricht_Dauer"]   
          , $_POST["Unterricht_Gewichtung"]   
          , $_POST["Geburtsdatum"]   
          , $_POST["Unterricht_Seit"]   
          );   
    $SchuelerName=$schueler->Name;                 
    break; 

  case 'delete_1': 
    $schueler->ID = $_REQUEST["ID"];  
    $schueler->load_row(); 
    $SchuelerName=$schueler->Name;  
    if(!$schueler->is_deletable()) {
      $Infotext=$schueler->infotext; 
      goto pagehead; 
    } else {
      $print_form_delete_confirm=true; 
      goto pagehead;       
    }      
    break;      
  
  case 'delete_2': 
    $schueler->ID = $_POST["ID"];  
    $schueler->delete(); 
    $Infotext=$schueler->infotext; 
    $SchuelerName='';      
    $show_data=false;     
    break;          

  case 'copy': 
    $ID_ref=$_REQUEST["ID"]; 
    $schueler->ID=$ID_ref; 
    $schueler->copy();   
    $schueler->load_row();  
    $SchuelerName=$schueler->Name;           
    $info->print_info_copy($schueler->Title, $ID_ref, $schueler->ID, 'edit_schueler'); 
    break;          

  default: 
    $show_data=false;     
}

pagehead: 
$PageTitle=$SchuelerName!=''?$SchuelerName.' | Schüler bearbeiten':'Schüler bearbeiten'; 

include_once('head.php');

$info->print_screen_header('Schüler bearbeiten'); 
$info->print_link_table2('schueler'); 
$info->print_link_overview('show_table4.php','ansicht=uebungen2&SchuelerID='.$schueler->ID.'&preset_date=false', 'Übersicht Übungen'); 
$info->print_link_overview('show_table4.php','ansicht=uebungen_entwuerfe&SchuelerID='.$schueler->ID, 'Übersicht Übungsentwürfe'); 
// $info->print_link_overview('show_table4.php','ansicht=uebungen2&SchuelerID='.$schueler->ID.'&preset_date=false', 'Übersicht Übungen + Übungstage'); 
$info->print_link_overview('show_table4.php','ansicht=uebungstage&SchuelerID='.$schueler->ID.'&preset_date=false', 'Übersicht Übungstage'); 
$info->print_link_overview('show_table4.php','ansicht=aufgaben&SchuelerID='.$schueler->ID, 'Übersicht Aufgaben'); 

if ($fehler_ID_fehlt) {
    $info->print_user_error('Es wurde kein Schüler ausgewählt!'); 
    goto pagefoot;
}

if($Infotext!='') {
  $info->print_warning($Infotext); 
}
if($print_form_delete_confirm) {
  $info->print_form_delete_confirm(basename(__FILE__), $schueler->Title, $schueler->ID, $schueler->Name); 
}

if(!$show_data) {goto pagefoot; }


echo '
<form action="edit_schueler.php" method="post">
<table class="form-edit"> 
  <tr>    
  <label>
  <td class="form-edit form-edit-col1">ID:</td>  
  <td class="form-edit form-edit-col2">'.$schueler->ID.'
      &nbsp; <label><input type="checkbox" name="Aktiv" '.($schueler->Aktiv==1?'checked':'').'>Aktiv</label> 
  </td>
  </label>
    </tr> 

  <tr>    
    <label>
    <td class="form-edit form-edit-col1">Name:</td>  
    <td class="form-edit form-edit-col2">
     <input type="text" name="Name" value="'.$schueler->Name.'" size="30" autofocus="autofocus" oninput="changeBackgroundColor(this)" required>
    </label> 
    '; 

echo '
    </td>

  </tr> 

  <tr>    
    <label>
    <td class="form-edit form-edit-col1">Unterricht:</td>  
    <td class="form-edit form-edit-col2">';  

    $wochentage = new Wochentage(); 
    $wochentage->print_select($schueler->Unterricht_Wochentag); 

    echo '<label><b>Reihenfolge: </b> 
          <input type="text" name="Unterricht_Reihenfolge" value="'.$schueler->Unterricht_Reihenfolge.'" size="3" oninput="changeBackgroundColor(this)">
          </label>

          <label><b>Dauer (min): </b> 
          <input type="text" name="Unterricht_Dauer" value="'.$schueler->Unterricht_Dauer.'" size="3" oninput="changeBackgroundColor(this)" readonly>
          </label>          
          <label><b>Gewichtung: </b> 
          <input type="text" name="Unterricht_Gewichtung" value="'.$schueler->Unterricht_Gewichtung.'" size="3" oninput="changeBackgroundColor(this)" readonly>
          </label>          
    
          <label><b>Geburtsdatum: </b> 
          <input type="date" name="Geburtsdatum" value="'.$schueler->Geburtsdatum.'" size="5" oninput="changeBackgroundColor(this)">
          </label>          

          <label><b>Unterricht seit: </b> 
          <input type="date" name="Unterricht_Seit" value="'.$schueler->Unterricht_Seit.'" size="5" oninput="changeBackgroundColor(this)">
          </label>          


    </td>    
    </label>
  </tr> 

  <tr>    
    <label>
    <td class="form-edit form-edit-col1">Bemerkung:</td>  
    <td class="form-edit form-edit-col2">

    <textarea name="Bemerkung" rows=2 cols=120 oninput="changeBackgroundColor(this)">'.htmlentities($schueler->Bemerkung).'</textarea> 

    </td>    
    </label>
  </tr> 

  <tr> 
    <td class="form-edit form-edit-col1"></td> 
    <td class="form-edit form-edit-col2"><input class="btnSave" type="submit" name="senden" value="Speichern">
    </td>
  </tr> 

  <input type="hidden" name="option" value="update">     
  <input type="hidden" name="title" value="Schüler">    
  <input type="hidden" name="ID" value="' . $schueler->ID. '">

</form>

';
?> 

<tr> 
  <td class="form-edit form-edit-col1"> Daten erfassen / ansehen: <br /> 

  <input type="radio" id="opt_Uebung2" name="target_form" value="Uebungen2" onclick="changeIframeSrc('subform1', 'edit_schueler_uebungen2.php?SchuelerID=<?php echo $schueler->ID; ?>');" checked>
  <label for="opt_Uebung2">Übungen</label><br>

  <input type="radio" id="opt_Uebung_Entwurf" name="target_form" value="UebungenEntwurf" onclick="changeIframeSrc('subform1', 'edit_schueler_uebungen.php?SchuelerID=<?php echo $schueler->ID; ?>&Entwurf=1');">
  <label for="opt_Uebung_Entwurf">Übungsentwürfe</label><br>


  <input type="radio" id="opt_Uebungstage" name="target_form" value="Uebungenstage" onclick="changeIframeSrc('subform1', 'edit_schueler_uebungstage.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Uebungstage">Übungstage</label><br>


  <input type="radio" id="opt_Schwierigkeitsgrad" name="target_form" value="Schwierigkeitsgrad" onclick="changeIframeSrc('subform1', 'edit_schueler_schwierigkeitsgrade.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Schwierigkeitsgrad">Instrumente, Schwierigkeitsgrade</label><br>

  <input type="radio" id="opt_Lookups" name="target_form" value="Lookups" onclick="changeIframeSrc('subform1', 'edit_schueler_lookups.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Lookups">Besonderheiten</label><br>  

  <input type="radio" id="opt_Saetze" name="target_form" value="Saetze" onclick="changeIframeSrc('subform1', 'edit_schueler_saetze.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Saetze">Verknüpfte Noten</label><br>

  <input type="radio" id="opt_Aufgaben" name="target_form" value="Aufgaben" onclick="changeIframeSrc('subform1', 'edit_schueler_aufgaben.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Aufgaben">Aufgaben</label><br>    

  <input type="radio" id="opt_Unterrichtinfo" name="target_form" value="Unterrichtinfo" onclick="changeIframeSrc('subform1', 'edit_schueler_unterrichtinfos.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Unterrichtinfo">Unterricht Info</label><br>      

<p> 
<a href="edit_uebung.php?SchuelerID=<?php echo $schueler->ID; ?>&option=insert" target="_blank" class="form-link form-link-switch">Übung hinzufügen</a>

<a href="edit_schueler_kalender.php?SchuelerID=<?php echo $schueler->ID; ?>&option=insert" target="_blank" class="form-link form-link-switch">Übungstag hinzufügen</a>
</p>

<p>Übersichten:<br /> 
  
<!-- Auswertung 1: Übungen Typ/Jahr/Monat/ -->

  <input type="radio" id="opt_Auswertung4" name="target_form" value="Uebungen" onclick="changeIframeSrc('subform1', 'edit_schueler_auswertung.php?AuswertungNr=4&SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Auswertung4">Auswertung Übungen / Bewertung</label><br>

  <input type="radio" id="opt_Auswertung1" name="target_form" value="Uebungen" onclick="changeIframeSrc('subform1', 'edit_schueler_auswertung.php?AuswertungNr=1&SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Auswertung1">Auswertung Übungen / Typ</label><br>

<!-- Auswertung 2: Übungen Besonderheit/Jahr/Monat/ -->
  <input type="radio" id="opt_Auswertung2" name="target_form" value="Uebungen" onclick="changeIframeSrc('subform1', 'edit_schueler_auswertung.php?AuswertungNr=2&SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Auswertung2">Auswertung Übungen / Besonderheit</label><br>

<!-- Auswertung 3: Übungen Satz/Jahr/Monat/ -->
  <input type="radio" id="opt_Auswertung3" name="target_form" value="Uebungen" onclick="changeIframeSrc('subform1', 'edit_schueler_auswertung.php?AuswertungNr=3&SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Auswertung3">Auswertung Übungen / Noten</label><br>  

<!-- Auswertung 5: Schuljahr Übungstage  -->
  <input type="radio" id="opt_Auswertung5" name="target_form" value="Uebungen" onclick="changeIframeSrc('subform1', 'edit_schueler_auswertung_uebungstage.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Auswertung5">Auswertung Unterrichtszeit</label><br>    

  <input type="radio" id="opt_Saetze_Lookups" name="target_form" value="Saetze_Lookups" onclick="changeIframeSrc('subform1', 'edit_schueler_saetze_lookups.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Saetze_Lookups">Verknüpfte Noten + Besonderheiten</label><br>

  <input type="radio" id="opt_Lookups" name="target_form" value="Lookups" onclick="changeIframeSrc('subform1', 'edit_schueler_lookups_noten.php?SchuelerID=<?php echo $schueler->ID; ?>');">
  <label for="opt_Lookups">Besonderheiten aus verknüpften Noten</label><br>

  </p>

  </td> 
  <td class="form-edit form-edit-col2">
    <iframe src="edit_schueler_uebungen2.php?SchuelerID=<?php echo $schueler->ID; ?>&source=iframe" height="300" id="subform1" name="Info" class="form-iframe-var2"></iframe>
  </td>
</tr> 
<?php 
echo '
  <tr> 
    <td class="form-edit form-edit-col1"></td> 
    <td class="form-edit form-edit-col2"><br>
    '; 
    $info->print_form_inline('delete_1',$schueler->ID,$schueler->Title, 'löschen'); 
    $info->print_form_inline('copy',$schueler->ID,$schueler->Title, 'kopieren');   
    $info->print_link_overview('edit_schueler_x_zuordnung_noten.php','ID='.$schueler->ID, 'Notenmaterial Schnellzuordnung'); 
    $info->print_link_overview('edit_schueler_x_updates.php','SchuelerID='.$schueler->ID, 'Sammel-Updates'); 
  
    // echo '<a href=edit_sammlung_x_updates.php?SammlungID='.$sammlung->ID.' target="_blank" class="form-link">Sammel-Updates</a> ';  


    echo '     
    </td>
  </tr> 
</table>  '
; 

pagefoot: 

include_once('foot.php');

?>
