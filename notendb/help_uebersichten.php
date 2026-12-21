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
                <li class="doc-list">ID	</li>
                <li class="doc-list">Name</li>
                <li class="doc-list">Standorte</li>
                <li class="doc-list">Verlag</li>
                <li class="doc-list">Bemerkung</li>
                <li class="doc-list">Besonderheiten</li>
                <li class="doc-list">Vollständig erfasst</li>
            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li class="doc-list">Standort</li>
                <li class="doc-list">Unvollständig erfasst (Sammlungen, wo die Eigenschaft "Vollständig erfasst" nicht gesetzt ist) </li>
                <li class="doc-list">Suchtext (Suche in Sammlung Name, Sammlung Bemerkung, Verlag, Sammlung Besonderheiten) </li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_besonderheiten">Übersicht Besonderheiten</h2>  

        <p>Spalten: </p>
            <ul>
                <li class="doc-list">ID	</li>
                <li class="doc-list">Besonderheit </li>
                <li class="doc-list">Besonderheit Typ </li>

            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li class="doc-list">Besonderheit Typ</li>
                <li class="doc-list">Suchtext (Sucht in Besonderheit Name) (sucht nicht in Lookuptyp-Name!) </li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_schueler">Übersicht Schüler</h2>

        <p>Spalten: </p>
            <ul>
                <li class="doc-list">ID</li>
                <li class="doc-list">Name	</li>
                <li class="doc-list">Bemerkung	</li>
                <li class="doc-list">Instrumente	(Instrumente mit Schwierigkeitsgraden) </li>
                <li class="doc-list">Unterricht Wochentag</li>
                <li class="doc-list">Unterricht Tag Reihenfolge</li>
                <li class="doc-list">Unterricht Dauer</li>
                <li class="doc-list">Unterricht Gewichtung</li>
                <li class="doc-list">Geburtsdatum</li>
                <li class="doc-list">Verknüpfte Noten (Anzeige nur, falls Filter "Status Satz Verknüpfung" ausgewählt ist und Checkbox "Umkehrsuche" nicht ausgewählt ist)</li>
                <li class="doc-list">Uebung Tage (Anzahl der Übungs-Tage)  </li>
                <li class="doc-list">Uebung zuletzt (Datum der neuesten Übung) </li>        
            </ul>  

        <p>Suche / Filter: </p>
        
            <ul>
                <li class="doc-list">Aktiv</li>
                <li class="doc-list">Status Satz Verknüpfung: Findet Schüler, denen Noten mit dem gewählten Status zugeordnet sind 
                <br> ... dazu: Umkehrsuche: Findet Schüler, denen kein Stück mit dem gewählten Status zugeordnet ist </li>
                <li class="doc-list">Übung Datum</li>
                <li class="doc-list">Unterricht Wochentag</li>
            </ul> 

	<h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungen">Übersicht Übungen (ALT)</h2>

        <p> Einschränkungen: Es werden nur die Übungen aktiver Schüler angezeigt. </p> 
                <p> Hinweis: Je nach Filtereinstellung werden verstärkte Zeilenrahmen angezeigt, 
                    die eine optische Gruppierung bieten (z.B. erscheint bei Filter nach Datum 
                    eine verstärkte Linie über der ersten Übung eines Schülers). 
                </p> 
        <p>Spalten: </p>
            <ul>
                <li class="doc-list">Schueler Name</li>
                <li class="doc-list">Übungstag Datum (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li class="doc-list">Schüler Reihenfolge </li>
                <li class="doc-list">Übung Reihenfolge (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li class="doc-list">Uebung Inhalt</li>
                <li class="doc-list">Noten (Sammlung / Musikstück / Satz Name)</li>
                <li class="doc-list">Noten Bemerkung (Inhalte aus Musikstück / Satz Bemerkung) </li>
                <li class="doc-list">Besonderheiten (mit Übung verknüpfte Besonderheiten)</li>
                <li class="doc-list">Übung Bemerkung</li>
                <li class="doc-list">Übung Dauer</li>
                <li class="doc-list">Uebung Typ</li>
                <li class="doc-list">Bewertung (bei Filter "Entwurf" = "ja" nicht sichtbar) </li>
                <li class="doc-list">Aktion</li>

             
            </ul>  

        <p>Suche / Filter: </p>

            <ul>
                <li class="doc-list">Datum (Standard-Einstellung: Heutiges Datum). 
                    <br>Hinweis: über den Beschriftungslink kann das Datum geöffnet werden)
                    (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist)  </li>
                <li class="doc-list">Datum bis (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist) </li>
                <li class="doc-list">Schuljahr (ohne Wirkung, falls "Entwurf" = "ja" ausgewählt ist) </li>
                <li class="doc-list">Schüler</li>
                <li class="doc-list">Übung Typ</li>
                <li class="doc-list">Bewertung</li>
                <li class="doc-list">Entwurf (Mögliche Auswahl: "Ja" oder "Nein". Standard-Einstellung: "Nein")</li>
                <li class="doc-list">Suchtext. Durchsucht werden folgende Felder: 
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
        <li class="doc-list">Schüler Name</li>
        <li class="doc-list">Schüler Bemerkung</li>
        <li class="doc-list">Datum </li>
        <li class="doc-list">Wochentag</li>
        <li class="doc-list">Unterricht Reihenfolge</li>
        <li class="doc-list">Übungstag Bemerkung</li>
        <li class="doc-list">Übungstag Stunden 
            <br>(Schüler Unterricht Dauer (min) * Schüler Unterricht Gewichtung, bezogen auf das Datum ), Format hh:mm </li>
        <li class="doc-list">Debutat Stunden 
            <br>(Schüler Unterricht Dauer (min) * Schüler Unterricht Gewichtung, bezogen auf das Datum) / 45 </li>
        <li class="doc-list">Anzahl Übungen</li>
        <li class="doc-list">Übungen Stunden (Summe Übungen).
             <br>(Summe Übungszeiten (min) * Schüler Unterricht Gewichtung, bezogen auf das Datum ) 
                <br> Zwei mögliche Definitionen:  
                <ul>
                    <li>Reale Übungsstunden (falls Übungen vorhanden sind)</li>
                    <li>Übungstag Stunden (Falls keine Übungen vorhanden sind). 
                        Definition gilt für Übungstage bis zum aktuellen Tag, für die Feld 
                        <a href="help_erfassung.php#erfassung_uebungstag_uebungen_anrechnen">Anrechnen</a> gesetzt ist. 
                        <!-- DB: Feld "schueler_kalender.Berechnen"  -->
                    </li>
                </ul>
       
            
        </li>  
        <li class="doc-list">Abweichung Übungstag Stunden - Übungen Stunden</li>
        <li class="doc-list">Übungen Inhalte (nur echte Übungen, keine Übungsentwürfe)</li>
        <li class="doc-list">Ferientag (Ferien-Name, falls gegeben) </li>
        <li class="doc-list">Feiertag (Feiertag-Name, falls gegeben) </li>
        <li class="doc-list">Schuljahr</li>
        <li class="doc-list">Unterricht geplant</li>
        <li class="doc-list">Unterricht protokolliert</li>  
        <li class="doc-list">Berechnen (Übungsstunden für den Tag berechnen, auch dann wenn kein Unterricht stattgefunden hat) </li>          
        </ul>


        <!-- <p>(*) Erklärung zu "Stunden berechnet": Berechnung aus "Stunden Übung" 
            bzw (falls keine Übungen vorhanden sind) Schüler > "Unterricht Dauer". 
            Eine Berechnung erfolgt nur, wenn wenn der Kalendertag als "Protokolliert" gekennzeichnet ist.
        -->

        </p>

        <p>Suche / Filter: </p>
        
            <ul>
                <li class="doc-list">Datum (Standard-Einstellung: Heutiges Datum) (*)</li>
                <li class="doc-list">Datum bis 
                        <br> * bei Auswahl zusammen mit "Datum": Filterwirkung "Zeitraum von bis"
                        <br> * bei Auswahl ohne "Datum": Filterwirkung "Zeitraum bis"
                <li class="doc-list">Schüler</li>
                <li class="doc-list">Schuljahr</li>
                <li class="doc-list">Wochentag</li>
                <li class="doc-list">Geplant </li>
                <li class="doc-list">Protokolliert </li>
                <li class="doc-list">Berechnen</li>
                <li class="doc-list">Suchtext (Durchsucht werden "Schüler Bemerkung" und "Übungstag Bemerkung") </li>

            </ul> 

            <p>(*)  Hinweis: über den Beschriftungslink kann das Datum geöffnet werden</p> 

        <p>Link "Neu erfassen": 
            <br> Einfügen einer neuen Übung für den im Filter ausgewählten Schüler. Sollte ein Datum ausgewählt sein, wird dieses für die neue Übung übernommen. </p>
         
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_aufgaben">Übersicht Aufgaben</h2>

        <p> XXXX </p> 
                                
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_bewertungen">Übersicht Bewertungen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_uebungstypen">Übersicht Übungstypen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_linktypen">Übersicht Linktypen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_status">Übersicht Status-Ausprägungen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul> 

    <h2 class="chapter-title chapter-title-h2" id="uebersichten_abfragetypen">Übersicht Abfrage-Typen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_abfragen">Übersicht Abfragen</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
                <li class="doc-list">Beschreibung</li>
                <li class="doc-list">Abfragetyp</li>
            </ul>  
            <p>Filter: Abfragetyp </p>
            
	<h2 class="chapter-title chapter-title-h2" id="uebersichten_verwendungszwecke">Übersicht Verwendungszwecke</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  

        <p>Zusatzspalten (Option "Berechnungen anzeigen" aktiviert) </p>
          <ul>       
                <li class="doc-list">Anzahl Sammlungen</li>
                <li class="doc-list">Anzahl Musikstücke</li>
                <li class="doc-list">Anzahl Sätze</li>
                <li class="doc-list">Summe Spieldauer </li>
            </ul>  
	
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_standorte">Übersicht Standorte</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>  


    <h2 class="chapter-title chapter-title-h2" id="uebersichten_verlage">Übersicht Verlage</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_besetzungen">Übersicht Besetzungen</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_gattungen">Übersicht Gattungen</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>

    <h2 class="chapter-title chapter-title-h2" id="uebersichten_epochen">Übersicht Epochen</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_epochen">Übersicht Material-Typen</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
            
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_komponisten">Übersicht Komponisten</h2>


        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Vorname</li>
                <li class="doc-list">Nachname</li>
                <li class="doc-list">Geburtsjahr</li>
                <li class="doc-list">Sterbejahr</li>
                <li class="doc-list">Bemerkung</li>
            </ul>
            
                        
       <p>Suche / Filter: </p>
        
            <ul>
                <li class="doc-list">Suchtext (Suche in Vorname, Nachname, Geburtsjahr, Sterbejahr)</li>
            </ul> 
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_schwierigkeitsgrade">Übersicht Schwierigkeitsgrade</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
                        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_instrumente">Übersicht Instrumente</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
                        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_erprobt">Übersicht Erprobt</h2>

        <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Name</li>
            </ul>
                        
        
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_kalender">Übersicht Kalender</h2>
            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Datum</li>
                <li class="doc-list">Wochentag</li>
                <li class="doc-list">Kalenderwoche</li>
                <li class="doc-list">Unterrichtstag geplant (Nein=Leer, Ja = X) </li>
                <li class="doc-list">Unterrichtstag protokolliert (Nein=Leer, Ja = X) </li>
            </ul>  


    <h2 class="chapter-title chapter-title-h2" id="uebersichten_schuljahre">Übersicht Schuljahre</h2>

            <p>Spalten: </p>
            <ul>       
                <li class="doc-list">ID</li>
                <li class="doc-list">Bezeichnung</li>
                <li class="doc-list">Datum von</li>
                <li class="doc-list">Datum bis</li>
                <li class="doc-list">Ferien (Auflistung) </li>
                <li class="doc-list">Feiertage (Auflistung) </li>
            </ul>  


            <hr />            
<h1 class="chapter-title chapter-title-h1" id="uebersichten2">Auswertungen</h1>  
    <h2 class="chapter-title chapter-title-h2" id="uebersichten_auswertung_uebungstage">Auswertung Übungstage</h2>

          <p>Filter: </p>
            <ul>
                <li class="doc-list">Schuljahr</li>
                <li class="doc-list">Schüler</li>
                <li class="doc-list">Schüler Wochentag (Unterricht Wochentag des Schülers)</li>
            </ul>

            <p>Spalten: </p>
            <ul>
                <li class="doc-list">Schuljahr</li>
                <li class="doc-list">Tage Plan (Anzahl geplante Übungstage)</li>
                <li class="doc-list">Stunden Plan (Anzahl geplante Übungstage  x Schüler Unterrichts-Dauer) </li>
                <li class="doc-list">Tage berechnet (Anzahl protokollierte Übungstage)</li>
                <li class="doc-list">Stunden berechnet	(Anzahl protokollierte Übungstage x Schüler Unterrichts-Dauer)  </li>
                <li class="doc-list">Stunden Übung (Summe Stunden aus Übungen) </li>

            </ul>


        <h2 class="chapter-title chapter-title-h2" id="uebersichten_auswertung_uebungstage_kalenderwoche">Auswertung Übungstage Kalenderwoche</h2>
            <p>XXXX </p>
          <!-- <p>Filter: </p>
            <ul>
                <li class="doc-list">Schuljahr</li>
                <li class="doc-list">Schüler</li>
                <li class="doc-list">Schüler Wochentag (Unterricht Wochentag des Schülers)</li>
            </ul>

            <p>Spalten: </p>
            <ul>
                <li class="doc-list">Schuljahr</li>
                <li class="doc-list">Tage Plan (Anzahl geplante Übungstage)</li>
                <li class="doc-list">Stunden Plan (Anzahl geplante Übungstage  x Schüler Unterrichts-Dauer) </li>
                <li class="doc-list">Tage berechnet (Anzahl protokollierte Übungstage)</li>
                <li class="doc-list">Stunden berechnet	(Anzahl protokollierte Übungstage x Schüler Unterrichts-Dauer)  </li>
                <li class="doc-list">Stunden Übung (Summe Stunden aus Übungen) </li>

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

