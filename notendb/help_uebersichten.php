<?php 
$PageTitle='Hilfe Übersichten';  
include_once('head.php');
?>

<p class="doc-header"><b>Übersichten Kapitel:</b> </p>

<div class="doc-toc" id="inhaltsverzeichnis"></div>

<div class="doc-body"> 
<h1 class="chapter-title chapter-title-h1" id="uebersichten">Übersichten</h1>      
	<h2 class="chapter-title chapter-title-h2" id="uebersichten_sammlungen">Übersicht Sammlungen</h2>  

        <p>Spalten: </p>
            <ul>
                <li>ID	</li>
                <li>Name</li>
                <li>Standorte</li>
                <li>Verlag</li>
                <li>Bemerkung</li>
                <li>Besonderheiten</li>
                <li>Vollständig erfasst</li>
            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li>Standort</li>
                <li>Unvollständig erfasst (Sammlungen, wo die Eigenschaft "Vollständig erfasst" nicht gesetzt ist) </li>
                <li>Suchtext (Suche in Sammlung Name, Sammlung Bemerkung, Verlag, Sammlung Besonderheiten) </li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_besonderheiten">Übersicht Besonderheiten</h2>  

        <p>Spalten: </p>
            <ul>
                <li>ID	</li>
                <li>Besonderheit </li>
                <li>Besonderheit Typ </li>

            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li>Besonderheit Typ</li>
                <li>Suchtext (Sucht in Besonderheit Name) (sucht nicht in Lookuptyp-Name!) </li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_schueler">Übersicht Schüler</h2>

        <p>Spalten: </p>
            <ul>
                <li>ID</li>
                <li>Name	</li>
                <li>Bemerkung	</li>
                <li>Instrumente	(Instrumente mit Schwierigkeitsgraden) </li>
                <li>Unterricht Wochentag</li>
                <li>Unterricht Tag Reihenfolge</li>
                <li>Unterricht Dauer</li>
                <li>Unterricht Gewichtung</li>
                <li>Geburtsdatum</li>
                <li>Verknüpfte Noten (Anzeige nur, falls Filter "Status Satz Verknüpfung" ausgewählt ist und Checkbox "Umkehrsuche" nicht ausgewählt ist)</li>
                <li>Uebung Tage (Anzahl der Übungs-Tage)  </li>
                <li>Uebung zuletzt (Datum der neuesten Übung) </li>        
            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li>Aktiv</li>
                <li>Status Satz Verknüpfung: Findet Schüler, denen Noten mit dem gewählten Status zugeordnet sind 
                <br> ... dazu: Umkehrsuche: Findet Schüler, denen kein Stück mit dem gewählten Status zugeordnet ist </li>
                <li>Übung Datum</li>
                <li>Unterricht Wochentag</li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungen">Übersicht Übungen (ALT)</h2>

        <p> Einschränkungen: Es werden nur die Übungen aktiver Schüler angezeigt. </p> 
                <p> Hinweis: Je nach Filtereinstellung werden verstärkte Zeilenrahmen angezeigt, 
                    die eine optische Gruppierung bieten (z.B. erscheint bei Filter nach Datum 
                    eine verstärkte Linie über der ersten Übung eines Schülers). 
                </p> 
        <p>Spalten: </p>
            <ul>
                <li>Schueler Name</li>
                <li>Übungstag Datum (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li>Schüler Reihenfolge </li>
                <li>Übung Reihenfolge (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li>Uebung Inhalt</li>
                <li>Noten (Sammlung / Musikstück / Satz Name)</li>
                <li>Noten Bemerkung (Inhalte aus Musikstück / Satz Bemerkung) </li>
                <li>Besonderheiten (mit Übung verknüpfte Besonderheiten)</li>
                <li>Übung Bemerkung</li>
                <li>Übung Dauer</li>
                <li>Uebung Typ</li>
                <li>Bewertung (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li>Aktion</li>

             
            </ul>  

        <p>Suche / Filter: </p>

            <ul>
                <li>Datum (Standard-Einstellung: Heutiges Datum). 
                    <br>Hinweis: über den Beschriftungslink kann das Datum geöffnet werden)
                    (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist)  </li>
                <li>Datum bis (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist) </li>
                <li>Schuljahr (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist) </li>
                <li>Schüler</li>
                <li>Übung Typ</li>
                <li>Bewertung</li>
                <li>Entwurf (Mögliche Auswahl: "Ja" oder "Nein". Standard-Einstellung: "Nein")</li>
                <li>Suchtext. Durchsucht werden folgende Felder: 
                        Übung Name, Übung Bemerkung, Übung Typ Name, Sammlung Name / Bemerkung, 
                        Musikstück Name / Bemerkung, Satz Name / Bemerkung
            </li>

            </ul> 

        <p>Link "Neu einfügen": 
            <br> Einfügen einer neuen Übung für den im Filter ausgewählten Schüler.
            <br> Falls im Filter ein Datum ausgewählt ist, wird dieses Datum als Vorgabe für die neue Übung übernommen. 
                </p>
	
	<h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungen2">Übersicht Übungen</h2>
        <p>Ausgabe auf Übungstag-Ebene (eine Zeile pro Übungstag), bei vorhandenen Übungen auf Übungs-Ebene (eine Zeile pro Übung) </p>  
        <p> Entspricht im Aufbau "<a href="#uebersichten_uebungen">Übersicht Übungen</a>" - Unterschiede: 
            <br> - Zusätzliche Spalte "Übungstag Bemerkung". 
            <br> - Übungsentwürfe können nicht angezeigt werden, Filter "Entwurf" nicht verfügbar. 
            <br> - Tabelle "Aktion", Bearbeiten-Link: Öffnet Übung, falls vorhanden. Öffnet Übungstag, falls keine Übung vorhanden. 
        </p>
        <!-- XXXX Inhalte aus "Übungen" übernehmen und anpassen  -->
	<h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungen_entwuerfe">Übersicht Übungsentwürfe</h2>
        <p>XXXX </p>

    <h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungstage">Übersicht Übungstage</h2>

        <p> Einschränkungen: Es werden werden nur aktive Schüler angezeigt. </p> 

        <p> Hinweis: Je nach Filtereinstellung werden verstärkte Zeilenrahmen angezeigt, die eine optische Gruppierung bieten </p>             

        <p>Spalten: </p>
        <ul>
        <li>Schüler Name</li>
        <li>Schüler Bemerkung</li>
        <li>Datum </li>
        <li>Wochentag</li>
        <li>Unterricht Reihenfolge</li>
        <li>Übungstag Bemerkung</li>
        <li>Übungstag Stunden 
            <br>(Unterricht Dauer (min) * Unterricht Gewichtung, bezogen auf das Datum ) -> Format hh:mm </li>
        <li>Debutat Stunden 
            <br>(Unterricht Dauer (min) * Unterricht Gewichtung, bezogen auf das Datum) / 45 </li>
        <li>Anzahl Übungen</li>
        <li>Übungen Stunden (Summe Übungen).
             <br>(Summe Übungszeiten (min) * Unterricht Gewichtung, bezogen auf das Datum ) -> Format hh:mm 
                <br> Zwei mögliche Definitionen:  
                <br> * Reale Übungsstunden (falls Übungen vorhanden sind) 
                <br> * Übungstag Stunden (Falls keine Übungen vorhanden sind). 
                    Übungstage bis zum aktuellen Tag, Feld "Berechnen" (Übungstag) muss gesetzt sein. 
                    Betrifft i.d.R. Übungstage, an denen KEIN Unterricht stattfunden hat (z.B. weil Schüler (un-) entschuldigt gefehlt hat) 
            
        </li>  
        <li>Abweichung Übungstag Stunden - Übungen Stunden</li>
        <li>Übungen Inhalte (nur echte Übungen, keine Übungsentwürfe)</li>
        <li>Ferientag (Ferien-Name, falls gegeben) </li>
        <li>Feiertag (Feiertag-Name, falls gegeben) </li>
        <li>Schuljahr</li>
        <li>Unterricht geplant</li>
        <li>Unterricht protokolliert</li>  
        <li>Berechnen (Übungsstunden für den Tag berechnen, auch dann wenn kein Unterricht stattgefunden hat) </li>          
        </ul>


        <!-- <p>(*) Erklärung zu "Stunden berechnet": Berechnung aus "Stunden Übung" 
            bzw (falls keine Übungen vorhanden sind) Schüler > "Unterricht Dauer". 
            Eine Berechnung erfolgt nur, wenn wenn der Kalendertag als "Protokolliert" gekennzeichnet ist.
        -->

        </p>

        <p>Suche / Filter: </p>
        
            <ul>
                <li>Datum (Standard-Einstellung: Heutiges Datum) (*)</li>
                <li>Datum bis 
                        <br> * bei Auswahl zusammen mit "Datum": Filterwirkung "Zeitraum von bis"
                        <br> * bei Auswahl ohne "Datum": Filterwirkung "Zeitraum bis"
                <li>Schüler</li>
                <li>Schuljahr</li>
                <li>Wochentag</li>
                <li>Geplant </li>
                <li>Protokolliert </li>
                <li>Berechnen</li>
                <li>Suchtext (Durchsucht werden "Schüler Bemerkung" und "Übungstag Bemerkung") </li>

            </ul> 

            <p>(*)  Hinweis: über den Beschriftungslink kann das Datum geöffnet werden</p> 

        <p>Link "Neu erfassen": 
            <br> Einfügen einer neuen Übung für den im Filter ausgewählten Schüler. Sollte ein Datum ausgewählt sein, wird dieses für die neue Übung übernommen. </p>
         
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_aufgaben">Übersicht Aufgaben</h2>

        <p> XXXX </p> 
                                
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_bewertungen">Übersicht Bewertungen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungstypen">Übersicht Übungstypen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_linktypen">Übersicht Linktypen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_status">Übersicht Status-Ausprägungen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul> 

    <h2 class="chapter-title chapter-title-h2" id="uebersichten_abfragetypen">Übersicht Abfrage-Typen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_abfragen">Übersicht Abfragen</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
                <li>Beschreibung</li>
                <li>Abfragetyp</li>
            </ul>  
            <p>Filter: Abfragetyp </p>
            
	<h2 class="chapter-title chapter-title-h2" id="uebersichten_verwendungszwecke">Übersicht Verwendungszwecke</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  

        <p>Zusatzspalten (Option "Berechnungen anzeigen" aktiviert) </p>
          <ul>       
                <li>Anzahl Sammlungen</li>
                <li>Anzahl Musikstücke</li>
                <li>Anzahl Sätze</li>
                <li>Summe Spieldauer </li>
            </ul>  
	
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_standorte">Übersicht Standorte</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>  


    <h2 class="chapter-title chapter-title-h2" id="uebersichten_verlage">Übersicht Verlage</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_besetzungen">Übersicht Besetzungen</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_gattungen">Übersicht Gattungen</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>

    <h2 class="chapter-title chapter-title-h2" id="uebersichten_epochen">Übersicht Epochen</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_epochen">Übersicht Material-Typen</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_komponisten">Übersicht Komponisten</h2>


        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Vorname</li>
                <li>Nachname</li>
                <li>Geburtsjahr</li>
                <li>Sterbejahr</li>
                <li>Bemerkung</li>
            </ul>
            
                        
       <p>Suche / Filter: </p>
        
            <ul>
                <li>Suchtext (Suche in Vorname, Nachname, Geburtsjahr, Sterbejahr)</li>
            </ul> 
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_schwierigkeitsgrade">Übersicht Schwierigkeitsgrade</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
                        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_instrumente">Übersicht Instrumente</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
                        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_erprobt">Übersicht Erprobt</h2>

        <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Name</li>
            </ul>
                        
        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_kalender">Übersicht Kalender</h2>
            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Datum</li>
                <li>Wochentag</li>
                <li>Kalenderwoche</li>
                <li>Unterrichtstag geplant (Nein=Leer, Ja = X) </li>
                <li>Unterrichtstag protokolliert (Nein=Leer, Ja = X) </li>
            </ul>  


    <h2 class="chapter-title chapter-title-h2" id="uebersichten_schuljahre">Übersicht Schuljahre</h2>

            <p>Spalten: </p>
            <ul>       
                <li>ID</li>
                <li>Bezeichnung</li>
                <li>Datum von</li>
                <li>Datum bis</li>
                <li>Ferien (Auflistung) </li>
                <li>Feiertage (Auflistung) </li>
            </ul>  


            <hr />            
<h1 class="chapter-title chapter-title-h1" id="uebersichten2">Auswertungen</h1>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_auswertung_uebungstage">Auswertung Übungstage</h2>

          <p>Filter: </p>
            <ul>
                <li>Schuljahr</li>
                <li>Schüler</li>
                <li>Schüler Wochentag (Unterricht Wochentag des Schülers)</li>
            </ul>

            <p>Spalten: </p>
            <ul>
                <li>Schuljahr</li>
                <li>Tage Plan (Anzahl geplante Übungstage)</li>
                <li>Stunden Plan (Anzahl geplante Übungstage  x Schüler Unterrichts-Dauer) </li>
                <li>Tage berechnet (Anzahl protokollierte Übungstage)</li>
                <li>Stunden berechnet	(Anzahl protokollierte Übungstage x Schüler Unterrichts-Dauer)  </li>
                <li>Stunden Übung (Summe Stunden aus Übungen) </li>

            </ul>


        <h2 class="chapter-title chapter-title-h2" id="uebersichten_auswertung_uebungstage_kalenderwoche">Auswertung Übungstage Kalenderwoche</h2>
            <p>XXXX </p>
          <!-- <p>Filter: </p>
            <ul>
                <li>Schuljahr</li>
                <li>Schüler</li>
                <li>Schüler Wochentag (Unterricht Wochentag des Schülers)</li>
            </ul>

            <p>Spalten: </p>
            <ul>
                <li>Schuljahr</li>
                <li>Tage Plan (Anzahl geplante Übungstage)</li>
                <li>Stunden Plan (Anzahl geplante Übungstage  x Schüler Unterrichts-Dauer) </li>
                <li>Tage berechnet (Anzahl protokollierte Übungstage)</li>
                <li>Stunden berechnet	(Anzahl protokollierte Übungstage x Schüler Unterrichts-Dauer)  </li>
                <li>Stunden Übung (Summe Stunden aus Übungen) </li>

            </ul> -->

            <hr />
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
    
 	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>

	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>


</div>

<script src="js_toc.js"></script>
    <link rel='stylesheet' type='text/css' href='style.css'/>

<?php 
include_once('foot.php');
?>

