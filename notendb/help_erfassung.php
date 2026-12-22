<?php 
$PageTitle='Hilfe Erfassung';  
include_once('head.php');
?>

<p class="doc-header"><b>Kapitel:</b> </p>

<div class="doc-toc" id="inhaltsverzeichnis"></div>

<hr> 
<div class="doc-body"> 
	<h2 class="chapter-title chapter-title-h2" id="erfassung_sammlung">Sammlung</h2>  
        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_info">Was ist eine Sammlung?</h3>    

            <p> Eine Sammlung kann sein: Ein Heft mit Musikstücken, ein Buch (Lehrwerk), ein Ordner im Dateisystem ... XXX </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_name">Sammlung: Name </h3>    

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_erfasst">Sammlung: Erfasst</h3>

            <p>Markierung, dass Sammlung vollständig erfasst ist. Das Feld kann aktiviert werden, wenn die Erfassung der Sammlung (inklusive Musikstücke/Sätze) komplett abgeschlossen ist. 
            <p> Hinweis: Die Datenprüfungen unter <a href="tests.php?title=Tests">Tests</a> enthalten nur Abfragen auf vollständig erfasste Sammlungen. </p>
            .... 

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_verlag">Sammlung: Verlag </h3>        

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_bemerkung">Sammlung: Bemerkung</h3>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_musikstuecke">Sammlung: Standorte</h3>
            <p> Die zugeordneten Standorte werden angezeigt. 
             <!-- (XXX). Hinweis: Die angezeigte Zahl unter "ID" ist nicht die ID aus der Standort-Tabelle, sondern die ID der Verknüpfungstabelle.  -->
            </p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_musikstuecke">Sammlung: Untertabelle "Musikstücke"</h3>
            <p> Die untergeordneten Musikstücke werden sortiert nach Musikstück-Nummer angezeigt. 
                Per Klick auf "Bearbeiten" öffnet sich das Musikstück im neuen Register. 
            </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_musikstuecke_kompakt">Sammlung: Untertabelle "Musikstücke kompakt"</h3>
            <p> Die untergeordneten Musikstücke werden sortiert nach Musikstück Name angezeigt. 
                Es werden nur Spalten mit didaktisch relevanten Inhalten angezeigt. 

                Per Klick auf "Bearbeiten" öffnet sich das Musikstück im neuen Register. 
            </p>
                               
                            
        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_saetze">Sammlung: Untertabelle "Sätze" </h3>
        
            <p> Die untergeordneten Musikstücke und Sätze werden jeweils sortiert nach Nummer angezeigt  
                Es werden nur die Musikstücke angezeigt, für die Sätze angelegt wurden.  
                Per Klick auf "Bearbeiten" öffnet sich der "Satz" in neuem Fenster.   </p>

      <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_saetze_kompakt">Sammlung: Untertabelle "Sätze kompakt" </h3>
        
            <p> Die untergeordneten Musikstücke und Sätze werden jeweils sortiert nach Name angezeigt  
                Es werden nur die Musikstücke angezeigt, für die Sätze angelegt wurden. 
                 Es werden nur Spalten mit didaktisch relevanten Inhalten angezeigt.                
                Per Klick auf "Bearbeiten" öffnet sich der "Satz" in neuem Fenster.   </p>
                                        
        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_saetze_schueler">Sammlung: Untertabelle "Sätze + Schüler" </h3>
        
            <p> Die untergeordneten Musikstücke und Sätze mit Schülerverknüpfungen werden angezeigt. 
                Es werden nur die Musikstücke angezeigt, für die Sätze inklusive Schülerverknüpfungen angelegt wurden. 
                Per Klick auf "Bearbeiten" öffnet sich der "Satz" in neuem Fenster.   </p>
                    

        <h3 class="chapter-title chapter-title-h3" id="erfassung_sammlung_kopieren">Sammlung: kopieren</h3>
            <p>Button "Sammlung kopieren": Die Sammlung inklusive  aller Eigenschaften und Untereinheiten wird kopiert. 
            Ausnahme: Schüler und Besonderheiten (in untergeordneten Sätzen) werden nur mitkopiert, wenn die entsprechenden Checkboxen aktiviert sind.     
            Die Kopie wird im aktuellen Formular geöffnet. Am Zusatz  "(Kopie)" im Feld "Name" ist die Kopie erkennbar. 
            Im Seitenkopf erscheint ein Hinweis auf den Kopiervorgang (Neue ID, alte ID mit Link).
            Über den Link kann bei Bedarf die Quelle in neuem Fenster geöffnet werden.  
            </p>


	<h2 class="chapter-title chapter-title-h2" id="erfassung_musikstueck">Musikstück</h2>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_musikstueck_nummer">Musikstück: Nummer</h3>
            <p>Enthält ein ganzzahligen Wert, der die Reihenfolge der Musikstück innerhalb der Sammlung abbildet. 
                Der Wert wird bei Neuanlage eines Musikstücks automatisch vergeben (hochgezählt), kann danach aber manuell angepasst werden.
                Es können nur ganzzahlige Werte verwendet werden (nicht möglich sind z.B: 1.1 oder 1b etc) 
        
        <h3 class="chapter-title chapter-title-h3" id="erfassung_musikstueck_besetzung">Musikstück: Daten anzeigen: Besetzung(en)</h3>
        <p>Die Einträge für die Zuordnung stammen aus der Stammdaten-Tabelle <a href="#erfassung_stammdaten_besetzung">"Besetzung"</a> </p>
            
        <p>Für feste Besetzungen (z.B. Violine, Viola und Klavier = "Klaviertrio"), bei der keines der Instrument weggelassen werden kann, 
                sollte als ein Ensemble-Eintrag vorgenommen werden. Die Erfassung von Einzelinstrumenten ist nur 
                dann sinnvoll, wenn die Instrumente bei einem Musikstück variieren können  
                - z.B. wenn ein Sammelhelft mit gleichen 
                Musikstücken für verschiedene Instrumenten besetzt werden kann (kommt z.B. bei Lehr-Werken vor)
            </p>
 
        <h3 class="chapter-title chapter-title-h3" id="erfassung_musikstueck_saetze">Musikstück: Daten anzeigen: Sätze </h3>
        
            <p> Die untergeordneten Sätze werden angezeigt. Per Klick auf "Bearbeiten" öffnet sich der Satz in neuem Fenster.   </p>
                    
        <h3 class="chapter-title chapter-title-h3" id="erfassung_musikstueck_saetze_schueler">Musikstück: Daten anzeigen: Sätze + Schüler </h3>
        
            <p> Die untergeordneten Sätze mit Schülerverknüpfungen werden angezeigt. 
                Per Klick auf "Bearbeiten" öffnet sich der "Satz" in neuem Fenster.   </p>
                
                

        <h3 class="chapter-title chapter-title-h3" id="erfassung_musikstueck_kopieren">Musikstück: kopieren</h3>

            <p>Button "Musikstück kopieren": Die Sammlung inklusive  aller Eigenschaften und Untereinheiten wird kopiert. 
                Ausnahme: Schüler und Besonderheiten (in untergeordneten Sätzen) werden nur mitkopiert, wenn die entsprechenden Checkboxen aktiviert sind.   
                Die Kopie wird im aktuellen Formular geöffnet. Am Zusatz  "(Kopie)" im Feld "Name" ist die Kopie erkennbar. 
                Im Seitenkopf erscheint ein Hinweis auf den Kopiervorgang (Neue ID, alte ID mit Link).
                Über den Link kann bei Bedarf die Quelle in neuem Fenster geöffnet werden.  
                
                
            </p>


	<h2 class="chapter-title chapter-title-h2" id="erfassung_satz">Satz</h2>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_spieldauer">Satz: Spieldauer</h3>
            <p>
                Im Formular werden die Felder "Minuten" und "Sekunden" anzeigt. 
                Gespeichert wird nur der Sekundenwert - das Feld "Minuten" dient als Hilfsfeld, 
                welches das Umrechnen größerer Werte erspart.   
            </p>
            <p>Zur Eingabe im Hilfsfeld "Minuten": 
                Der Eingabewert wird bei Eingabe simultan in Sekunden umgerechnet und im Sekundenfeld angezeigt. 
                Folgende Eingaben im Minuten-Feld sind alternativ möglich: 
                <br>1) Ganzzahl (z.B: 5 für 5 Minuten, 90 für 90 Minuten)
                <br>2) Zeit-Format "mm:ss" (z.B: 01:30 bzw. 1:30 für 1 Minute und 30 Sekunden). 
                Eingaben bis 59:59 sind möglich, für größere Zeitangaben müssen Ganzzahlangaben (s.1) verwendet werden. 

            </p> 

        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_schwierigkeitsgrad">Satz: Instrument/Schwierigkeitsgrad</h3>

            <p>XXX</p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_besonderheiten">Satz: Besonderheiten</h3>
            <p> XXX </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_schueler">Satz: Schüler</h3> 
            <p>Im Unterformular werden die mit dem Satz verknüpften Schüler angezeigt.</p>
            <p>Über "hinzufügen" kann eine neue Verknüpfung zu einem Schüler erstellt werden, über "Schnell-Zuordnung" können mehrere Schüler in einem Arbeitsgang zugeordnet werden.</p>                
            <p>Die erstellten Verknüpfungen sind auch im <a href="#erfassung_schueler_noten">Schüler-Formular, Unterformular "Verknüpfte Noten"</a> sichtbar. </p> 
            <p>Eigenschaften der Schüler-Satz - Verknüpfung: 
                <ul>    
                    <li>Status (Auswahl aus den unter <a href="#erfassung_status">Stammdaten: Status</a> erfassten Einträgen). 
                        Bei der "Schnell-Zuordnung" wird automatisch der Status mit der niedrigsten ID als Vorgabe gespeichert. 
                    </li>
                    <li>Datum von</li>
                    <li>Datum bis</li>
                    <li>Bemerkung</li>
                </ul>
            </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_abschnitte">Satz: Abschnitte</h3> 
            <p>Dem Satz können Abschnitte zugordnet werden. </p>
                                
        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_kopieren">Satz kopieren</h3>
            <p>Button "Satz kopieren": Der Satz inklusive Eigenschaften und Untereinheiten wird kopiert. 
                Ausnahme: Schüler und Besonderheiten werden nur mitkopiert, wenn die entsprechenden Checkboxen aktiviert sind. 
                Die Kopie wird im aktuellen Formular geöffnet. Am Zusatz "(Kopie)" im Feld "Name" ist die Kopie erkennbar. 
                Im Seitenkopf erscheint ein Hinweis auf den Kopiervorgang (Neue ID, alte ID mit Link).
                Über den Link kann bei Bedarf die Quelle in neuem Fenster geöffnet werden.  
            </p>     											

        <h3 class="chapter-title chapter-title-h3" id="erfassung_satz_sammelupdates">Satz Sammelupdates</h3>
            <p> Die Anleitung für die jeweiligen Aufgabe wird nach Auswahl angezeigt. </p> 

    <h2 class="chapter-title chapter-title-h2" id="erfassung_schueler">Schüler</h2>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_aktiv">Schüler: Aktiv</h3>
            <p> Schnellinfo: Über das Feld "Aktiv" kann der Schüler durch entfernen des Hakens auf inaktiv gesetzt werden. 
                Übersicht: Zeigt Filter "Aktiv", sodass standardmäßig nur aktive Schüler gezeigt werden. Durch entfernen des Hakens schaltet der 
                Filter um und zeigt dann nur inaktive Schüler. 
                Bei der Anlage eines neuen Schülers ist das Feld standardmäßig auf Aktiv gesetzt. 
                Unter "Suche": Das Auswahlfeld "Schüler" zeigt nur aktive Schüler an.  
            </p>    


        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_wochentag">Schüler: Unterricht Wochentag</h3>
                    <p> Unterricht Wochentag: Wochentag, an dem ein Schüler normalierweise Unterricht hat. </p>    
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_reihenfolge">Schüler: Unterricht Reihenfolge</h3>
                    <p> Unterricht Reihenfolge: Übliche Reihenfolge am Tag (wirkt sich auf die auf die Anzeigereihenfolge Tagesübersicht aus) </p>    

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_geburtsdatum">Schüler: Geburtsdatum</h3>
            <p>Geburtdatum (Hintergrund: Altersklasse Wettbewerbe) </p>    


            <!-- Unterformulare  "Daten erfassen und ansehen  -->
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_dauer_gewichtung">Schüler: Unterricht Info (Dauer, Gewichtung) </h3>
            <p> <b>Unterricht Dauer:</b> Übliche Unterrichtsdauer in Minuten pro Woche  </p>    
            <p> <b>Unterricht Gewichtung:</b> Dieser Wert ermöglicht die Aufteilung der Unterrichts-Dauer auf mehrere Schüler. 
                Der Standard-Wert ist 1, der Wert ist passend für Schüler mit Einzelunterricht. 
                Bei Schülern mit Gruppenunterricht muss der Wert angepasst werden. 
                Wird ein Schüler z.B. in einer Zweitergruppe unterrichtet, muss der Wert 0.5 eingetragen werden.         
            </p>
            <p>
               <b>Datum von / Datum bis:</b> Diese Felder können leergelassen werden, 
                falls die o.a. Eigenschaften einmal eingetragen werden und sich nicht wieder ändern. 
                Falls sich die Werte im Verlauf der Zeit ändern, müssen die Daten ergänzt angepasst werden.  
            </p>

             <p>Beispiel: </p>

             <p>Ein Schüler bekommt bisher 30 Stunden Einzelunterricht pro Woche.
                Unter "Unterricht Info" ist erfasst: 
                <br>Unterricht Dauer:  30 Minuten, Unterricht Gewichtung: 1.0, Datum von: (leer), Datum bis: (leer). 
                <br>Ab 01.01.2026 soll der Schüler 45 Minuten (statt wie bisher 30 Minuten) Einzelunterricht erhalten. 
                In der Information unter "Untericht Info" muss folgendes angepasst werden: 
                <br>1. Änderung bisheriger Eintrag: "Datum bis" -> "31.12.2025"
                <br>2. Neuer Eintrag: Unterricht Dauer:  45 Minuten, Unterricht Gewichtung: 1.0, Datum von: 01.01.2026, Datum bis: (leer). 
            
            </p>
<!-- 
                              AND (2 = 1  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_unterrichtinfo.Datum_bis IS NULL )  
                  OR ( schueler_unterrichtinfo.Datum_von IS NULL AND schueler_kalender.Datum <=  schueler_unterrichtinfo.Datum_bis )   
                  OR ( schueler_kalender.Datum >= schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis IS NULL  ) 
                  OR ( schueler_kalender.Datum BETWEEN schueler_unterrichtinfo.Datum_von AND schueler_unterrichtinfo.Datum_bis) 		 	 
                ) 
                 -->

            <span class="draft">Noch: XXXX Umgang mit Schülern, die 14- tg. Unterricht haben </span>
                 
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_uebungen">Schüler: Übungen</h3>
            <p>XXX </p>
            <p>Aufbau wie "Übersicht Übungen" </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_uebungsentwuerfe">Schüler: Übungsentwürfe</h3>
            <p>XXX </p>
            <p>Aufbau wie "Übersicht Übungen" </p>

            <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_uebungstage">Schüler: Übungstage</h3>
            <p>XXX  </p>
            <p>Aufbau wie "Übersicht Übungstage" </p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_uebungstage">Schüler: Übungen + Übungstage XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_schwierigkeitsgrade">Schüler: Instrumente und Schwierigkeitsgrade</h3>
            <p>Optionen: </p>
            <ul>
                <li>Nur Instrument(e): Das Feld Schwierigkeitsgrad kann leer bleiben</li>
                <li>Instrument(e) und Schwierigkeitsgrad(e). Es können mehrere Schwierigkeitsgrade pro Instrument eingetragen werden</li>
            </ul>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_noten">Schüler: Verknüpfte Noten</h3>
            <p> Im Unterformular werden die mit dem Schüler verknüpften Noten (Sammlungen/Musikstücke/Sätze) angezeigt. </p> 
                    <p> Die Verknüpfungen können im Unterformular bearbeitet werden, das hinzufügen neuer Verknüpfungen muss jedoch über 
                        über <a href="#erfassung_satz_schueler">das "Satz"-Formular / Unterformular "Schüler"</a> erfolgen 
                        (weitere Informationen zu Eigenschaften einer Verknüpfung siehe dort)</p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_besonderheiten">Schüler: Besonderheiten XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_aufgaben">Schüler: Aufgaben XXX</h3> 

            <!-- Unterformulare  "Übersichten  -->

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_auswertung_uebungen_bewertung">Schüler:  Auswertung Übungen / Bewertung XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_auswertung_uebungen_uebungstypen">Schüler:  Auswertung Übungen / Typ XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_auswertung_uebungen_besonderheiten">Schüler:  Auswertung Übungen / Besonderheit XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_auswertung_uebungen_noten">Schüler: Auswertung Übungen / Noten XXX </h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_auswertung_uebungstage">Schüler: Auswertung Übungstage XXXX</h3>
            
            <p>Info zur Berechnung siehe Übersicht <a href="help_uebersichten.php#uebersichten_auswertung_uebungstage">Auswertung Übungstage</a></p>

        
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_noten_besonderheiten">Schüler:  Verknüpfte Noten + Besonderheiten XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_besonderheiten_aus_noten">Schüler:  Besonderheiten aus verknüpften Noten XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_kopieren">Schüler kopieren</h3>
            <p>Die Daten eines Schüler werden kopiert (ohne Verknüpfungen und Zuordnungen). </p>


        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_loeschen">Schüler löschen</h3>
            <p>Die Daten eines Schülers werden gelöscht, inklusive folgender Verküpfungen: </p>
            <ul>    
                <li>Notenverknüpfungen</li>
                <li>Intrumente/Schwierigkeitsgrade</li>
                <li>Besonderheiten</li>    
            </ul>

            <p>Die Daten eines Schülers können nicht gelöscht werden, falls noch folgende Verknüpfungen vorhanden sind: </p>
            <ul>    
                <li>Übungstage</li>
                <li>Übungen</li>
                <li>Aufgaben</li>    
            </ul>


        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_noten_schnellzuordnung">Schüler: Notenmaterial Schnellzuordnung</h3>

            <p>Das Formular öffnet sich in einem neuen Fenster. Filter: </p>
            <ul>    
                <li>Materialtyp (Auswahl startet Suchvorgang) </li>
                <li>Suchtext (Eingabetaste startet Suchvorgang) (*) </li>
                <li>Instrument / Schwierigkeitsgrad berücksichtigen (Checkbox aktivieren, um nur zum Schwierigkeitsgrad/Instrument des Schülers passende Noten zu finden)</li>    

            </ul>

            <p>(*) Sucht in Feldern Sammlung Name, Sammlung Bemerkung, Musikstück Name, Musikstück Bemerkung, Komponist Vorname, Komponist Nachname, Satz Name, Satz Bemerkung  </p>

    <h2 class="chapter-title chapter-title-h2" id="erfassung_uebungstag">Übungstag</h2>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schueler_kalender_neu">Übungstag anlegen</h3>
            <p>Die Übungstage werden i.d.R. zu Beginn des Schuljahrs für das komplette Schuljahr eingelesen, siehe Kapitel XXXX. </p>
            <p>Sollten zusätzliche Übungstage erforderlich sein, kann die Anlage an zwei Stellen vorgenommen werden: 
                <ul>
                    <li> Screen "Übersicht Übungstage" über den Link "neu anlegen"</li>
                    <li> Screen "Schüler bearbeiten" über den Button "Übungstag hinzufügen"</li>
                </ul>
            </p>
            
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_schueler">Übungstag: Schüler</h3>
          <p>Der Name des Schülers wird angezeigt. Die Schüler-Verknüpfung ist festgelegt und kann daher nicht geändert werden.</p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_uebungen_anrechnen">Übungstag: Fehlende Übungen anrechnen</h3>
            <p>Kann aktiviert werden, wenn keine Übungszeit vorhanden ist (kein Unterricht stattfunden hat), 
                jedoch die Übungszeit/Unterrichtszeit trotzdem angerechnet werden soll. 
                Verwendung z.B., wenn ein Schüler an diesem Tag (un-)entschuldigt gefehlt hat. 
            </p>
        
            
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_datum">Übungstag: Datum</h3>
          <p>Das Datum kann bei Bedarf. angepasst werden. 
            Wird eine Datums-Änderungen gespeichert, wird das Datum evt. vorhandener Übungen ebenfalls geändert. 
          </p>
          <p> Falls ein geändertes Datum nicht mehr dem Regelwerk entspricht, welches beim Einlesen verwendet wurde 
           wird die Eigenschaft "Enstehung" von "Eingelesen" auf "manuell angelegt" geändert
          </p>
           
            <p class="doc-p-draft">XXX noch: Hinweis auf Hilfe-Kapitel zum Einlesen </p> 
            <p class="doc-p-draft">XXX Noch: Hinweise, was bei Fehlern passiert (leeres Datum, doppeltes Datum) </p> 

            <!-- XXXX 
                
               ... wenn das Datum eines eingelesenen Übungstages geändert wird, muss sich der Hinweis unter "Entstehung" anpassen


                A) Ein neuer Übungstag soll angelegt werden 

                    <p> Die Anlage erfolgt über "Übersicht Übungstage" > Link "neu einfügen"</p>  

                    Formular öffnet sich leer, Schüler und (leeres) Datum werden gespeichert.  
                    Die Untertabelle "Übungen" wird bei leerem Datum nicht angezeigt. 

                B) Das Datum eines bestehenden Übungstages soll geändert werden: 

                    1) Wenn das Datum bereits an einem anderen Übungstag vorhanden ist, kann das Datum nicht geändert werden. 
                    Die Anpassung im Formular wird dann nicht übernommen, dort wird zurückgesetzt auf den zuletzt gespeicherten Wert. 

                    2) Wenn das Datum leer gespeichert wird: 
                    Ein Übungstag mit leerem Datum kann zwar gespeichert werden, ist jedoch nicht verwendbar. 
                    (falls ein solcher Eintrag gesucht wird: in "Übersicht Übungen" rutscht er ganz nach unten) 

                    3) Wenn bereits Übungen zum Übungstag existieren 
                    In diesem Fall werden alle Übungen automatisch an das geänderte Datum angepasst. 
            -->            
            
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_bemerkung">Übungstag: Bemerkung</h3>
                <p class="doc-p-draft">XXX Hinweis auf maximale Zeichenzahl</p> 


        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_entstehung">Übungstag: Entstehung</h3>
                <p>Wird automatisch gesetzt. Mögliche Ausprägungen: 
                    <ul>
                        <li>Eingelesen (aus dem Einlesevorgang stammender Übungstag ) </li>
                        <li>Manuell angelegt (vom Anwender angelegter Übungstag) </li>
                    </ul>
                </p>
                <p>Tag mit Entstehung "Eingelesen" kann sich auf "Manuell angelegt" ändern, falls das Datum geändert wird
                    (siehe <a href="#erfassung_uebungstag_datum">Übungstag: Datum </a>)
                        
                </p> 

        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebungstag_uebungen">Übungstag: Übungen (Untertabelle)</h3>
                <p>In der Untertabelle werden die zugeordneten Übungen angezeigt. </p> 
                <p>Über <b>"Übung hinzufügen"</b> kann eine neue Übung (zu Schüler und Übungstag) angelegt werden. 
                        Der Datensatz mit der neuen Übung öffnet sich in einem neuen Browser-Registerblatt </p> 
                <p>Über <b>"Übung ohne Doku"</b> kann ebenfalls eine neue Übung (zu Schüler und Übungstag) angelegt werden. 
                    Hier wird einfach eine Übung erzeugt mit Inhalt "(ohne Dokumentation)" und mit der Standard-Unterrichtszeit des Schülers. 
                    Diese Funktion dient als bequeme Übungs-"Schnellerfassung", falls sich eine ausführliche   
                    Dokumentation nicht lohnt. 

                </p> 


 
    <h2 class="chapter-title chapter-title-h3" id="erfassung_uebung">Übung</h2>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_neu">Hinweise zum Anlegen einer neuen Übung</h3>        
            
            <p>Die Neuanlage einer Übung ist auf folgenden Wegen möglich</p> 

            <ul>    
                <li>Über das Formular "Schüler bearbeiten" (Button "Neue Übung einfügen") </li>
                <li>Über "Übersicht Übungen" (Link "Neu einfügen")</li>
                <li>Über "Übersicht Übungen" (Link "Neu einfügen - ohne Doku")</li>
                <li>Über das Formular "Übungstag bearbeiten" (Button "Neue Übung einfügen")</li>
                <li>Über das Formular "Übungstag bearbeiten" (Button "Neue Übung ohne Doku")</li>
            </ul>

  
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_entwurf">Übung: Entwurf</h3>
            <p>Bei Aktivierung des Feldes wird die Übung als Entwurf gespeichert, bei Deaktivierung wieder als normale Übung. </p> 
            <p>Wird die Übung als Entwurft gespeichert, werden die Felder "Datum", "Reihenfolge" und "Bewertung" entfernt. </p> 
            <p>Hinweis: Beim Anlegen einer neuen Übung wird nicht standardmäßig die Eigenschaft "Entwurf" aktiviert - sie muss bei Bedarf explizit gesetzt werden.</p>
            <p>Übungsentwürfe werden im Unterformular "Übungsentwürfe" aufgelistet. </p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_inhalt">Übung Inhalt XXX</h3>            
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_typ">Übung Typ XXX</h3>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_datum">Übung Datum</h3>
            <!-- XXXX in Arbeit -->
            <p> Das Datum einer Übung muss einem vorgegebenen Übungstag entsprechen.  </p>
            <p> Sollte beim Anlegen einer neuen Übung das Datum nicht definiert sein, wird es auf den letzten bekannten Übungstag gesetzt. </p>
            <p> Ein Datum, welches keinem Übungstag entspricht, kann nicht gespeichert werden. 
                Wird versucht, ein bestehendes Datum in einen nicht vorgegebenen Übungstag zu ändern, wird das Datum auf den zuvor gespeicherten Wert zurückgesetzt. 
            </p>

        
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_reihenfolge">Übung Reihenfolge</h3>
            <p>Reihenfolge einer Übung innerhalb eines Schülers / Datums <br >
            </p>
 

        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_anzahl">Übung Anzahl XXX</h3>
            <p>Anzahl in Minuten (weitere Einheiten bitte nicht nutzen, werden zurückgebaut!) </p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_anzahl">Übung Satz</h3>

            <p>Auswahl eines Musikstückes (Sammlung / Musikstück / Satz). Angezeigt werden alle mit dem Schüler verknüpften Notenmaterialien sortiert nach Status.</p>
            <p>Hinweis: Die Namens-Bestandteile (Sammlung Name, Musikstückname (sofern gepflegt), Satz Name (sofern gepflegt) 
                sind gekürzt, sofern sie mehr 70 Zeichen enthalten. Die Kürzung wird durch die Zeichenkette "(...)" sichtbar gemacht). 


            </p>


        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_funktion_kopieren">Übung: Funktion "Übung kopieren"</h3>
                <p>XXXX </p>
        <h3 class="chapter-title chapter-title-h3" id="erfassung_uebung_funktion_ohne_doku">Übung: Neuanlage mit Vorlage "Übung ohne Doku"</h3>
                    <p>Die Übung mit dieser Option kann an folgenden Stellen erfolgen: 

                    <ul>
                    <li>über das Formular "Übungstag bearbeiten" (Schnellanlage zum Datum) - Button "Übung ohne Doku" 

                    </li>
                    <li>über die "Übersicht Übungen", Link "Neu erfassen - ohne Doku". 

                    </li>
                </ul>
                       </p>

            <p>Zweck: Die Zeit sparende Schnellanlage einer (existierenden, stattgefundenen!) Übung, 
                die aus verschiedenen Gründen nicht genauer dokumentiert werden kann oder soll.
                
                Bei der Anlage werden folgende Felder automatisch besetzt: 

                <ul>
                    <li>Feld "Inhalt": Text "(ohne Dokumentation)" </li>
                    <li>Feld "Anzahl". Standard-Unterrichtsdauer des Schülers</li>
                </ul>

        
                Natürlich kann die Übung anschließend nach Bedarf angepasst werden. 
                Achtung: Sollte es am gleichen Übungstag weitere "Übungen ohne Doku" geben, sollte die Gesamt-Dauer für 
                den Übungstag geprüft und die Dauer der Einzelübung ggf. angepasst werden. 
                


            </p>
            
                  
   
         <hr> 
          
	<h2 class="chapter-title chapter-title-h3" id="erfassung_stammdaten_besetzung">Stammdaten: Besetzung</h2>

        <p> Unter Besetzungen können sowohl Ensembles als auch Einzelinstrumente (auch parallel) hinterlegt werden. 
        Die Zuordnung einer Besetzung wird <a href="#erfassung_musikstueck_besetzung">auf 
        Musikstück-Ebene vorgenommen</a> (weitere Hinweise zur Verwendung siehe dort). 

        <p> Die Einträge in der Besetzungen-Tabelle richten sich nach dem Strukturierungs-Bedarf des Anwenders, 
            es gibt keine Vorgaben. Beispiele für Besetzungen:  </p>
        <ul>    
            <li>Violine und Klavier</li>
            <li>Violine </li>
            <li>Klavier </li>    
            <li>Orchester</li>  
            <li>Klaviertrio (Violine, Violoncello und Klavier)</li>         
            <li>Violoncello</li>
        </ul>

    
	<h2 class="chapter-title chapter-title-h3" id="erfassung_besonderheiten">Stammdaten: Besonderheiten</h2>

        <p> Besonderheiten sind Kategorien, die vom Anwender eingerichtet werden können. 



        
        <p> Besonderheiten - Felder: 
        <ul> 
            <li>Name </li>
            <li>Typ: Auswahl Besonderheit-Typ </li>

        </ul>
        <p> Besonderheit-Typen - Felder: 
        <ul> 
            <li>Name </li>
            <li>Relation: Daten-Art, welcher die Besonderheiten des Typs zugeordnet werden können. Möglich sind Satz (Voreinstellung) oder Sammlung </li>
            <li>Besonderheiten: Über "hinzufügen" können Besonderheiten für den Typ angelegt werden.  </li>            
            <li>Konfiguration Suche, Type Key: Das Feld wird automatisch befüllt.  
            Der Wert muss eindeutig innerhalb der Tabelle sein.  
            Der Wert kann auch manuell angepasst werden (z.b. weil zwecks Prüfung im HTML-Quelltext einen sprechender Begriff gewünscht wird) 
        </li>
        <li>Konfiguration Suche, Type Key: Anzahl Zeilen: Legt fest, wieviele Zeilen die Suchbox im Suchformular angezeigt werden sollen.  
        </li>
   
        </ul>
         

	<h2 class="chapter-title chapter-title-h2" id="erfassung_status">Stammdaten: Status</h2>
        <!-- XXX  -->
        <p>Die Status-Einträge können bei Zuordnung von 
                Schülern zu Sätzen 
                bzw. 
                Schülern zu Materialen 
                verwendet werden </p>



	<h2 class="chapter-title chapter-title-h2" id="erfassung_schuljahr">Stammdaten: Schuljahr</h2>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schuljahr_name">Schuljahr: Name</h3>
                    <p> XXXX</p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schuljahr_datum">Schuljahr: Datum von / bis </h3>
                    <p> XXXX</p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schuljahr_ferien">Schuljahr: Ferien</h3>
                    <p> XXXX</p>

        <h3 class="chapter-title chapter-title-h3" id="erfassung_schuljahr_feiertage">Schuljahr: Feiertage</h3>
                    <p> XXXX</p>
  	    <h3 class="chapter-title chapter-title-h3" id="erfassung_schuljahr_uebungstage_einlesen">Schuljahr: Übungstage einlesen</h2>
                    <p>XXX </p>

    <h2 class="chapter-title chapter-title-h2" id="erfassung_uebungstage_einlesen">Stammdaten: Kalender</h2>

            <p> XXXX</p>

        <p>Editierbares Feld: "Unterricht geplant". Es kann verwendet werden,
             um einen Unterrichts-Tag als abschließend geplant zu kennzeichnen.
            






</div>

         
<script src="js_toc.js"></script>


<?php 
include_once('foot.php');
?>

