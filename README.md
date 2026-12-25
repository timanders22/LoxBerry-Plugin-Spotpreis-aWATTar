# LoxBerry-Plugin: Spotpreis aWATTar

Holt die stündlichen Börsenstrompreise (EPEX SPOT Day-Ahead) über die offene
**aWATTar-API** (Deutschland oder Österreich), rechnet sie mit den eigenen
Preisbestandteilen auf den **Endpreis in ct/kWh** hoch und liefert sie an Loxone,
per MQTT und als JSON — mit stündlicher Sprachansage und Push-Auslöser.

Kein Konto, kein API-Key, keine Cloud-Bindung. Kompatibel mit LoxBerry 3.x und
**LoxBerry 4** (reines PHP, läuft mit PHP 7.4 und 8.x).

## Neu in 1.2.61

- **Berichtigt – ungültige Angaben zur Sprachausgabe:** Steht in der Konfigurationsdatei ein ungültiger Wert (etwa der Port 0 nach einer Bearbeitung von Hand), gilt die Ansage als ausgeschaltet. Bisher arbeitete das Plugin mit dem ungültigen Wert weiter. Der gelbe Kasten über den Reitern nennt das Feld und den Stand, der wirklich gilt.
- **Berichtigt – Entfernen eines anderen Plugins:** LoxBerry ruft beim Entfernen eines Plugins auch die Entfernungsskripte der Plugins auf, deren Name gleich beginnt. Dieses Plugin prüft jetzt, ob es selbst gemeint ist, und tut sonst nichts.
- Das Entfernungsskript erkennt das LoxBerry-Verzeichnis nur noch an, wenn darin `config/system/general.json` liegt.
- **Neuer Reiter „Schaubild“:** Er zeigt die Preise der nächsten Stunden, den Fahrplan der Schaltregeln und das Tagesmittel der letzten 60 Tage; die Schwellen „günstig“ und „teuer“ und die Länge des günstigsten Fensters lassen sich dort ziehen und übernehmen. Ansage, Abruf und Test-Push gehen von dort erst, wenn „Regler im Schaubild dürfen schalten“ angehakt ist (ab Werk aus); der Probelauf zeigt vorher, was gesendet würde, und darunter stehen die letzten 20 Befehle.
- Die Oberfläche lädt schneller: Der Fahrplan im Reiter *Test* rechnet mit den schon gespeicherten Endpreisen, statt je Stunde die Einstellungen neu zu lesen.
- Beschriftungen sind mit ihrem Eingabefeld verbunden: Ein Klick auf den Text setzt den Cursor in das Feld, und ein Vorleseprogramm nennt es.
- Kommt ein Eingabewert als Liste statt als Text, antwortet das Plugin mit „400“ und einer Erklärung statt mit einer PHP-Meldung.
- Reiter *Test*: Ist ein Eintrag der Sprachausgabe ungültig, nennt die Prüfzeile ihn samt Grund. Bisher stand dort nur, dass die Ansage aus ist.

## Neu in 1.2.60

- Gemeinsames Sprachmodul 1.5.1 (Beitrag von Liver64, AWM-Abfuhr PR #4): Ist das Plugin Sonos4Lox auf demselben LoxBerry installiert und sind dort Zonen eingerichtet, wird die Sonos-Zone (Sprachausgabe und weitere Ausgabeziele) aus einer Liste gewählt statt von Hand eingetippt. Ohne Sonos4Lox bleibt das Eingabefeld. Ein gespeicherter Zonenname, den Sonos4Lox nicht mehr kennt, bleibt erhalten und wählbar.
- In der Oberfläche fehlte an einzelnen Stellen das Leerzeichen zwischen zwei Angaben, weil PHP den Zeilenumbruch hinter `?>` verschluckt (etwa „Zustandaus“ statt „Zustand aus“); berichtigt.

## Neu in 1.2.58

- **Themen-Präfix auf einem gemeinsamen Bereich (Entscheidung des Hausherrn 23.11.2026 „Nur gemeinsame Bereiche“):** Ein MQTT-Präfix, das einer der gemeinsamen Bereiche unter `haus/` ist oder darin beginnt (`haus/<bereich>` bzw. `haus/<bereich>/…` für abfahrt, abfuhr, alarm, ansage, anwesenheit, energie, fahrzeug, kalender, klima, pv, raumklima, sonne, speicher, strompreis, szene, tag, tuer, usv, wetter), weisen Speichern im Reiter *MQTT* und das Zurückspielen einer Sicherung jetzt mit Namen ab: Dort liefern die Plugins einander Zustände ohne eigenes Präfix. `haus` allein und andere Präfixe unter `haus/` (etwa `haus/fenster`) bleiben erlaubt; Groß und Klein zählen wie bei MQTT. Ist ein solches Präfix schon gespeichert, ändert sich am Betrieb nichts – das Plugin sendet weiter darunter, nennt es einmal im Protokoll, und der Reiter *Test* zeigt die Zeile „Liegt das Themen-Präfix außerhalb der gemeinsamen Bereiche unter haus/?“ rot. Liste und Texte kommen aus dem gemeinsamen Modul `haus_bereiche.php`.
- **Gespeicherte Einstellungen, die beim Laden nicht gelten (Entscheidung des Hausherrn 23./24.11.2026, Regeln/05 „Lade-Beanstandungen“):** Trägt die Datei `spot.json` einen ungültigen Wert (von Hand bearbeitet oder aus einer alten Fassung), rechnet das Plugin weiter mit einem Wert in seinen Schranken, sagt es aber jetzt: ein gelber Kasten über den Reitern nennt jedes Feld mit gespeichertem und verwendetem Wert, die Selbstprüfung im Reiter *Test* zeigt die Zeile „Gelten die gespeicherten Einstellungen beim Laden so, wie sie gespeichert sind?“ rot, und das Protokoll nennt die Namen einmal je Änderung. Bis 1.2.57 geschah das still – ein Marstek-Token oder Sprechtoken falscher Form wurde geleert, das MQTT-Thema um Zeichen gekürzt –, und der Minutenlauf schrieb beim Vervollständigen die ganze bereinigte Konfiguration in die Datei. Jetzt bleibt die Datei, wie sie ist: das Vervollständigen trägt nur fehlende Einstellungen nach, Speichern behält bei einem genannten Feld, das Sie nicht ändern, den gespeicherten Wert, und die angezeigten Werte übernimmt nur der Knopf „Angezeigte Werte übernehmen“ mit gesetztem Haken. Token erscheinen in keiner Meldung mit ihrem Wert, das Protokoll nennt keinen Wert. Gemeinsames Sicherungsmodul 1.3.0.
- **Statusmeldungen an SignalBot (Auftrag des Hausherrn 23.11.2026):** Im Reiter *Einstellungen* steht unter den Sprachansagen der neue Block „Meldungen an SignalBot“, ab Werk aus. Eingeschaltet schickt das Plugin dieselben Anlässe, die es ansagen kann – je Anlass eigener Haken, auch ohne eingerichtete Ansage – als Nachricht über MQTT an das Plugin SignalBot (Thema `haus/meldung/<ordner>`, nie retained; SignalBot ab 0.9.44 mit „Meldungen unter haus/meldung annehmen“ und diesem Ordner unter „Meldungen anderer Plugins annehmen von“). Dieselbe Meldung frühestens wieder nach der eingestellten Sperre (Vorgabe 60 Minuten), „wieder da“ nur nach einer gemeldeten Störung, höchstens 10 Nachrichten je Stunde, darüber eine Sammelzeile; die Nachtruhe stellt SignalBot. Ein Text, der wie ein Zugangsdatum aussieht, geht nicht hinaus. Der Knopf „Testmeldung senden“ prüft den Weg mit Quittung, die Zeile darunter nennt die letzte. Gemeinsames Modul `meldung.php`, Texte im Abschnitt `[SIGNALMELDUNG]`.

## Neu in 1.2.57

- Gemeinsames Sprachmodul 1.5.0 (Entscheidung des Hausherrn 22.11.2026): Die Nachtruhe der Ansagen kann an Nicht-Schultagen (Samstag, Sonntag, Feiertage, Ferien) später enden. Neues Feld „Nachtruhe an Nicht-Schultagen bis“ bei „Wann gesprochen wird“, ab Werk leer: Dann gilt die Zeit, die im Plugin Ferien und Feiertage eingestellt ist (MQTT-Thema `haus/ansage/nachtruhe_frei_bis`); ohne sie endet die Nachtruhe wie an Schultagen. Ob heute ein Schultag ist, sagt `haus/kalender/heute/frei` (nur bei `haus/kalender/datum` = heute); ohne diese Aussage zählen nur Samstag und Sonntag. Dringende Ansagen übergehen die Nachtruhe wie bisher. Ohne Vorgabe und ohne eigene Zeit ändert sich nichts.
- Reiter Test: neue Zeile zum Ende der Nachtruhe an Nicht-Schultagen (Quelle der Zeit, Art des heutigen Tages).

## Neu in 1.2.56

- Die Kopfzeile zeigt jetzt die installierte Fassung, einheitlich in allen Plugins.

## Neu in 1.2.55

- **Geändert – Takt ruht während des Updates schon in der Schale:** Der Minutentakt endet bei laufender Aktualisierung jetzt, bevor ein Programm startet. Bis 1.2.54 hielt erst das aufgerufene Skript an; Daten gingen dabei nicht verloren. Ist die Marke eine Stunde oder älter, liegt sie in der Zukunft oder enthält sie keine Unixzeit, gilt sie nicht, damit eine abgebrochene Aktualisierung den Takt nicht dauerhaft stilllegt. Alle Plugins dieser Reihe fragen die Marke mit demselben Block ab. Es wirkt schon beim Update auf diese Fassung, denn der Installer legt die Takte der neuen Fassung vor der Lücke an, und das `preupgrade.sh` der neuen Fassung legt die Marke an. Gemessen in einer Nachstellung des Update-Ablaufs auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Geändert – Befehlsbrücke 1.0.3:** Während einer Aktualisierung legen Wächter und Start der Befehlsbrücke nichts mehr an. Bis 1.0.2 entstanden in der Lücke `befehle/`, die Optionsdateien und die Sperrdatei, bevor die Marke den Start abwies. Gemessen in einer Nachstellung auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Gemeinsames Sprachmodul 1.4.4:** Das Modul bringt einen gemeinsamen Weg mit, die Einstellungen der Sprachausgabe in der Konfiguration zu prüfen: unbekannte Einträge verwerfen, jeden ungültigen Eintrag einzeln nennen und alles mit denselben Sätzen melden. Dieses Plugin ruft diesen Weg nicht auf; an seinem Verhalten ändert sich dadurch nichts. Gemessen auf dem Arbeitsrechner: Abschrift byte-gleich mit der Stammfassung 1.4.4, Abschnitt [ANSAGE] der Sprachdateien um die drei Sätze dieses Wegs ergänzt und gleich der Textdatei 1.4.4 (317 Schlüssel), Syntax unter PHP 7.4 und 8.4; am Gerät nicht gemessen.

## Neu in 1.2.54

- **Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.11 statt 1.2.9:** Neu in 1.2.10 ist, dass ein leerer Wert auch in einem Teil der Sicherung, der nur aus einem einzelnen Wert besteht (etwa einem Zugangsschlüssel in einer eigenen Datei), einen gesetzten Wert nicht mehr überschreibt; er bleibt stehen und wird in der Meldung genannt. Dieses Plugin führt keinen solchen Teil; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4 (3 Vorfassungen zurückgespielt). Am Gerät nicht gemessen.
- **Sicherungsmodul 1.2.11:** Wandelt ein Plugin beim Zurückspielen eine Sicherung aus einer Textdatei um, sagt die Meldung das jetzt mit einem gemeinsamen Satz, und Mängel darin werden in allen Plugins mit denselben Bezeichnungen genannt. Dieses Plugin wandelt keine Textdateien um; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4. Am Gerät nicht gemessen.

## Neu in 1.2.53

- **Verhalten geändert – Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.9 statt 1.2.2:**
  - Eine Sicherungsdatei, die ein Editor mit einer unsichtbaren Markierung am Anfang (UTF-8-BOM) gespeichert hat, wird jetzt gelesen wie ohne sie. Bis 1.2.52 wurde sie als nicht lesbare Sicherung abgewiesen.
  - Einträge der geltenden Einstellungen, die diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand), fallen beim Zurückspielen weiter weg, werden jetzt aber mit ihrem Namen genannt, nie mit ihrem Wert. Bis 1.2.52 fielen sie still weg.
  - Jede unbekannte Einstellung wird in der Meldung genau einmal genannt.
  - Die übrigen Neuerungen der Modulfassungen bis 1.2.9 betreffen Fähigkeiten, die dieses Plugin nicht nutzt; an ihm ändert sich dadurch nichts.
- **Knopf „Dokumentation“:** `plugin.cfg` nennt jetzt `WEBSITE=` mit diesem Repository; LoxBerry übernimmt die Adresse bei der Installation und zeigt sie in der Plugin-Verwaltung als Knopf.
- Sicherungen der früheren Fassungen werden weiter angenommen wie bisher; gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten Knöpfe drückt und 3 Vorfassungen zurückspielt. Am Gerät nicht gemessen.

## Neu in 1.2.52

- **Verhalten geändert – Einstellungen sichern und zurückspielen nach der gemeinsamen Vorlage:** Die Knöpfe im Reiter *Einstellungen* arbeiten jetzt mit demselben Sicherungsmodul (1.2.2) wie die übrigen Plugins dieser Reihe. Für den Anwender ändert sich:
  - **Zurückspielen nur mit Haken:** Zwischen dem Feld für die Sicherungsdatei und dem Knopf „Einstellungen zurückspielen“ steht ein Haken „Ja, die geltenden Einstellungen durch die Sicherung ersetzen“, ab Werk aus. Ohne ihn wird die Datei nicht gelesen und nichts geändert, und die Meldung sagt es. Haken, Text und die Prüfung der hochgeladenen Datei (über das Formular gekommen, höchstens 256 KB) kommen aus dem Modul und sind in allen Plugins dieser Reihe gleich.
  - Eine Einstellung, die diese Fassung nicht kennt, wird nicht übernommen und mit ihrem Namen gemeldet, nie mit ihrem Wert – oben in der Datei und in den Blöcken (Schaltregeln, Benachrichtigung, Sprachausgabe, Regeln für die Ansagen). Die übrigen Einstellungen werden zurückgespielt. Bis 1.2.51 wies ein unbekannter Name die ganze Datei ab.
  - Ein leerer Wert in der Sicherung überschreibt keinen bestehenden; der bisherige Wert bleibt, und die Meldung nennt den Namen. Bis 1.2.51 wies etwa ein leeres MQTT-Präfix die ganze Datei ab.
  - Die Datei trägt jetzt das Kennzeichen `_plugin` = `LoxBerry-Plugin-Spotpreis-aWATTar`. Eine Datei mit fremdem Kennzeichen oder ganz ohne Kopf wird als Ganzes abgewiesen. Sicherungen aus 1.2.16 bis 1.2.51 tragen noch kein Kennzeichen; das Plugin erkennt sie an ihrem Kopf, nimmt sie an, und die Meldung sagt „ältere Sicherung erkannt“. Bis 1.2.51 nahm das Plugin auch eine fremde Datei an, wenn ihre Namen passten.
  - Fehlt in einer Sicherung einer älteren Fassung eine später hinzugekommene Einstellung, behält sie ihren geltenden Wert, und die Meldung nennt sie – jetzt auch `marstek_fremd_beanstanden` und die Regeln für die Ansagen (`ansage_regeln`), die bis 1.2.51 dabei auf die Werkseinstellung gingen (Entscheidung „Ja, behalten“, wie in den anderen Plugins dieser Reihe).
  - Nach dem Zurückspielen sagt die Meldung, dass der gespeicherte Preis- und Regelzustand verworfen wurde und der nächste Lauf ihn neu rechnet.
  - Die Warnung am Knopf „Einstellungen sichern“ (Werte, die das Zurückspielen abweisen würde) entsteht jetzt aus derselben Prüfung wie beim Zurückspielen.
- Unverändert: Eine Datei mit einem unzulässigen Wert ändert gar nichts, und alle Beanstandungen werden genannt. Das Token des Endpunkts gehört in die Datei, das Marstek-Token und die Sprechtoken nicht; eine Datei mit Marstek-Token oder mit einem Token in der Marstek-Adresse wird abgewiesen. Ein leeres Endpunkt-Token lässt das geltende stehen, der Merker „war Anbieter“ für `haus/strompreis` bleibt, die Zweitschrift zieht mit, und die Folgen für MQTT, `haus/strompreis` und die Befehlsbrücke werden wie beim Speichern gezogen.
- Gemessen mit einem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten Knöpfe drückt, mit den Sicherungen aller 36 Vorfassungen von 1.2.16 bis 1.2.51 (alle angenommen); am Gerät nicht gemessen.

## Neu in 1.2.51

- **Schwellen-Push** (ab Werk aus), im Reiter *Einstellungen* unter „Schwellen-Push (unabhängig von den Stunden)“: eine Meldung, wenn der Endpreis unter eine eigene Schwelle fällt, und eine, wenn er wieder über Schwelle + Hysterese steigt – unabhängig von den Stunden der Liste „Ansage und Push je Stunde“ und vom Haken „nur unter der Günstig-Schwelle“, die beide bleiben, wie sie sind. Je Richtung kommt in der Sperrzeit (Vorgabe 60 Minuten) höchstens eine Meldung. Nach dem Einschalten und nach jeder Änderung von Schwelle oder Hysterese wird der Ausgangszustand ohne Meldung übernommen; gemeldet wird ein Wechsel.
- Den Push verschickt wie bisher der Miniserver: neue Felder am Ende der Loxone-Zeile `SCHWELLE_UNTER` (1 = Preis unter der Schwelle), `SCHWELLE_MELDUNG_UNTER` und `SCHWELLE_MELDUNG_UEBER` (je fünf Minuten 1 nach einer Meldung „unter Schwelle“ bzw. „wieder über“); über MQTT `schwelle/unter` (zurückbehalten), `schwelle/meldung_unter` und `schwelle/meldung_ueber`. Einen Benachrichtigungsbaustein an `SCHWELLE_MELDUNG_UNTER` hängen. Die Importvorlage und die Namenstabelle des Reiters *Einbindung in Loxone* führen die drei Eingänge.
- Jede Auslösung steht als Zeile im Protokoll, auch eine gesperrte. Der Reiter *Test* rechnet die Zustandsfolge an einer Preisreihe nach (Unterschreiten, Hysterese, Sperrzeit, Wiederkehr) und prüft, ob der Minutenlauf die Schwelle rechnet und der abgelegte Zustand zum Preis passt.
- Eine Sicherung aus 1.2.50 oder früher schaltet einen eingeschalteten Schwellen-Push beim Zurückspielen nicht ab; die vier neuen Einstellungen behalten dann ihren geltenden Wert.

## Neu in 1.2.50

- Gemeinsames Sprachmodul 1.4.3: Als LoxBerry-Wurzel aus `LBHOMEDIR` gilt für die Sprachausgabe nur noch ein Ordner mit `config/plugins`, `data/plugins` und `config/system/general.json`; bis 1.4.2 genügte `config/system`, und ein Prüfstand oder Rest mit diesem Ordner wurde wie ein LoxBerry gelesen. Auf einem LoxBerry ändert sich nichts.

## Neu in 1.2.49

- „Einstellungen sichern“ nimmt jetzt auch die Regeln der Sprachausgabe „Wann gesprochen wird“ mit. Bis 1.2.48 fehlten sie in der Sicherung; nach dem Zurückspielen galten sie ab Werk. Eine Sicherung aus einer früheren Fassung wird weiter angenommen.
- Der Reiter *Test* nennt diese Einstellung und die Herkunft übernommener Sprechtoken nicht mehr als fremde Schlüssel der Konfiguration.
- Beim Zurückspielen einer Sicherung bleiben übernommene Sprechtoken übernommen.

## Neu in 1.2.48

- Gemeinsames Sprachmodul 1.4.2: Wird eine Ansage bewusst nicht gesprochen (gerade eben schon gesagt, gesperrt oder Ruhezeit), steht das im Protokoll jetzt so – und nicht mehr als Fehler.

## Neu in 1.2.47

- PV-Prognose: Unter der Adresse der PV-Prognose steht ein Link zum Azimut-Werkzeug (azimut.polka-umwelt.de). Dort das Haus im Luftbild suchen und mit „Orthogonales Messen“ am First entlang klicken. Die angezeigte Gradzahl („Abweichung von Süden“, 0 = Süden, Osten negativ, Westen positiv) zählt wie forecast.solar und kommt unverändert an die Stelle „Ausrichtung“ in der Adresse.

## Neu in 1.2.46

- **Update:** Scheitert die Sicherung oder die Marke, bricht das Update ab und die bisherige Fassung bleibt.
- **Sprechtoken:** Ein von Hand eingetragenes Alexa- oder Google-Token wird nicht mehr vom Token des Nachbar-Plugins überschrieben.
- **Sicherung zurückspielen:** Ungültige Regeln der Sprachausgabe in der Datei werden gemeldet und die Datei wird abgewiesen, statt sie still zu übergehen.
- **Planer:** Eine Regel mit Frist läuft jetzt nur noch die bestellte Dauer, sobald die Preise bis zur Frist bekannt sind; vorher lief sie bei steigenden Preisen bis zur Frist durch.
- **Preisabruf:** aWATTar wird deutlich seltener gefragt: ein vollständiger Tag gar nicht mehr, die Preise von morgen erst ab 13 Uhr und dann höchstens alle 15 Minuten.
- **Speicherkopplung:** Läuft der LoxBerry nicht auf Port 80, findet die automatische Adresse das Marstek-Plugin jetzt trotzdem.

## Neu in 1.2.45

- Die Oberfläche zeigt PHP-Fehler nicht mehr im Browser an: Sie verrieten Serverpfade und hätten heruntergeladene Dateien beschädigt.

## Neu in 1.2.44

* **Ansagen auch auf den offenen Dashboard-Tafeln, ab Werk an.** Mit Dashboard ab 0.9.40 und einer offenen Tafel kommt jede Ansage dieses Plugins auch dort an: Gong, Sprache und der Text groß. Ohne Dashboard oder ohne offene Tafel wird das Ziel ohne Fehler übergangen. Ausschalten: Reiter *Einstellungen*, Haken „Auch auf offenen Dashboard-Tafeln ansagen“; ein gespeichertes Aus bleibt. Es gelten dieselben Regeln wie für die Lautsprecher.
* **Gemeinsame Sprachausgabe 1.4.0.** Einstellungen und ein gespeichertes Aus bleiben, wie sie sind; am Gerät ist nichts einzurichten.

## Neu in 1.2.43

**Ab dieser Fassung sind die Sprachansagen ab Werk an, auch nach einem Update, wenn Sie die Ausgabeart nie gespeichert haben.** Eine gespeicherte Einstellung bleibt, wie sie ist, auch „aus“. **Ausschalten:** Reiter *Einstellungen*, Abschnitt Sprachausgabe, Ausgabeart **„aus“** wählen und speichern; das bleibt auch nach jedem weiteren Update aus.

* **Was angesagt wird:** der Preis zu den gewählten Stunden, negativer Börsenpreis, die Preise für morgen, der Monatsbericht. Der Haken „Audioausgabe aktiv“ steht ab Werk an; gespeichert bleibt gespeichert. Ohne gewählte Stunde spricht nur der negative Preis.
* **Wohin:** ab Werk zugleich Loxone Music Server (braucht seine Adresse), Google-Lautsprecher über Chromecast4lox (braucht dort ein Standardgerät oder hier den Namen) und Amazon Echo über Alexa-NG. Ein Ziel, das nicht bereitsteht, wird ohne Fehler übergangen; der Reiter *Test* sagt, was ihm fehlt. Das Sprechtoken der beiden Plugins müssen Sie nicht abschreiben: Es wird übernommen, in der Konfiguration gespeichert und nachgezogen; ein von Hand eingetragenes bleibt.
* **Wann nicht:** Nachtruhe 22 bis 7 Uhr (einstellbar, wird nicht nachgeholt; Dringendes spricht trotzdem), dieselbe Ansage höchstens einmal in 30 Minuten (einstellbar) und solange Loxone das retained MQTT-Thema `haus/ansage/ruhe` auf 1 setzt (das gilt auch für Dringendes). Die Testansage im Reiter *Test* spricht immer.
* **Der Minutenlauf wartet nicht auf Lautsprecher:** Gesprochen wird in einem eigenen Vorgang.
* **Berichtigt:** Die Zeilen der Befehlsbrücke im Protokoll tragen das Wort „Befehlsbruecke“ nur noch einmal. Der Leser der Haus-Themen hat jetzt auch beim Lesen eines Pakets eine feste Frist.


## Neu in 1.2.42

Neues Plugin-Symbol.

## Neu in 1.2.41

Bilder der Einbindung erneuert: Das Bild der Seite „Spotpreis aWATTar Werte“ zeigt die neu angeordnete Seite. Sonst keine Änderung gegen 1.2.40.

## Neu in 1.2.40

Pflegefassung der Nachtwelle (29.10.2026), ohne Änderung an Preisen; die Ansagen können jetzt an mehrere Lautsprecher
gleichzeitig gehen:

* **Befehlsbrücke 1.0.2** (gemeinsame Stammfassung): Die Vorlage „Spotpreis aWATTar MQTT-Befehle“
  (`VQ_spotpreis_mqtt.xml`) kommt jetzt mit Windows-Zeilenenden (CRLF) wie die Ausfuhren der Loxone Config. Titel,
  Adresse und Befehle sind unverändert, ein Neuimport ist nicht nötig.
* **Sprachausgabe 1.2.1** (gemeinsames Modul): Sichtbar neu sind der Hinweis unter dem Feld „Sprache“, die Bezeichnung
  „Amazon Echo (Alexa-NG)“ in der Auswahl und die Tabelle der weiteren Ausgabeziele (nächster Punkt).
* **Mehrere Lautsprecher gleichzeitig (Sprachmodul 1.2.1):** Unter der Ausgabeart (jetzt „Ziel 1“) nimmt die Tabelle
  *Weitere Ausgabeziele (gleichzeitig)* bis zu fünf weitere Ziele auf – etwa Google-Lautsprecher (Chromecast 4 Lox NG)
  in einem Raum und Amazon Echo (Alexa-NG) in einem anderen neben dem Loxone Music Server. Die Ansage geht an alle
  eingeschalteten Ziele zugleich (eine Ansage dauert so lange wie das langsamste Ziel, höchstens 10 s, mit Sonos 30 s);
  scheitert eines, sprechen die anderen. Protokoll und Reiter Test nennen jedes Ziel, im Reiter Test gibt es je Ziel
  eine Testansage. Die bestehende Einstellung ist unverändert Ziel 1; ohne weitere Ziele verhält sich alles wie in
  1.2.39. Antwort an Loxone, MQTT-Themen und Brückenbefehl `ansage` bleiben, wie sie sind.
* **Vor einem Zurückgehen** auf 1.2.39 oder älter die weiteren Ziele entfernen: ältere Fassungen kennen die Liste nicht
  und fielen beim Laden auf die Werkseinstellung der Sprachausgabe zurück.
* **Reiter Test:** *Testansage* und *Preise für morgen* sprechen wie bisher die echte Preisansage – jetzt an alle Ziele;
  die Knöpfe *Testansage an Ziel n* daneben sprechen den festen Testsatz der Sprachausgabe nur an diesem Ziel.
* **Kopf, Zeile MQTT:** Groß steht weiter der Schalter dieses Plugins, klein darunter jetzt der Autostart des
  MQTT-Gateways (ein/aus, „nicht feststellbar“ ohne MQTT-Abschnitt in der LoxBerry-Konfiguration) – wie in den
  übrigen Plugins.
* **Anbieterregel für `haus/strompreis`** (gemeinsames Stück `haus_anbieter.php`, wie Spotpreis Tibber 0.9.33):
  Nur EIN Spotpreis-Plugin im Haus sendet die Strompreise an andere Plugins. `haus/strompreis/anbieter` trägt
  jetzt immer `awattar`, auch ohne Preise. Ist schon ein anderes Plugin Anbieter, wartet diese Installation; der
  neue Knopf „Diese Installation soll Anbieter sein“ (Reiter MQTT) übernimmt. Wird aWATTar so abgelöst, hört es
  selbst auf und räumt die Themen des anderen beim Ausschalten oder Deinstallieren **nicht** mehr ab (bis 1.2.39
  geschah das auch dann, wenn inzwischen ein anderer sendete). Wer bisher schon Anbieter war, bleibt es.

## Neu in 1.2.39

**Strompreis für andere Plugins (haus/strompreis).** Mit dem Haken „Strompreis an andere Plugins geben“ (Reiter MQTT,
ab Werk aus, wirkt nur mit MQTT) wird das Plugin **Anbieter** des Haus-Themas `haus/strompreis` (Regeln/07 Nr. 15):
`vorschau` (Endpreise ab der laufenden Stunde lückenlos, höchstens 36, `;`-getrennt), `ab`, `raster` 3600,
`aktuell`, `anbieter` awattar – zurückbehalten – und `zaehler` je Minutenlauf (nicht zurückbehalten). Endpreis wie
im Plugin gezeigt (Netzentgelt, Abgaben, Aufschlag, USt; ohne Grundpreis). Ohne Preise stehen `-` bzw. -1 darin.
Gesendet über eine kurze Sitzung direkt am Broker (bei Änderung, voll nach Start/Update/Einschalten und alle 30
Minuten); beim Ausschalten, beim Zurückspielen und bei der Deinstallation räumt das Plugin die fünf Themen mit
Rücklesen ab – nur, wenn diese Installation Anbieter ist oder war. Nur **ein** Spotpreis-Plugin im Haus darf
Anbieter sein. Abnehmer sind Marstek Venus E und Anker SOLIX.

**Speicherstand aus dem Haus (haus/speicher).** Mit „Speicherstand vom Speicher-Plugin übernehmen“ (Reiter
Einstellungen, ab Werk aus) nimmt der Fahrplaner den Speicherstand für die SoC-Grenzen seiner Schaltregeln vom
Speicher-Plugin (z. B. Marstek Venus E) statt über eine eigene Adresse. Gelesen werden nur `soc` und `zaehler`, über
einen abgekoppelten Leser, der bis 65 s auf den Zähler wartet. Schweigt die Quelle länger als 2 Minuten, gilt die
Speicher-Adresse (falls eingetragen); der Reiter Test sagt es.

**Befehle aus Loxone über MQTT.** Die Befehlsbrücke 1.0.1 nimmt `ansage`, `ansage_morgen`, `testpush` und `abruf`
(Bestellung beim nächsten Minutenlauf, höchstens alle 5 Minuten) unter `<präfix>/befehl/…` an – Haken „Befehle über
MQTT annehmen“ im Reiter MQTT, ab Werk aus. Tabelle und Vorlage im Reiter Einbindung. Der HTTP-Endpunkt und die
Brücke rufen dieselbe Funktion; die Antworten von `?say=1`, `?saytomorrow=1`, `?ptest=1` tragen jetzt `;GESPERRT=0|1`
(Bremse: Ansagen 20 s, Test-Push 10 s, Abruf 60 s).

**HTTP-Lesezweig abschaltbar (`endpunkt_ein`).** Nach einem Update bleibt alles, wie es war (an); bei einer
Neuinstallation ist der Lesezweig für Loxone aus (403 `GRUND=ENDPUNKT_AUS`) – neue Anlagen holen die Werte über
MQTT. Ausgelöste Aufrufe und `?selftest=1` bleiben mit Token erreichbar. Schalter im Reiter Einbindung unter
„Bestehende Anlagen: HTTP-Endpunkt“.

**Berichtigt.** Der Monatsbericht am Ersten nennt den richtigen Vormonat (bisher den Vor-Vormonat); die Monatswerte
des laufenden Monats stehen am Ersten bis 23:50 auf 0 statt auf dem Vormonat. Kein Minutenlauf während eines
Updates. CO₂-Stundenwerte nach Zeitstempel (Zeitumstellung). Fremde JSON-Adressen höchstens 1 MB, ohne Umleitung.
Abo-Datei des Gateways V1 wird gepflegt. Protokoll leeren nur mit Häkchen. cron.01min legt den Protokollordner an.
Hilfelink auf die Wiki-Seite. Sprachausgabe 1.1.4 mit Sonos4Lox und SonoX (SonoX schickt Ansagetexte an Google).
Neu: `bin/healthcheck` für die LoxBerry-Systemprüfung.

## Neu in 1.2.38

Die Werte gehen jetzt über MQTT an Loxone – für neue Anlagen der Hauptweg. Der HTTP-Endpunkt bleibt für bestehende
Anlagen unverändert erreichbar.

* **Namenstabelle statt Vorlage:** Für die Werte über das MQTT-Gateway gibt es keine Importvorlage. Der Reiter
  „Einbindung in Loxone“, Schritt 2, nennt alle bis zu 93 Namen (`spot_awattar_cur`, `spot_awattar_regel_1_aktiv` …)
  mit Kopierknopf, Bedeutung, Einheit/Bereich: je Wert in Loxone Config einen einfachen „Virtuellen Eingang“ mit
  genau diesem Namen anlegen, „Als Digitaleingang verwenden“ nicht aktivieren (LoxBerry-Anleitung zum MQTT-Gateway).
  Der am Miniserver hinterlegte LoxBerry-Benutzer braucht Rechte auf die Eingänge. Wer die Seiten aus dem
  LoxBerry-Plugins Musterprojekt kopiert, bekommt die Eingänge mit. Der Vorlagenknopf heißt jetzt „Vorlage für Loxone
  Config erzeugen (HTTP)“ und dient bestehenden Anlagen.
* **24 neue Themen `spot_awattar/stunde/0/ct` … `/23/ct`:** die Endpreise von heute je Stunde (wie bei Spotpreis
  Tibber), nur mit Stundenprofil „absolut“ oder „beides“. Fehlt eine Stunde, steht dort der Tageshöchstpreis.
  Für morgen und „relativ“ gibt es kein Thema.
* **Reiter „Einbindung in Loxone“ neu geordnet:** Schritt 1 MQTT einschalten, Schritt 2 Virtuelle Eingänge anlegen
  (Namenstabelle), Schritt 3 Gateway – unter Fassung 1 das Abo `spot_awattar/#`, unter Fassung 2 die Liste der
  anzuhakenden Datenpunkte (dieselben wie in der Namenstabelle; keiner braucht „Zurücksetzen nach Senden“). Der
  Abschnitt „Energiemanager“ nennt zuerst die Gateway-Namen, die HTTP-Namen darunter. Der Satz zu V2 sagte bisher, das Gateway
  erkenne die Themen von selbst – berichtigt. Die HTTP-Schritte stehen unter „Für bestehende Anlagen: HTTP“.
* **Fünf Musterprojekt-Seiten über MQTT:** Tabellen wortgleich mit dem Musterprojekt (Typ „Virtueller Eingang“, Namen
  `spot_awattar_…`, wie das MQTT-Gateway sie vergibt), neue Bilder. Seite „Werte“: Tagesvorschau mit den Zahlen im Pushtext, Schalter
  „Tagesvorschau-Push aus“ und Taste „Tagesvorschau jetzt senden“ (Nr. 30–41; Nr. 20 entfällt – wer sie gebaut hat,
  löscht sie). Seite „Stundenprofil“: zweite Neuberechnung um 00:35 und der Hinweis „keine Preise für heute“
  (Nr. 28–30).
* **Verhalten (beide Wege):** `MINH`/`MAXH` bzw. `minh_morgen`/`maxh_morgen` stehen auf -1, solange die Preise für
  morgen fehlen (bisher 0 = „0 Uhr“); in den Vorlagen MinVal -1. `WPNEXT`/`wp_next` nimmt bei fehlendem Preis
  denselben Ersatz wie `NEXT` (bisher 0, sah wie die billigste Stunde aus).
* **Verhalten (MQTT):** `plan/soc` geht ohne Speicherquelle als -1 hinaus, `plan/pv_prognose` ohne Prognose als 0
  (bisher gar nicht – Loxone zeigte Speicher 0 %). Ohne Preise für heute gehen zusätzlich `level`, `rank` und
  `rankd` als -1 hinaus, damit Freigaben sofort abfallen; die Preise bleiben stehen. HTTP antwortet dann wie bisher
  mit 503.
* **Stundenpreise jede Stunde frisch:** Die 24 Stundenthemen gehen beim ersten Lauf jeder vollen Stunde unverändert
  hinaus (dazu wie alle Werte mit dem vollen Satz alle 30 Minuten) – der Spotpreis-Optimierer benutzt nur Preise,
  die in der laufenden Stunde aktualisiert wurden. Unter Gateway V2 die Stundenthemen als „Noncached“ anhaken; die
  Hakenliste kennzeichnet sie mit „[Noncached]“.
* **Selbstprüfung:** neue Zeile „Stehen unter Gateway V2 die Haken (Stundenthemen ‚Noncached‘)?“ (liest
  `config/system/subscriptions.json`).
* **Umstieg:** Wer auf MQTT umsteigt, legt die Virtuellen Eingänge nach der Namenstabelle an (oder kopiert die Seiten
  des Musterprojekts) und hakt unter Gateway V2 die Datenpunkte an. Wer beim HTTP-Behälter bleibt, muss nichts tun;
  nur wer MINH/MAXH auf -1 prüfen will, setzt dort MinVal -1 (oder liest die HTTP-Vorlage neu ein – dann aber alle
  Leitungen neu ziehen).
* Nicht am Gerät angesehen; gerendert unter PHP 7.4, 8.4 und 8.5.

## Neu in 1.2.37

Reiter „Einbindung in Loxone“, Schritt 4: fünf Seiten aus dem LoxBerry-Plugins Musterprojekt statt der bisherigen
Liste.

* **Fünf Seiten mit Bild und Schritt-für-Schritt-Anleitung:** „Spotpreis aWATTar“ (läuft das Plugin, Preis jetzt,
  Push), „Spotpreis aWATTar Steuerung“ (die vier Schaltregeln, abgesichert gegen einen stehenden LoxBerry),
  „Spotpreis aWATTar Werte“ (heute, morgen, günstigstes Fenster, Fahrplaner), „Spotpreis aWATTar Freigaben und
  Tarif“ (Preisfreigaben, Hochpreis-Sperre, Strommix, Tarifvergleich, §14a) und „Spotpreis aWATTar Stundenprofil“
  (Loxone-Baustein Spotpreis-Optimierer im Modus „Absolut“ mit SPOT_PH00 bis SPOT_PH23). Je Seite ein Kasten
  „So übernehmen Sie diese Seite“, die Baustein-Tabelle (eine Zeile je Baustein, wortgleich mit dem Musterprojekt),
  Hinweise, ein Bild aus Loxone Config und der Link auf die Projektdatei
  (<https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt>).
* **Berichtigt gegenüber der alten Liste:** Die Schwellwertschalter an digitalen Eingängen (Meldefenster, Push,
  Test-Push, negativer Preis, Preise morgen, Ökostrom) entfallen – sie gaben bei jeder Abfrage einen kurzen Impuls
  und damit eine Meldung alle 300 s. „Strom ist günstig“ und „Fenster läuft“ sind jetzt „Gleich“-Bausteine: der
  invertierte Schwellwertschalter schaltete bei -1 (keine Preise, kein Fenster) ein. Die Ausfallerkennung prüft den
  Laufzähler SPOT_LAUF mit einer Analogwertvalidierung statt einer Zeitformel an SPOT_TS. Monatsimpuls und
  „Push-Sammler“ entfallen, der Taster wird ein Schalter „Start bei günstigem Strom (aWATTar)“. Typnamen wie in
  Config (Status, Virtueller HTTP-Eingang-Befehl, Impuls um). Wer die alte Liste nachgebaut hat: Push-Kette und
  Freigaben nach den neuen Seiten umbauen.
* **Analogwertvalidierung:** Config legt den Eingang En negiert an – Haken bei ‚En‘ im Eigenschaftsfenster
  entfernen, sonst kommt die Konstante 1 als 0 an und die Ausfallmeldung löst nie aus.
* **Vorlage:** Die Kommentare der Befehle (in Config der Kachelname) kommen aus der Sprachdatei – bei englischer
  Oberfläche englisch. Titel, Befehlserkennung und Grenzen sind unverändert; eine schon importierte Vorlage muss
  nicht neu eingelesen werden.
* Der Hinweis zur Test-Pushnachricht im Reiter Test nennt Schritt 4, Seite „Spotpreis aWATTar“ (statt „Schritt 4a“).
* Sonst kein Verhalten geändert. Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.2.36

Baustein-Liste in der Schreibweise des Leitungswerkzeugs, gemeinsame Sprachausgabe 1.1.2.

* **Baustein-Liste (Reiter Einbindung in Loxone, Schritt 4):** Die Befehle des virtuellen HTTP-Eingangs
  tragen in der Spalte „Eingänge verbinden mit“ jetzt „– (Befehl unter #1)“: Sie haben keinen Eingang,
  sie liegen unter #1. An den Statusbausteinen heißen die Eingänge `V1`, `V2`, `V3` wie in Loxone
  Config. Gleiche Bausteine, gleiche Verbindungen.
* **Sprachausgabe: Werksart vom Modul.** Ab Werk spricht das Plugin über den Loxone Music Server. Das
  sagt jetzt das Modul selbst: „Loxone Music Server (ab Werk)“ in der Auswahl und der Hinweis, dass erst
  gesprochen wird, wenn die Angaben eingetragen sind. Die beiden eigenen Sätze der Linie sind gestrichen.
* **Sprachausgabe 1.1.2:** gemeinsames Modul und Abschnitt [ANSAGE] mit 157 Sätzen. Dazu aus dem Modul:
  Zeichenzahl bei kaputtem UTF-8 in Zeichen, die Meldung „Port abgewiesen“ nennt das Feld nicht mehr
  doppelt, ein Satz statt der rohen Kennung bei einem unbekannten Eintrag im Block der Sprachausgabe.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.2.35

Kopf wie alle Hausplugins: Statusübersicht über den Reitern, Zusammenfassung oben im ersten Reiter.

* **Statusübersicht über den Reitern:** Dienst („ohne Dienst“ – der Cron holt jede Minute), ob die Preise
  für heute geladen und für morgen schon veröffentlicht sind, Preiszone und ob MQTT eingeschaltet ist – aus
  Werten, die die Seite ohnehin liest, ohne eigene Abfrage.
* **Zusammenfassung** des Plugins in einem grünen Kasten oben im Reiter Einstellungen.
* Nur Oberfläche; gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 1.2.34

Sprachausgabe in Hausform (Entscheidung 40, Stufe 2). Gemessen unter PHP 7.4 und 8.5 gegen Attrappen
(Music Server, MusicServer4Home, eigene Vorlage, Alexa-NG, Chromecast 4 Lox NG); nicht am Gerät und nicht an
einem echten Lautsprecher.

* **Einstellungen der Sprachausgabe** kommen jetzt aus dem gemeinsamen Baustein der Plugins dieses Hauses.
  Neu wählbar ist die Ausgabeart „aus“; ab Werk bleibt es beim Loxone Music Server (mit leerer IP spricht er
  nicht). Alexa-NG hat jetzt ein eigenes Feld für die Lautstärke (leer = Ansagelautstärke von Alexa-NG).
* **Adresse und Vorlage müssen im Heimnetz liegen** (private IPv4-Bereiche, Namen ohne Punkt oder mit
  `.local`, `.lan`, `.home`, `.fritz.box`, `.intern` …). Eine Adresse im Internet wird beim Speichern
  beanstandet, beim Zurückspielen abgewiesen und vor jedem Senden noch einmal geprüft.
* Sprache genau zwei Buchstaben, Zonen als Zahlen mit Komma (je wahlweise `~Lautstärke` 1 bis 100),
  Lautstärken 1 bis 100 oder leer, Vorlage höchstens 500 Zeichen. Bei einer Beanstandung wird nichts
  gespeichert, die Eingaben bleiben im Formular stehen.
* **Testansage nur noch als Knopf (POST) im Reiter Test**, für den aktuellen Preis und für die Preise von
  morgen; ein Neuladen der Seite spricht nicht noch einmal. Die beiden Verweise auf `spot.php?say=1` und
  `?saytomorrow=1` im Reiter Test sind entfallen – der Endpunkt selbst ist für Loxone unverändert.
* Die Prüfzeile „Sprachausgabe“ im Reiter Test steht, sobald eine Ansage eingeschaltet ist, und nennt das
  Ergebnis der letzten Ansage. Ins Protokoll kommt je Ansage eine Zeile mit Art, Ergebnis, Zeichenzahl und
  HTTP-Code – nie der Text, nie ein Sprechtoken.
* Baustein-Liste: die Spalte „Eingänge verbinden mit“ in der Form `I1 = #N, I2 = #M` (für das
  Leitungswerkzeug).
* Gemeinsame Dateien: Fahrplaner `planer.php` 1.1.9 (ein direkter Aufruf über den Webserver bekommt 403),
  Sprachmodul 1.1.1.

**In Loxone:** nichts zu tun. Die Antwort auf `?say=1` bleibt `SAY;OK=…;TEXTLAENGE=…`.

## Was 1.2.33 behebt

Gemeinsame Sprachausgabe, Ansagetext nicht mehr im Protokoll (Entscheidung 40, Stufe 1).
Gemessen an Attrappen für Alexa-NG, Chromecast 4 Lox NG,
Music Server, MusicServer4Home und eine eigene Vorlage, unter PHP 7.4 und 8.5, je ohne und mit php-curl. Nicht am
Gerät, nicht an echten Lautsprechern.

* **Der Ansagetext steht nicht mehr im Protokoll.** Bisher stand er dort beim Music Server, bei
  AudioServer4Home und bei einer eigenen Vorlage im Wortlaut; bei Alexa-NG und Google-Lautsprechern stand schon
  nur die Länge. Jetzt steht bei allen Ausgabearten nur die Länge, etwa „Ansage gesendet: 91 Zeichen -> OK“.
* **Die Antwort auf `?say=1` und `?saytomorrow=1` nennt nur noch die Länge des Texts.** Statt
  `SAY;OK=1;TEXT=<Ansage>` kommt `SAY;OK=1;TEXTLAENGE=91`. `OK=` bleibt, wie es war.
* **Beim Original-Audioserver bleibt `TEXT=`.** Dort gibt Loxone den Text selbst über den Textgenerator aus und
  braucht ihn deshalb in der Antwort.
* Music Server, AudioServer4Home und eigene Vorlage: Eine Weiterleitung (HTTP 3xx) wird nicht mehr verfolgt und
  gilt nicht als „gesendet“. Gesendet ist eine Ansage nur noch bei HTTP 2xx.
* Neue Datei `webfrontend/html/sprachausgabe.php`: die gemeinsame Sprachausgabe des Hauses (Fassung 1.0.2), in
  allen Linien mit Sprachausgabe byte-gleich.
* **Unverändert:** Einstellungen, Feldnamen, gespeicherte Werte und die Sicherungsdatei. Sicherungen aus 1.2.20
  und 1.2.30 (beide ohne Alexa-NG und Google-Lautsprecher) lassen sich weiter zurückspielen; die hinterlegten
  Sprechtoken bleiben dabei stehen.

**In Loxone:** Wer aus der Antwort den Text `TEXT=` gelesen hat, liest jetzt `TEXTLAENGE=` (außer beim Original-Audioserver).

## Was 1.2.32 behebt

Fahrplaner nur mit 12 Preisstunden, Baustein-Liste in einer Tabelle (Planer-30, Entscheidung 30, X-8).
Gemessen am Fahrplaner-Selbsttest (195 Fälle) und mit Proben abends/morgens unter PHP 7.4 und 8.5; nicht am Gerät.

* **Fahrplaner 1.1.8:** Die Schaltregeln „günstigste Stunden“ und „Fenster“ entscheiden im gemeinsamen Fahrplaner jetzt selbst nach Entscheidung 30. Solange weniger als 12 künftige Preisstunden bekannt sind, stehen sie auf 0, mit dem Grund „zu wenige künftige Preisstunden“. Eine solche Regel belegt dann auch kein Leistungsbudget mehr; eine nachrangige Regel (etwa „Schwelle“) bekommt es. Die Zahl 12 steht an einer einzigen Stelle (`PLAN_RANG_MIN_STUNDEN`).
* **PV-Prognose:** Eine Antwort mit unendlich großen oder negativen Werten wird ganz verworfen und gemeldet („Die Quelle liefert unbrauchbare Zahlen …“). Bisher ließ ein solcher Wert den Zwischenspeicher nicht mehr schreiben. Ein Lastgang darf weiterhin negative Werte enthalten; sie werden wie bisher einzeln verworfen.
* **Einbindung in Loxone, Schritt 4:** Die Baustein-Liste ist jetzt eine einzige nummerierte Tabelle (#, Baustein, Name, Parameter, Eingänge) statt sieben Teiltabellen. Alle Eingänge und Befehle der Importvorlage, die sie benutzt, stehen als eigene Zeilen darin. Jedes UND und ODER hat höchstens zwei Eingänge. Der Monatsbericht kommt ohne Analogspeicher aus.

## Was 1.2.31 behebt

Durchgang mit vier Prüfern (Befunde: `Pruefung-Durchgang-2026-09-29/aWATTar_BEFUNDE_UND_VERBESSERUNGEN.md`, Entscheidungen 1, 8, 16, 19, 25, 26 und 30).
Gemessen mit Attrappen für aWATTar, Marstek, Broker, Gateway, Alexa NG und Chromecast 4 Lox NG unter PHP 7.4, 8.3 und 8.5 sowie im Installer-Prüfstand; nicht am Gerät.

* **Rang nur mit genug Preisen (Entscheidung 30):** Sind weniger als 12 künftige
  Stunden bekannt (z. B. abends, wenn die Morgenpreise fehlen), meldet der Rang `-1`,
  die Regeln „günstigste Stunden“ und „Fenster“ schalten nicht, und die
  Marstek-Kopplung lädt nicht. Bisher galt dann die teure Abendstunde als „Rang 1“.
  **In Loxone:** Bedingungen auf den Rang als „≥ 1 und ≤ N“ schreiben, nicht nur „≤ N“.
* **Kein 0 ct bei Ausfall:** Fällt der Abruf aus, gehen über MQTT keine Preise als 0 ct
  mehr hinaus, nur `ok` und die Regelzustände. CO2-Werte veralten nach einer Stunde.
* **Endpunkt** `spot.php` antwortet nur noch aus dem Zwischenspeicher (vorher bis 44 s
  bei hängender Gegenstelle); `?refresh=1` bestellt einen Abruf beim nächsten Minutenlauf.
* **Speichern:** PRG, bei einer Beanstandung wird nichts gespeichert, die Eingaben kommen
  markiert zurück, nichts wird still geklemmt (auch nicht die Marstek-Stunden/-Leistung).
  Zurückspielen prüft jeden Wert; „Einstellungen sichern“ warnt. Bei voller Platte wird
  nicht mehr „gespeichert“ gemeldet.
* **Oberfläche:** Die Reiter „Kostenvergleich“ und „Logdateien“ sind wieder sichtbar; der
  Reiter Einbindung zeigt die Adressen mit Token.
* **MQTT:** Präfixwechsel und „MQTT aus“ räumen die alten Themen ab; die Themenliste nennt
  alle Themen mit Spalte „retained“; bei Altlasten werden nur die betroffenen Themen
  erneut gesendet.
* **Sprachausgabe:** neue Ausgabearten Alexa-NG und Google-Lautsprecher (Chromecast 4 Lox
  NG), ab Werk nicht gewählt, je eigenes Sprechtoken.
* **Installer:** Neuinstallation übernimmt keine liegengebliebenen Konfigurationen oder
  Sicherungen mehr (`.alt`); ein Update kurz vor Mitternacht löscht die Preishistorie nicht
  mehr; zwei Installationen sperren sich nicht mehr gegenseitig.

## Was 1.2.30 behebt

Energie-1 Teil C2 und eine Sicherheitsberichtigung (Verbesserungsliste `Pruefung-Durchgang-2026-09-29/VERBESSERUNGEN_OFFEN.md`, Entscheidung 25).
Gemessen mit einer Marstek-Attrappe unter PHP 7.4, 8.3 und 8.5; nicht am Speicher.

* **Sicherheit:** Eine zurückgespielte Sicherung mit dem Endpunkt-Token als Liste
  oder in fremder Form wird abgewiesen; bisher öffnete sie den Endpunkt
  (`?token=Array` lieferte die volle Zeile), ebenso ein leeres Token. Ein
  kaputtes Token in der Konfiguration ergibt jetzt 403 `GRUND=TOKEN_KAPUTT`.
* **Kopplung zum Marstek (ab Werk aus) berichtigt:** Das Marstek-Token steht in
  einem eigenen Feld (wie ein Kennwort behandelt). Bis 1.2.29 ging der Sollwert
  ohne Token hinaus und wurde still mit 403 abgewiesen. Außerhalb der günstigen
  Stunden sendet die Kopplung nichts mehr (bisher jede Minute `p=0`, das den
  Sollwert aus Loxone überschrieb). HTTP-Code und Antwort stehen im Protokoll und
  im Reiter Test; der Knopf dort fragt nur den Selbsttest des Marstek.
* Die Kopplung meldet sich beim Marstek als `von=awattar` (Schreiber-Wache ab
  Marstek 1.1.19). Ein Hinweis „Zweite Hand“ erklärt: Wer den Marstek aus Loxone
  führt, lässt die Kopplung aus.
* Eingeschaltet ohne Token oder ein Token in der Adresse wird beim Speichern
  beanstandet; die Sicherung enthält das Marstek-Token nie.

## Was 1.2.29 behebt

Die Rückfrage beim Broker, ob früher zurückbehaltene Werte (`ok`, `morgen_ok`,
Monatswerte) noch dastehen, liest jetzt die Antwort auf das Abonnement (SUBACK).
Lehnt der Broker das Lesen ab (Rückgabe 0x80, etwa durch eine Zugriffsregel) oder
antwortet er nicht zu jedem Thema, gilt er als „nicht zu fragen“: kein Merker „vom
Broker bestätigt“, die Altwerte werden weiter unmittelbar vor dem gültigen Wert
gelöscht, und die Deinstallation leert, statt „nichts zu leeren“ zu melden. Bis
1.2.28 galt eine Ablehnung als „nichts belegt“ (gemessen in WSL,
`Pruefung-Spotpreis-aWATTar-1.2.29`, Fälle S3, S4, S7, S9, S11).

## Was 1.2.28 behebt

Nachlese vom 24.09.2026 nach den Entscheidungen des Hausherrn zu Retain (18. und 19.09.2026)
und den Hausregeln zu Wurzelsuche und Pfaden. Jeder Punkt ist in WSL am Prüfstand
`Pruefung-Spotpreis-aWATTar-1.2.28` gemessen (81 Fälle: vor der Änderung 50 rot, danach 0) —
nicht am Gerät und nicht an einem echten Broker.

### Zurückbehalten nur noch, was eingestellt ist

`ok`, `morgen_ok`, `dyn_monat`, `diff_monat`, `euro_monat` und `shift_jahr` gingen seit 1.2.24
zurückbehalten (retained) hinaus. Alle sechs werden allein durch den Lauf der Uhr falsch:
`ok` („für heute liegen Preise vor") und `morgen_ok` um Mitternacht, die drei Monatswerte zum
Monatswechsel, `shift_jahr` (aus den letzten sieben Tagen) jeden Tag; `ok` ist dazu eine
Aussage des Plugins über den eigenen Abruf. Stand der Minutenlauf still, bekam der Miniserver
diese Werte nach jedem Neustart von Broker oder Gateway trotzdem wieder. Sie gehen jetzt
flüchtig hinaus. Zurückbehalten bleiben `fix`, `audio`, `push`, `plan/budget` und
`plan/budget2` — Einstellungen, die gelten, bis sie geändert werden.

Die Altwerte räumt das Plugin einmal ab. Es fragt den Broker (mit der Anmeldung aus der
LoxBerry-Konfiguration), welche der sechs Themen noch zurückbehalten stehen, und schickt für
jedes unmittelbar vor dem neuen Wert eine leere Nachricht. Erst wenn der Broker bestätigt, dass
keines mehr dasteht, legt es einen Merker im Datenordner ab und fragt nicht mehr. Ist der Broker
nicht zu fragen, wird vor jedem Senden gelöscht, und das Protokoll sagt es einmal je Stunde.

**Wer die sechs Werte in Loxone nutzt:** nach einem Neustart von Broker oder Gateway fehlen sie,
bis sie sich ändern oder der volle Satz hinausgeht (halbstündlich).

### Die Deinstallation räumt den Broker ab

Bis 1.2.27 blieben die zurückbehaltenen Themen nach dem Deinstallieren im Broker stehen; der
Kommentar im Skript behauptete sogar, das Plugin setze kein Retain. Jetzt leert die
Deinstallation alle Themen, die die Linie je zurückbehalten gesendet hat, unter dem
eingestellten Präfix, und liest beim Broker nach, ob sie fort sind. Themen unter einem früher
eingestellten Präfix bleiben stehen; das Skript sagt, wie man nachsieht.

### Wurzelsuche und Pfade

- Die LoxBerry-Wurzel gilt nur noch, wenn dort `config/system/general.json` liegt. Vorher nahm
  die Suche einen Ordner mit `config/plugins` und `webfrontend` — wie ihn ein Prüfstand auf
  einem Arbeitsrechner hinterlässt — für einen LoxBerry, und der Minutenlauf schrieb dort.
- Ein ausgepacktes Archiv unterhalb einer echten Wurzel benutzt nicht mehr Konfiguration, Daten
  und Protokoll der Anlage, und `bin/cron.php` steigt dort mit einer Meldung aus. Die Anlage gilt
  nur, wenn die Bibliothek dort installiert liegt oder `LBHOMEDIR` und `LBPPLUGINDIR` gesetzt
  sind. Ohne Wurzel bleiben Zwischenspeicher, Daten und Protokoll im Archiv — vorher lagen sie in
  `/tmp/spotpreis`, dem Ordner der installierten Anlage.
- Keine Pfade mehr ab der Laufwerkswurzel und kein fest verdrahteter Systempfad: Sprachdateien,
  Fassungsanzeige, die Oberflächendatei der Selbstprüfung und die Suche nach der Bibliothek in
  `bin/cron.php` und `htmlauth/index.php` nehmen nur noch die eigenen Dateien oder die der
  Anlage.
- `postinstall.sh`, `preupgrade.sh`, `postupgrade.sh` und `uninstall` suchen die Wurzel ebenso
  und warnen, statt ab der Laufwerkswurzel anzulegen oder in einem fremden Baum zu löschen.
- Die Oberfläche brach ohne `LBHOMEDIR` ab (eine Funktion wurde vor ihrer Definition
  aufgerufen); sie nimmt die Pfade jetzt aus der Bibliothek.
- Die Loxone-Vorlage einer Zweitinstallation (`spotpreis_01`) trug die Adresse der ersten
  Installation; jetzt die eigene.
- Aus einem ausgepackten Archiv fand die Selbstprüfung ihre eigene Oberflächendatei nie (falscher
  Pfad) und meldete „Formulare" und „Reiter" als nicht feststellbar.

### Rechte und Zwischenspeicher

- Eine beiseitegelegte kaputte Konfiguration (`spot.json.kaputt.*`) bekommt die Rechte 0600.
- Die Oberfläche legte eine fehlende `spot.json` aus der Zweitschrift mit 644 an. Diese eigene
  Heilung ist entfallen; die Bibliothek heilt ohnehin, mit 0600.
- Die Deinstallation einer Zweitinstallation löscht `/tmp/spotpreis` nur noch, wenn keine
  Installation `spotpreis` daneben lebt.

### Die Sicherung wird nach Inhalt zurückgespielt

`postinstall.sh` und `postupgrade.sh` holten die Zweitschrift der Einstellungen nur zurück, wenn
`spot.json` leer war oder `{}` enthielt, und sahen die Zweitschrift selbst gar nicht an. Eine
abgeschnittene, kaputte oder nur mit Vorgaben gefüllte `spot.json` galt als vorhanden, die heile
Zweitschrift blieb liegen; eine kaputte Zweitschrift wurde über `{}` kopiert. Jetzt zählt der
Inhalt: zurückgespielt wird nur, wenn `spot.json` weder ein Aktionstoken noch eine vom Werk
abweichende Einstellung trägt und die Zweitschrift eines von beiden. Die verdrängte Datei bleibt
als `spot.json.kaputt.<Zeit>` (Rechte 0600) liegen.

### Kein Fehler

Einen Dienst gibt es in dieser Linie nicht, nur den Minutenlauf; argumentweise
Diensterkennung, `pgrep`/`kill` und Healthcheck entfallen. Warnungen `Undefined array key`
traten nicht auf (MQTT aus, ohne UDP-Port, mit Port).

## Was 1.2.26 behebt

Gemessen am 17.09.2026 gegen die Hausregeln (Stand 17.09.) und am Gerät
(installiert 1.2.25). Jeder Punkt ist auf dem Prüfstand zweimal gemessen:
auf 1.2.26 vor der Änderung rot, danach grün, unter PHP 7.4 und 8.4.

### Ein Aufruf ohne Anmeldung legte die Konfiguration an

`spot.php` ist ohne Anmeldung erreichbar. Fehlte `spot.json`, schrieb schon
ein **abgewiesener** Aufruf (HTTP 403) die Datei mit Vorgaben — und legte
damit fest, was der Hausherr später vorfindet. Der Endpunkt liest jetzt nur
noch; die Zweitschrift wird im Speicher gelesen, geschrieben wird nichts.

### Die Konfiguration am Gerät war nie vervollständigt

Am Gerät standen **35 von 59** Schlüsseln in `spot.json` — die Datei stammt
vom 26. Juli, die 24 später hinzugekommenen Schlüssel galten nur im Speicher.
Der Minutenlauf ergänzt fehlende Schlüssel jetzt **einmal** mit ihren
Vorgaben und schreibt dazu eine Protokollzeile. Nicht angefasst wird eine
Datei, deren Zustand beim Start nicht „in Ordnung" war, und eine Datei ohne
Token, wenn die Zweitschrift eines trägt. Die Selbstprüfung nennt fehlende
und fremde Schlüssel beim Namen.

### Ohne Preise meldete der Endpunkt „alles in Ordnung"

Lagen für heute keine Preise vor, kam trotzdem HTTP 200 mit lauter Nullen.
Jetzt antwortet der Endpunkt mit **HTTP 503** und
`SPOT;OK=0;HOK=0;GRUND=KEINE_PREISE`, dahinter weiter die `LEBEN`-Zeile;
`?json=1` entsprechend mit `{"ok":0,"hok":0,"grund":"KEINE_PREISE",…}`.
`?debug=1` bleibt bei 200.

### Der Selbsttest antwortete ohne Token

`?selftest=1` gibt jetzt die drei vorgesehenen Antworten:

| Lage | Antwort |
|---|---|
| kein Token eingerichtet | 403 `SELFTEST;OK=0;ERR=KEIN_TOKEN_EINGERICHTET` |
| falsches Token | 403 `SELFTEST;OK=0;ERR=TOKEN` |
| richtiges Token | 200 `SELFTEST;OK=1;TOKEN=OK`, danach die `PRUEF`-Zeile und der Klartext |

### MQTT schickte bei jeder Änderung den vollen Satz

Änderte sich ein einziger Wert, gingen alle **89** Themen hinaus — mit einem
Gateway, dessen UDP-Puffer ohnehin überläuft. Jetzt gehen nur die geänderten
Themen hinaus, der volle Satz alle 30 Minuten; das Lebenszeichen
(`status/…`) bei jedem Lauf. Gemessen: zweiter Lauf ohne Änderung 4 statt 89
Datagramme. `?ptest=1` meldet sofort. Der Merker heißt `mqtt_letzte.json`.

### Die Loxone-Vorlage trug Sätze als Kachelnamen

Der Kommentar eines Befehls wird in Loxone Config zum Anzeigenamen. 55 von
117 waren länger als 40 Zeichen, 28 standen in Umschrift („Guenstigste").
Jetzt kurz, mit Umlauten und dem Vorsatz `aWATTar:`. Titel und Suchtexte
sind byteweise gleich — ein erneuter Import legt keine neuen Bausteine an,
und schon importierte behalten ihren Namen.

### Oberfläche nach Hausvorlage

Der Stilblock war ein eigener: 17 Regeln der Vorlage fehlten, darunter die
Knopffarben für den Hover-Zustand. Er steht jetzt wortgetreu aus der Vorlage
da, die Reiter heißen `?form=…`; `?tab=…` gilt weiter, alte Lesezeichen
reißen nicht.

### Nicht im Plugin

Das MQTT-Gateway am Gerät reichte eine Meldung erst nach 3½ Minuten weiter,
der Empfangspuffer seines UDP-Ports stand bei über 1 MB. Das liegt am
Gateway, nicht an diesem Plugin; die Differenzsendung entlastet es.

---

## Was 1.2.25 behebt

### Der Installer schützte die Konfiguration nicht

Der Schreibweg dieser Linie legt die Konfiguration seit je richtig an —
Rechte **vor** dem Inhalt, 0600 für die Datei und für die Zweitschrift. Der
**Installer** tat nichts dergleichen, und `postinstall.sh` wie
`postupgrade.sh` holen die Konfiguration mit `cp -p` aus der Sicherung: das
trägt die Rechte der alten Datei mit.

Am Gerät gemessen (13.09.2026): `spot.json` stand auf **0664**, weltweit
lesbar — eine Datei vom 26. Juli, die seither kein Schreibweg mehr angefasst
hatte. Genau der Fall, den der Hausstandard nennt: aus dem Archiv oder aus
einer Sicherung kommt die Datei mit den alten Rechten an und bliebe so bis
zum ersten Speichern.

Heute steht in dieser Konfiguration kein Geheimnis — das Feld `token` ist
leer. Es ist aber dafür vorgesehen, und dann wäre 0664 ein Leck. Beide
Hakenskripte setzen jetzt **nach** der Wiederherstellung 0600 auf die
Konfiguration und auf die Zweitschrift.

Gemessen am Gerät: 666/664 → **600/600**; ohne den Block bleibt es bei 666,
und eine fehlende Zweitschrift bricht den Installer nicht (`rc=0`).

Die Schwesterlinie *Octopus Dynamic* zieht mit 1.1.10 in derselben Sache
nach; dort war zusätzlich der Schreibweg selbst auf 0640.

---

## Was 1.2.24 behebt

Zwei Befunde, gefunden bei der Durchsicht der Schwesterlinie *Spotpreis
Octopus* am **13.09.2026** und dort gleichlautend behoben. Der Fahrplaner
`planer.php` ist unverändert und in beiden Linien weiterhin byteweise
gleich.

### Rang und Preisniveau logen, wenn keine Preise vorlagen

Ist die Börse nicht erreichbar und liegt kein Zwischenspeicher vor, war
`cur = 0` — und weil das Preisniveau **ohne jede Wache** gerechnet wurde,
ergab `0 ≤ cheap` das Niveau **1**, also *„günstig"*. Gemessen mit einer
Attrappe, die den Abruf scheitern lässt:

```
1.2.23:  ok=0  n=0  rank=1   rankd=99  level=1   cur=0
1.2.24:  ok=0  n=0  rank=-1  rankd=-1  level=-1  cur=0
```

`RANK = 1` heißt laut Feldtabelle *„günstigste"*. Eine Regel „schalten,
wenn Rang ≤ 3" hätte damit geschaltet, ohne dass ein Preis vorlag. **Alle
drei tragen jetzt −1 für „nicht bekannt"**, und `spot_felder()` setzt
`MinVal = -1`.

Gegengeprüft, dass der Ersatzwert nichts auslöst: `spot_marstek_control()`
kehrt bei `!$st['ok']` vorher um, und die Ansage hängt an `=== 1` bzw.
`=== 3`.

**Wer eine Regel auf `RANK` oder `LEVEL` gebaut hat, prüft sie.**

### Nichts ging zurückbehalten (retained) hinaus

Am Gerät gemessen: unter `spotpreis/#` lagen **0** zurückbehaltene Themen.
Nach einem Neustart des Miniservers standen die Eingänge leer, bis sich der
Wert das nächste Mal änderte.

**11 der 89 Themen gehen jetzt zurückbehalten hinaus**, nach dem
Hausstandard vom 03.09.2026:

| zurückbehalten | warum |
|---|---|
| `ok`, `morgen_ok` | Zustand der Datenlage |
| `audio`, `push` | Freigaben aus der Konfiguration |
| `plan/budget`, `plan/budget2` | Einstellungen des Fahrplaners |
| `fix`, `dyn_monat`, `diff_monat`, `euro_monat`, `shift_jahr` | Kostenvergleich, entsteht einmal im Monat |

Nicht zurückbehalten: das Lebenszeichen (`status/ts`, `status/rechne`,
`status/zaehler`, `status/ok`), die Schaltsignale `regel/N/…` und alle
Messwerte mit Zeitbezug. Eine leere Nutzlast geht immer flüchtig hinaus —
sie löscht ein zurückbehaltenes Thema.

Damit die Prüfung im Reiter *Test* die Tabelle gegen die **wirklich**
gesendeten Themen halten kann, entstehen sie jetzt in `spot_mqtt_themen()`
statt mitten in der Sendefunktion — eine Quelle statt zweier Listen. Der
verschobene Rumpf ist byteweise derselbe (53 Zeilen, nachgemessen).

### Nebenher

Alle Textdateien dieser Linie führen jetzt **LF** (Hausregel seit
13.09.2026); die Symbole sind byteweise unverändert.

---

## Neu in 1.2.22

- **Das Auswahlfeld zeichnet seinen Pfeil selbst.** Bis 1.2.21 kam er von der
  Oberfläche des LoxBerry. Am 05.09.2026 am Gerät gemessen (LoxBerry 4.0.0.15,
  `system/css/components.css`): deren Regel `.lb-content select`
  gibt es erst seit der neuen Oberfläche, und jede eigene Feldregel mit der
  Kurzform `background:` löscht sie wieder. Darauf soll sich eine
  Plugin-Oberfläche nicht verlassen (`Regeln/04`). Sonst ist an dieser
  Fassung nichts geändert.

## Funktionen

- **Endpreis statt Börsenpreis**: Netzentgelte, Stromsteuer, Konzessionsabgabe,
  Umlagen, Anbieter-Aufschlag und Umsatzsteuer sind einzeln einstellbar
  (Richtwerte 2026 vorbelegt, DE und AT)
- Aktuelle Stunde, nächste Stunde, Börsenanteil, **Rang** der laufenden Stunde
  in den nächsten 24 h (nur mit mindestens 12 bekannten künftigen Preisstunden,
  sonst `RANK=-1`), **Preisniveau** (günstig/normal/teuer über frei
  wählbare Schwellen), Flag für negative Börsenpreise
- Günstigste/teuerste Stunde und Tagesdurchschnitt für **heute und morgen**
- **Günstigstes zusammenhängendes X-Stunden-Fenster** (Länge einstellbar) —
  ideal für Waschmaschine, Spülmaschine, E-Auto, Warmwasser
- **Stündliche Ansage (TTS)**, je Stunde per Checkbox aktivierbar; optional nur
  unterhalb der Günstig-Schwelle, zusätzlich immer bei negativem Preis, und eine
  Tagesvorschau-Ansage, sobald die Preise für morgen veröffentlicht sind.
  Ausgabe über den Loxone Music Server, AudioServer4Home, eine eigene Vorlage,
  **Alexa-NG** oder **Google-Lautsprecher über Chromecast 4 Lox NG** (die beiden
  letzten mit eigenem Sprechtoken, ab Werk nicht gewählt; Voraussetzung ist das
  jeweilige Plugin auf demselben LoxBerry, Chromecast 4 Lox NG ab 1.3.15). Vom
  Ansagetext steht im Protokoll und in der Antwort auf `?say=1` nur die Länge
  (`TEXTLAENGE=`); nur beim Original-Audioserver steht der Text in der Antwort
  (`TEXT=`), weil Loxone ihn dort über den Textgenerator ausgibt.
- **Push-Auslöser** für Loxone (`ANN`) samt Test-Push-Funktion
- **CO₂-Intensität** des Strommixes als zweite Kennzahl (Fraunhofer ISE
  Energy-Charts, kostenlos und ohne Konto): aktueller Wert, sauberste Stunde der
  nächsten 24 h, Flag „Ökostrom-Zeit" — für CO₂-optimiertes Schalten
- **Zweiter Preissatz nach § 14a EnWG** für steuerbare Wärmepumpe oder Wallbox
  mit eigenem Zählpunkt (reduziertes Netzentgelt + Schwachlast-Konzessionsabgabe)
- **Tarifvergleich fest ↔ dynamisch**: Monatstabelle mit lastprofil-gewichtetem
  Durchschnitt gegen den eigenen Festpreis, in ct/kWh und Euro — plus
  Monatsbericht als Ansage/Protokoll am Monatsersten. Der Netzbezug lässt sich
  **je Monat** eintragen (wichtig mit PV: im Winter viel Zukauf bei hohen
  Börsenpreisen, im Sommer wenig); der Jahresverbrauch ergibt sich dann
  automatisch aus der Summe
- **Ersparnis durch verschobenen Verbrauch**: Was hätte es gebracht, täglich
  X kWh in die günstigste Stunde zu verschieben (Woche und Jahreshochrechnung)
- **Optionale Kopplung mit dem Marstek-Speicher-Plugin** (Standard aus): lädt den
  Speicher in den X günstigsten Stunden bzw. bei negativem Preis. Dazu gehört das
  **Aktionstoken des Marstek** in das eigene Feld *Aktionstoken des Marstek-Plugins*
  (Reiter Einstellungen). Es wird wie ein Kennwort behandelt: nie angezeigt, nie in
  die Adresse, ins Protokoll oder in die Sicherung geschrieben; ein leeres Feld lässt
  das gespeicherte stehen, der Haken löscht es. Ohne Token weist der Marstek jeden
  Sollwert mit HTTP 403 ab – eingeschaltet ohne Token wird deshalb beim Speichern
  beanstandet. Die Kopplung sendet **nur, wenn sie laden will** (jede Minute
  `p=<Leistung>&t=240&von=awattar`); außerhalb der günstigen Stunden gibt sie nichts vor, und ein
  zuletzt gesetzter Ladesollwert endet spätestens nach 240 s. Einen PV-Überschuss
  kennt sie nicht. Das Ergebnis jedes Sendens (HTTP-Code, Antwort) steht im Protokoll
  und im Reiter Test; dort prüft der Knopf *Eigenen Endpunkt jetzt aufrufen* auch den
  Selbsttest des Marstek (`?selftest=1`, schaltet nichts).
  **Zweite Hand:** Führt Loxone den Marstek (Sollwert über `?p=`), ist die Kopplung
  ein zweiter Schreiber auf denselben Speicher – in den günstigen Stunden
  überschreiben sich beide. Eine Marstek-Fassung mit Schreiber-Wache meldet zweite
  Schreiber dort im Reiter Test; die Kopplung meldet sich dabei mit `von=awattar`
  (ältere Marstek-Fassungen übergehen den Parameter). Meldet der Marstek in seiner
  Antwort mehrere Schreiber (`;SCHREIBER=n`), zeigt der Reiter Test das rot; mit dem
  Haken *Fremde Schreiber am Marstek beanstanden* (ab Werk aus) wird eine eingeschaltete
  Kopplung dann nicht gespeichert. Sind weniger als 12 künftige Preisstunden bekannt
  (die Preise für morgen fehlen noch), sendet die Kopplung nichts. Empfehlung: das Spot-Laden in Loxone bauen
  (`RANK` oder eine Schaltregel, dort mit der Überschussbedingung am Zähler) und die
  Kopplung aus lassen.
- **MQTT** über das LoxBerry MQTT Gateway – der Weg für neue Anlagen, mit Namenstabelle für
  die Virtuellen Eingänge und den 24 Stundenpreisen (die vollständige Themenliste mit
  Spalte „retained“ steht im Reiter MQTT; ohne Preise geht nur das Signal hinaus, keine
  0-ct-Preise), **JSON** inklusive aller Stundenwerte
- **Lebenszeichen** (`TS` und `LAUF`): daran erkennt der Miniserver, ob das
  Plugin noch arbeitet — ohne das steht bei einem Ausfall weiterhin der letzte
  Preis in Loxone, und in der App sieht alles normal aus
- Preisdiagramm (heute + morgen) in der Oberfläche, Tageswert-Historie,
  **Verlauf als CSV** zum Nachrechnen
- **Einstellungen sichern und zurückspielen** über zwei Knöpfe — für den Umzug
  auf einen zweiten LoxBerry
- Optional: **eigener Lastgang** statt des eingebauten Haushaltsprofils, damit
  der Tarifvergleich eine Messung wird statt einer Modellrechnung
- Reiter: Einstellungen, Schaubild, MQTT, Einbindung in Loxone (Schritt für Schritt mit fünf
  Seiten aus dem LoxBerry-Plugins Musterprojekt – je Seite Kasten, Baustein-Tabelle,
  Hinweise und Bild; die ganze Projektdatei:
  <https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt>), Kostenvergleich,
  Test, Logdateien
- Konfiguration, Preishistorie und Merker überleben Updates. Eine
  **Neuinstallation fängt frisch an**: Reste einer früheren Installation
  (Zweitschrift, Update-Sicherung) legt sie als `.alt` beiseite und meldet das;
  die Deinstallation räumt sie ab. Das **Protokoll** überlebt keinen Neustart:
  `log/plugins` liegt auf dem LoxBerry auf der Ramdisk

## Endpunkte

**Lesende Aufrufe** — ein Token ist nur nötig, wenn eines eingerichtet ist:

| Aufruf | Zweck |
|---|---|
| `/plugins/spotpreis/spot.php` | Loxone-Zeile `SPOT;OK=..;MINH=..;…;CUR=..;RANK=..;LEVEL=..;WINH=..;ANN=..;CURX=..`, dazu `LEBEN;TS=..;LAUF=..;RECHNE=..` |
| `/plugins/spotpreis/spot.php?debug=1` | alle Stundenpreise heute + morgen |
| `/plugins/spotpreis/spot.php?json=1` | kompletter Zustand als JSON |

Liegen für heute keine Preise vor, antworten die Zeile und `?json=1` mit
**HTTP 503** und `GRUND=KEINE_PREISE` (seit 1.2.26).

Drei Felder der Zeile sind neu oder haben ihre Bedeutung geschärft:

| Feld | Bedeutung |
|---|---|
| `TS` | Zeitpunkt des letzten **Cron-Laufs**. Bis 1.2.19 stand hier der Zeitpunkt der letzten Zustandsrechnung — und die stößt der Abruf des Miniservers selbst an. Die Ausfallerkennung (Formel Zeit minus `TS`, Ein bei 900) konnte damit nie anschlagen. |
| `RECHNE` | Zeitpunkt der letzten Zustandsrechnung. Beantwortet die andere Frage: wie alt sind die Zahlen dieser Zeile? |
| `CURX` | 1, solange für die laufende Stunde ein **Ersatzwert** steht (der Tageshöchstpreis, damit die Stunde nie gewählt wird). Fehlt die Stunde in den Marktdaten, ist `CUR` also nicht der Preis dieser Stunde. |

**Auslösende Aufrufe** — seit 1.2.13 **immer** mit Token
(`&token=…`, im Reiter *Einbindung in Loxone* zu setzen):

| Aufruf | Zweck |
|---|---|
| `/plugins/spotpreis/spot.php?refresh=1` | Marktdaten beim nächsten Minutenlauf neu abrufen (der Endpunkt selbst ruft nie ab, er antwortet aus dem Zwischenspeicher) |
| `/plugins/spotpreis/spot.php?say=1` | Test-Ansage (aktueller Preis) |
| `/plugins/spotpreis/spot.php?saytomorrow=1` | Test-Ansage (Preise für morgen) |
| `/plugins/spotpreis/spot.php?ptest=1` | Test-Pushnachricht auslösen |
| `/plugins/spotpreis/spot.php?selftest=1&token=…` | die Selbstprüfung: `SELFTEST;OK=1;TOKEN=OK`, dann `PRUEF;PANZ=..;PFEHL=..;…` und der Klartext je Punkt (seit 1.2.20, Token seit 1.2.26) |

Der Unterschied hat einen Grund: `?say=1` spricht über die Lautsprecher der
Wohnung, `?ptest=1` legt eine Datei an, `?refresh=1` bestellt einen Abruf bei
einem fremden Dienst (ausgeführt vom nächsten Minutenlauf). Bis 1.2.12 konnte das jedes Gerät im Netz, ohne jede
Hürde. Das Lesen bleibt tokenfrei, damit kein bestehender Aufbau abreißt —
Loxone ruft die auslösenden Adressen ohnehin nicht ab, und die Knöpfe auf der
Plugin-Seite führen das Token automatisch mit.

## Preisbestandteile (Voreinstellung: deutsche Großstadt, 2026)

| Bestandteil | ct/kWh netto |
|---|---|
| Netzentgelt (Arbeitspreis, Grundpreis separat) | 6,47 |
| Stromsteuer | 2,05 |
| Konzessionsabgabe (Gemeinde über 500.000 EW) | 2,39 |
| Umlagen (KWKG 0,446 + Offshore 0,941 + § 19 StromNEV 1,558) | 2,945 |
| Anbieter-Aufschlag | 0,00 |
| **Summe** | **13,855** |
| Umsatzsteuer | 19 % (AT: 20 %) |
| Grundpreis (Netz + Messstellenbetrieb, nur informativ) | 5,27 €/Monat |

Beispiel: 8,00 ct Börsenpreis → **26,01 ct/kWh** Endpreis.

Alle Werte sind frei änderbar — bitte mit der eigenen Stromrechnung abgleichen.
Netzentgelte sind stark regional (typisch 5–12 ct/kWh); das Preisblatt des
eigenen Netzbetreibers nennt den Arbeitspreis im „Grundpreis-/Arbeitspreissystem".
Konzessionsabgabe nach Gemeindegröße: bis 25.000 EW 1,32 · bis 100.000 EW 1,59 ·
bis 500.000 EW 1,99 · über 500.000 EW 2,39 ct/kWh.

**§ 14a EnWG** (zweiter Preissatz, optional): steuerbare Wärmepumpe 3,43 ·
Speicherheizung 1,71 · Elektromobilität 4,28 · Modul 2 pauschal 2,59 ·
Modul 3 HT 7,14 / NT 2,59 ct/kWh (Beispielwerte 2026), Konzessionsabgabe
Schwachlast 0,61 ct/kWh.


## Verhältnis zum aWATTar-Plugin von Christian Fenzl

Für LoxBerry gibt es seit Längerem das Plugin
[aWATTar von Christian Fenzl](https://github.com/christianTF/LoxBerry-Plugin-aWATTar)
(Fassung 0.1.6, Ordner `awattar`). Dieses Plugin hier ist **kein Ableger davon**:
Es ist eigenständig entstanden und spricht lediglich dieselbe öffentliche
aWATTar-Schnittstelle an — so wie zwei Programme dieselbe Wetter-API benutzen
können, ohne miteinander verwandt zu sein.

Nachgeprüft statt behauptet: Die beiden Quelltexte haben **keine einzige
gemeinsame Funktion** (22 gegenüber 65) und **keine einzige übereinstimmende
Codezeile** über 40 Zeichen (354 gegenüber 1193 geprüften Zeilen). Auch die
Versionsgeschichten haben keinen gemeinsamen Vorfahren.

Das ist hier keine Förmlichkeit: Das ältere Plugin steht **ohne Lizenzangabe**
im Netz. Ohne Lizenz gibt es keine Erlaubnis, Code daraus zu übernehmen — und
genau deshalb ist wichtig, dass keiner übernommen wurde. Beide Plugins können
nebeneinander installiert sein; Kennung, Ordner (`spotpreis` gegen `awattar`)
und Endpunkte sind verschieden.

## Datenschutz

Es sind **keine persönlichen Daten** im Plugin enthalten. Alle Einstellungen
liegen lokal in `config/plugins/spotpreis/spot.json`; die Datei trägt den
Aktionstoken und steht deshalb auf 0600.

Ausgehende Verbindungen — vollständig, am Quelltext nachgezählt:

| Ziel | wann | Kennung |
|---|---|---|
| `api.awattar.de` bzw. `.at` | immer, für die Preise | keine |
| `api.energy-charts.info` | **ab Werk eingeschaltet**, für die CO₂-Intensität | keine |
| die eingetragene PV-Prognose | nur wenn eine Quelle eingerichtet ist | wie eingetragen |
| der eingetragene eigene Lastgang | nur wenn eine Quelle eingerichtet ist | wie eingetragen |
| Hausspeicher (Marstek) | nur wenn eingeschaltet und nur in den Ladestunden, im eigenen Netz | Aktionstoken des Marstek (eigenes Feld) |
| Music Server / Audioserver | nur für Ansagen, im eigenen Netz | — |
| Alexa-NG bzw. Chromecast 4 Lox NG auf `127.0.0.1` | nur mit dieser Ausgabeart, für Ansagen | Sprechtoken (eigenes Feld, nur im Körper der Anfrage) |
| `127.0.0.1` | MQTT über das UDP-Relais des Gateways | — |

Bis 1.2.19 stand hier, es gebe Verbindungen „ausschließlich zur
öffentlichen aWATTar-Preis-API". Das war falsch: die CO₂-Abfrage ist ab
Werk eingeschaltet. Sie lässt sich in den Einstellungen abschalten.

**Die erzeugte Loxone-Vorlage trägt den Aktionstoken**, sonst wäre sie
nutzlos. Sie geht vom LoxBerry in die Loxone Config — nicht ins Netz.

## Änderungen

Absteigend nach Fassung. **Zu 1.2.15 und 1.2.16 gibt es kein Kapitel** —
die beiden Nummern kommen im ganzen Plugin nirgends vor, und was sie
enthielten, lässt sich hier nicht nachtragen, ohne es zu erfinden. Die
Lücke steht deshalb da, statt wie ein Versehen auszusehen.

## Fassung 1.2.21 — der Fahrplaner liegt jetzt in drei Linien

An der Rechnung ändert sich **nichts**. `plan_selbsttest()` rechnet dieselben
170 Fälle nach wie vorher.

`webfrontend/html/planer.php` steckt seit dem 04.09.2026 auch in
**Spotpreis Tibber**. Der Dateikopf nannte zwei Linien und ist berichtigt; die
Fassung der Datei steht auf **1.1.7**.

Die Prüfung, die sie mit ihren Schwestern vergleicht, kam in 1.1.6 mit einer
festen Namensliste (`spotpreisawattar`, `spotpreisoctopus`) — und die traf
nicht: installiert wird nach `FOLDER`, und das heißt `spotpreis` und
`octopus`. Sie meldete deshalb auf jeder Anlage zweimal „fehlt" und verglich
nie etwas. Seit 1.1.7 **sucht** sie die Schwestern, statt sie aufzuzählen: jeder
Ordner unter `webfrontend/html/plugins/` mit einer `planer.php` zählt. Damit
findet sie auch eine vierte Linie und eine Zweitinstallation.

Dazu zwei Dinge, die vorher fehlten:

- **Die Regel „diese Datei ist in allen Linien byteweise gleich" hat jetzt ein
  Werkzeug.** Der Reiter *Test* vergleicht die Prüfsumme mit den
  Schwesterlinien, soweit sie auf demselben LoxBerry installiert sind — drei
  Ausgänge: gleich, verschieden, nicht installiert. „Nicht installiert" ist
  ausdrücklich kein Haken; über eine leere Menge wird nicht geurteilt.
- **Der Selbsttest hing an der Zeitzone des Geräts.** Sieben seiner Fälle
  prüfen die Zeitumstellung und stehen als feste Zeitpunkte da. Gemessen unter
  PHP 8.4.21, derselbe Quelltext: mit `date.timezone=UTC` sieben Fehlschläge
  von 170, mit `Europe/Berlin` null. Er setzt die Zone jetzt selbst, stellt sie
  danach zurück und nennt in der Kopfzeile beide — die des Geräts und die, in
  der gerechnet wurde. Steht Ihr LoxBerry nicht auf einer Zone mit Sommerzeit,
  sagt der Reiter *Test* das dazu: die Rechnung stimmt, Ihre **Fristen**
  verschieben sich an den Umstellungstagen aber gegenüber der Uhr an der Wand.

## Fassung 1.2.20 — was hinter der grünen Prüfkette stand

1.2.19 war grün: 44 von 44 Prüfungen des Prüfstands unter PHP 7.4 **und**
8.4, 137 Fälle des Planer-Selbsttests ohne Fehlschlag, 26 von 26 Mutationen
erkannt, das Freigabetor ohne Befund. Diese Fassung ist das Ergebnis der
Frage, was **trotzdem** nicht stimmt.

Jede Korrektur unten ist in **beide Richtungen** geeicht: gemessen, dass der
Fehler auftritt, und gemessen, dass die zugehörige Prüfung rot wird, wenn
man die Korrektur zurückbaut. Eine Prüfung, die grün bleibt, wenn man ihren
Code entfernt, misst nichts.

### Der Miniserver bekam eine 0 für die laufende Stunde

Fehlte in den Marktdaten genau die laufende Stunde, standen `CUR`, `CURB`
und `NEXT` auf 0 — und `HOK` blieb dabei auf 1, denn der Tag war ja da.
Gemessen an einem vollständigen Tag, aus dem genau diese eine Stunde
entfernt wurde:

| | Kontrollfall (alle 24 h) | Prüffall (laufende Stunde fehlt) |
|---|---|---|
| `HOK` | 1 | 1 |
| `CUR` | 46,761 | **0,000** |
| `RANK` | 13 | **1** |
| `LEVEL` | 3 | **1** |
| `WPCUR` | 49,141 | **20,200** |

`LEVEL=1` und `RANK=1` heißt für den Spot Price Optimizer: günstigste Stunde
des Tages. Das Stundenprofil war gegen genau diesen Fall längst geschützt —
`PH19` stand im selben Lauf korrekt auf 49,141, mit einer ausführlichen
Begründung im Quelltext, warum eine fehlende Stunde den **Tageshöchstpreis**
bekommt. Nur `CUR` hielt sich nicht daran.

Jetzt gilt derselbe Ersatzwert. Und die Zeile **sagt es an**: das neue Feld
`CURX` steht auf 1, solange ein Ersatzwert im Spiel ist. Eine stille
Ersetzung wäre nur die nächste Fassung desselben Fehlers.

### Am 25. Oktober fehlte die letzte Stunde des Tages

Das Abruffenster war fest 24 Stunden lang. Nachgerechnet, ohne Netz:

| Tag | | Stunden | im Fenster | nicht abgerufen |
|---|---|---|---|---|
| 15.06.2026 | gewöhnlich | 24 | 24 | — |
| 25.10.2026 | Ende der Sommerzeit | **25** | 24 | **23:00** |
| 29.03.2026 | Beginn der Sommerzeit | 23 | 23 | — |

Zusammen mit dem Befund darüber ergab das einmal im Jahr eine Stunde mit
`CUR=0`, `RANK=1`, `LEVEL=1` bei `HOK=1`. Das Fenster endet jetzt am Anfang
des nächsten Tages, gerechnet über die Datumsfunktion und nicht mit
`+86400` — an genau diesen beiden Tagen ist ein Tag nicht 86 400 Sekunden
lang.

### Die Ausfallerkennung konnte nicht anschlagen

Der Reiter Loxone schreibt sie vor: virtueller Eingang `\i;TS=\i\v`, Formel
„Zeit minus TS", Schwellwert Ein 900. Damit sie greift, muss `TS` **alt
bleiben**, wenn der Cron tot ist. Gemessen — Zustand künstlich zwei Stunden
gealtert, danach die Zeile abgerufen, ohne den Cron zu starten:

| | 1.2.19 | 1.2.20 |
|---|---|---|
| Cron nie gelaufen | schlägt **nicht** an | schlägt an |
| Cron gerade gelaufen | schlägt nicht an | schlägt nicht an |
| Cron zwei Stunden tot | schlägt **nicht** an | schlägt an |

`TS` kam aus dem Zeitpunkt, zu dem der **Zustand** zuletzt gerechnet wurde —
und rechnen lässt ihn auch der Abruf des Miniservers selbst. `TS` maß also
den Abruf, nicht den Cron. Jetzt kommt es aus dem Zeitstempel des
Laufzählers, den ausschließlich `bin/cron.php` schreibt, und zwar als erstes
im Lauf. Der Rechenzeitpunkt geht nicht verloren: er steht als neues Feld
`RECHNE` in derselben Zeile. Zwei Fragen, zwei Zahlen.

Dieselbe Blindheit hatte die Selbstprüfung `PRUEF.LEBEN`; auch sie sieht
jetzt auf den Laufzähler.

### Die erzeugte Loxone-Vorlage trug kein Token

Steht in den Einstellungen eine Marke, verlangt `spot.php` sie bei **jedem**
Abruf — auch beim reinen Lesen. Die erzeugte Vorlage rief die Adresse aber
ohne Marke auf. Der Miniserver bekam darauf 403 und die Zeile
`SPOT;OK=0;GRUND=TOKEN`; von den Eingängen fand keiner mehr seinen Wert. Die
Anlage sah dabei eingerichtet aus. Die Vorlage trägt die Marke jetzt mit.

Im selben Zug tragen alle Suchtexte das Trennzeichen: `\i;NAME=\i\v` statt
`\iNAME=\i\v`. Gemessen an der echten Antwortzeile mit 141 Feldnamen treffen
ohne Semikolon acht Felder mehrfach (`AVG`, `CUR`, `MAXH`, `MAXP`, `MINH`,
`MINP`, `NEXT`, `OK` — `MINH` sogar dreifach), mit Semikolon keines. **Ehrlich
dazu:** heute liefert die erste Fundstelle bei allen acht trotzdem den
richtigen Wert, weil das kürzere Feld in der Zeile zufällig vorne steht. Das
ist also keine laufende Falschmessung, sondern eine, die die nächste
Umsortierung der Zeile auslösen würde — lautlos, denn die Zahl sähe weiter
plausibel aus.

### Anzeige und Miniserver rechneten mit verschiedenen Einheiten

`planer.php` legt im Kopf fest: Preise in **ct/kWh**. `spot_state()` hält
sich daran, `spot_fahrplan()` — die Quelle der Anzeige — reichte den
Endpreis in EUR/kWh weiter, also hundertmal zu klein, während das Tagesmittel
im selben Aufruf in ct stand. Gemessen an einer Regel „unter 20,0 ct" bei
einem Endpreis von rund 26 ct, die also **nicht** laufen darf:

| | 1.2.19 | 1.2.20 |
|---|---|---|
| Loxone-Zeile | `R1=0` | `R1=0` |
| Anzeige | `aktiv=1, grund=schwelle` | `aktiv=0` |
| Preisspalte | 0,36 ct | 26,01 ct |

### Der Fahrplaner: fünf Befunde, zwei davon fassungsabhängig

`planer.php` steht auf **1.1.3** und ist in der Octopus-Linie byteweise
dieselbe Datei. Der Selbsttest zählt jetzt 170 Fälle statt 137, die
Mutationsdeckung 34 von 34.

* **Runden.** Die eingebaute Rundung von PHP entscheidet an der Hälfte je
  nach Fassung verschieden. Die Schaltschwelle der Regelart „mittel" ergab
  für ein Tagesmittel von 5,05 ct minus 15 % unter **7.4.33 den Wert 4,293**
  und unter **8.4.24 den Wert 4,292** — dieselbe Regel schaltet unter der
  einen Fassung und unter der anderen nicht. LoxBerry fährt heute 7.4, mit
  Debian 13 kommt 8.x: der Wechsel hätte die Schwelle von selbst verstellt.
  `plan_runde()` bildet die 7.4-Antwort nach, die Zahl 15 aber fest verdrahtet
  statt aus der ini-Einstellung. Geeicht über 72 042 Werte: gegen 7.4 kein
  Unterschied, gegen 8.4 genau 629.
* **Fristen an den Umstellungstagen.** Die Zeitfunktion mit Einzelargumenten
  löst die doppelte Stunde am 25.10. fassungsabhängig auf — 7.4 nimmt
  02:00 CET, 8.4 nimmt 02:00 CEST. Eine Stunde Unterschied bei der Frist,
  allein durch den Interpreter. Jetzt über `strtotime` auf eine
  Datumszeichenkette; fünf Fälle gemessen, beide Fassungen einig.
* **Der Taktschutz riss Lücken auf.** Das Verlängern zu kurzer Blöcke
  entstand nach der Prüfung der Mindestpause — und niemand sah danach noch
  hin. Ein Streifzug über 3815 Fälle gegen die beiden Zusagen des
  Funktionskopfes fand **171 Ergebnisse**, die die Mindestpause nicht
  einhielten; keines verletzte die Mindestlaufzeit. Jetzt wird zweimal
  zugemacht. Die Reihenfolge zu tauschen wäre falsch gewesen: das verwirft
  genau den Block, den das Zumachen rettet — dafür gibt es seit 1.1.0 einen
  Prüffall, und der ging beim Versuch prompt rot.
* **Gleichstand beim Fenster.** Zwei rechnerisch gleich teure Fenster sind
  in Gleitkomma fast nie identisch; der Planer nahm das **spätere**. Die
  Regelarten `stunden` und `scheiben` fangen das seit 1.1.0 ab, `fenster`
  nicht.
* **Kennzahlen nach dem Negativpreis.** Der Zweig trägt die laufende
  Scheibe nach und ändert damit `slots`, `anzahl` und `ct` — die davon
  abhängigen Zahlen wurden aber vorher gerechnet. Eine Regel zu 4 kW, die
  allein wegen des Negativpreises lief, meldete `kwh=0` und `fehlt=2` statt
  `kwh=4,0` und `fehlt=1`.

Dazu zwei Prüffälle **für eine alte Korrektur**: dass die Hysterese sich an
die Kandidatenliste hält, stand seit 1.1.1 im Quelltext begründet, war aber
von keinem Fall gedeckt — der Rückbau blieb grün. Jetzt geht er rot.

### Selbstprüfung, Oberfläche, Sicherung

* **Der Endpunkt kennt die Selbstprüfung.** `?selftest=1` gibt sie als Zeile
  im Hausformat aus (`PRUEF;PANZ=…;PFEHL=…;KONFIG=1;…`), dahinter den
  Klartext je Punkt. Bis 1.2.19 gab es sie nur im Reiter Test — also nur,
  wenn ein Mensch hinsah.
* **`PRUEF.STUNDEN` urteilte über die leere Menge.** Ohne Preise für heute
  ist auch die Lückenliste leer, und die Prüfung meldete einen Haken mit
  „0 Stundenwerte" daneben.
* **`PRUEF.FORMULARE` zählte statt nachzusehen.** Sie verglich die Zahl der
  Merkmale mit der Zahl der Formulare — und zählte dabei auch das Vorkommen
  in einem **Kommentar** mit (13 statt 12). Selbst mit richtiger Zahl sagt
  eine Summe nichts über die Verteilung. Jetzt wird je Formular nachgesehen.
  Geeicht: nimmt man dem ersten Formular sein Merkmal, blieb die alte Regel
  grün.
* **Eine beschädigte Konfiguration wurde still zur leeren.** Die
  Selbstheilung kannte „fehlt" und „leer", nicht aber „da, aber kaputt".
  Gemessen: 1.2.19 fiel auf die Werkseinstellung samt leerem Token zurück —
  und das nächste Speichern kopierte diese Werkseinstellung über die
  Sicherung. Jetzt wird die Datei beiseitegelegt (`.kaputt.<Zeitstempel>`)
  und aus der Sicherung zurückgeholt, beides mit Eintrag im Protokoll.
* **Rechte vor Inhalt.** In der Konfiguration steht der Aktionstoken. Sie
  wird jetzt leer angelegt, auf 0600 gesetzt und dann gefüllt; die Zweitschrift
  bekommt dieselben Rechte. *Am Gerät nicht nachgemessen — auf dem
  Arbeitsrechner gibt es keine POSIX-Rechte.*
* **Geklemmte Werte werden gesagt.** Wer 500 kW einträgt, bekam 100
  gespeichert und kein Wort darüber. Gekappt wird weiterhin — abweisen
  hieße, dass ein Zahlendreher das Speichern aller übrigen Felder
  verhindert —, aber es steht jetzt als Hinweis da.
* **Eine abgeschaltete Regel blockierte das Speichern.** Die Prüfung der
  Speichergrenzen fragte als einzige ihrer drei Nachbarn nicht nach `aktiv`.
* **„Nichts gespeichert" wurde gesetzt und nie gelesen.** Die Variable kam
  genau einmal in der Datei vor: in ihrer Zuweisung.
* **Der Reiterwechsel lud die Seite neu** und nahm dabei jede nicht
  gespeicherte Eingabe mit. Jetzt wird der Klick abgefangen — außer beim
  Reiter Test, dessen Inhalt nur gerendert wird, wenn er angefragt ist.
* **Knopffarben als Einzelanweisung.** Acht Knöpfe trugen ihre Farbe als
  `style`, für die Hausstandardprüfung unsichtbar; zwei davon (Speichern)
  blieben dadurch grün, obwohl sie etwas verändern, und „Log leeren" war
  rot — eine vierte Farbe, die es im Haus nicht gibt.
* **Sechzehn Sprachwerte trugen Auszeichnung.** Das schließende `>` ihres
  HTML-Tags stand in der Zeichenkette. Wer übersetzt und es wegließe,
  bekäme ein offenes Tag. Geeicht daran, dass alle sechs Reiter vor und nach
  der Umstellung zeichengleich sind.
* **Deutsche Sätze im JavaScript** und im Protokolleintrag „Protokoll
  geleert" — in einem Plugin, dessen Oberfläche seit 1.1.2 zweisprachig ist.
* **Drei breite Tabellen ohne Rollbereich.** `.sm-breit` fehlte in der
  Oberfläche ganz.
* **Die stündliche Ansage hatte ein Fenster von einer Minute.** Genau die
  Bedingung, die beim Monatsbericht in 1.1.1 als Fehler erkannt wurde. Der
  Merker verhindert längst, dass sie zweimal kommt; das Fenster ist jetzt
  fünf Minuten breit.
* **Der Cron verschluckte seine Fehlerausgabe.** `>/dev/null 2>&1`
  verschluckt auch „Bibliothek nicht gefunden". Die Fehlerausgabe geht jetzt
  ins Protokoll, nur die normale Ausgabe wird unterdrückt.
* **Die MQTT-Signatur kannte die Schaltregeln nicht.** Schaltete eine Regel
  um, ohne dass sich Preis, Rang oder Niveau änderten, blieb die
  Veröffentlichung aus — Loxone erfuhr davon erst beim Ruhefunk nach bis zu
  1800 Sekunden.
* **Fester Zwischenspeichername.** `/tmp/spotpreis` und `spot_cron.lock`
  standen fest, während der Ordnername daneben ermittelt wird. Zwei
  Installationen teilten sich damit Zustand und Sperrdatei.
* **Zwei Wahrheiten bei den Schranken.** `spot_config()` kappt jetzt auch
  die Preisbestandteile — mit **denselben** Grenzen wie die Oberfläche.

### Was gemessen wurde

* Prüfstand `Pruefung-Spotpreis-aWATTar-1.2.20`: 44 von 44 unter PHP 7.4.33
  und 8.4.24.
* Planer-Selbsttest: 170 Fälle, 0 Fehlschläge unter beiden Fassungen.
* Rückbau jeder Planerkorrektur einzeln: jede zugehörige Prüfung wird rot.
* Mutationsdeckung `planer.php`: 34 von 34 erkannt.
* Alle sechs Reiter gerendert, unter beiden PHP-Fassungen, ohne Warnung.

### Was **nicht** gemessen wurde

Am Gerät nichts. Kein aWATTar-Tarif vorhanden — nur die offene
Preis-Schnittstelle ist abrufbar. Das MQTT-Gateway läuft in **Version 1**;
was die Oberfläche über V2 sagt, stammt aus einem fremden Plugin und ist
Sekundärquelle. Retain am laufenden Gateway, Mithören fremder Themen am
Broker, das eigene Lastprofil an einer echten Quelle und die Dateirechte
unter POSIX sind unbelegt.

## Fassung 1.2.19 — was der Miniserver bekam, wenn eine Stunde fehlte

Diese Fassung entstand aus einer vollständigen Durchsicht. Die schwersten
vier Befunde haben eines gemeinsam: sie liefern eine Zahl, die richtig
aussieht, und sie tun es genau dann, wenn niemand hinsieht.

* **Der Ersatzwert für fehlende Stunden war seit 1.2.12 immer 0,000.** Eine
  Zeile in `spot_state()` überschrieb `$sh` — bis dahin die Tagesstatistik —
  mit dem Ergebnis der Verschiebungsrechnung. Siebenundzwanzig Zeilen später
  wurde `$sh['maxp']` gelesen; das Feld gibt es dort nicht. Damit war der
  Tageshöchstpreis, der eine fehlende Stunde unwählbar machen soll, immer
  0,000 — und 0 ct sieht für den Spot Price Optimizer wie die günstigste
  Stunde des Tages aus. Der Kommentar zwei Zeilen darüber beschreibt genau
  diese Gefahr. Gemessen an einem Tag, dem zwei Stunden fehlen: `PH03` und
  `PH04` standen auf 0,000 statt auf 49,141. Betroffen waren außerdem alle
  24 Werte für morgen, solange die Preise noch nicht veröffentlicht sind —
  vor etwa 14 Uhr der Normalfall.
* **Aus demselben Grund meldete die Selbstprüfung nie eine fehlende oder
  doppelte Stunde.** `luecken_heute` war immer leer, `doppelt_heute` immer 0.
  Die Zeile, die den 25.10. und den 29.03. ansagen soll, konnte nicht
  anschlagen.
* **Das rollende Stundenprofil hatte den Ersatzwert nie.** `PR00`…`PR23`
  (Modus *Relativ*) fiel für jede Stunde ohne Preis auf 0,000 zurück.
  Gemessen um 12 Uhr mit Preisen nur für heute: **zwölf von 24 Eingängen
  standen auf 0,000**. Jetzt gilt dort derselbe Höchstpreis wie bei `PH`/`PM`.
* **Die Hysterese hielt drei Minuten statt drei Stunden.** Der Planer gibt
  `rest` in Minuten aus, `spot_regeln()` rechnet es in Stunden um, und
  `spot_laufend_fortschreiben()` multiplizierte diese Stunden noch einmal mit
  60. Ein Dreistundenblock lief damit 180 Sekunden; ab der vierten Minute
  jeder Stunde war der Schutz weg, den die Funktion geben soll.

### Der Fahrplaner — beide Linien betroffen

`webfrontend/html/planer.php` ist in diesem Plugin und in *Spotpreis Octopus*
byteweise dieselbe Datei — **im Regelfall.** Zum Zeitpunkt dieser
Veröffentlichung ist sie es *nicht*: die beiden Korrekturen stehen hier
(`PLAN_FASSUNG 1.1.2`), in *Spotpreis Octopus* steht die veröffentlichte
1.1.4 noch auf `PLAN_FASSUNG 1.1.1`. Gemessen am 02.09.2026: 21 Zeilen nur
hier, 3 nur dort — und diese drei sind die alten Fassungen genau der
geänderten Stellen. **Octopus braucht dieselbe Datei in einer Folgefassung;
bis dahin kann dort die Hysterese das Leistungsbudget weiterhin reißen.**

* **Die Hysterese riss das Leistungsbudget und das Zeitfenster.** Sie füllte
  ihre Trefferliste aus *allen* Preisen auf statt aus den Kandidaten — der
  einzigen Liste, die Budget, Fenster, Frist und Horizont schon geprüft hat.
  Gemessen mit zwei Regeln zu je 3,0 kW bei `budget_kw` 3,0 und einem
  laufenden Block: in der Belegung standen **6 kW**. Eine Regel mit Fenster
  02–03 Uhr lief drei Stunden vor ihrem Fenster. Das ist dieselbe Klasse wie
  der Lückenschluss in `plan_takt()`, die dort in 1.1.3 behoben wurde und
  hier stehenblieb. Der Kontrollfall ohne Hysterese hielt das Budget.
* **Der Zweitschlüssel bei gleichem Stundenmittel griff nie.** Verglichen
  wurde die ungerundete Summe mit `!==`; zwei rechnerisch gleiche Mittel sind
  in Gleitkomma fast nie identisch. Gemessen mit Viertelstunden
  0,1/0,2/0,1/0,2 gegen 0,15/0,15/0,15/0,15 — beide Mittel 0,15, verglichen
  0.15000000000000002 gegen 0.14999999999999999 — nahm der Planer die
  **spätere** Stunde. Über die Reihenfolge entschied damit die siebzehnte
  Nachkommastelle statt der frühere Zeitpunkt. `PLAN_FASSUNG` steht auf 1.1.2.

### Oberfläche

* **Zwei Meldungen zeigten ihre Auszeichnung wörtlich.** Im Fahrplaner stand
  die Formatierungsmarke als Text auf dem Bildschirm, und die Meldung über
  eine abgelehnte Sicherungsdatei ebenso. Beim Fahrplaner ist die Auszeichnung
  gewollt und die eingesetzten Werte sind Zahlen — dort entfällt das
  Maskieren. Der Fehlerkasten bleibt durchgehend maskiert, weil dort auch
  Fremdes landet; aus seinem Text ist die Auszeichnung genommen.
* **Eine Prüfung konnte nie auslösen.** Der Widerspruch aus Frist und langer
  Laufzeit wurde an einem Feld gemessen, das auf 1 bis 12 begrenzt ist, und
  gegen 24 verglichen. Erreichbar ist der Fall über die Energiemenge: 500 kWh
  bei 1 kW sind 500 Stunden. Genau das wird jetzt gerechnet.
* **Drei Vorgabewerte gab es doppelt und verschieden.** Wer das Feld
  *Netzentgelte* leerte und speicherte, bekam 9,00 ct/kWh statt der
  dokumentierten 6,47; bei der Konzessionsabgabe 1,32 statt 2,39, beim
  Grundpreis 0,00 statt 5,27. Die Vorgaben kommen jetzt aus `spot_vorgaben()`,
  also aus derselben Quelle wie die Beschreibung.

### Protokoll, Daten und Update

* **Der Endpunkt protokollierte seine Abweisungen nicht.** `spot.php` liegt
  im unangemeldeten Bereich. Ohne diese Zeile ließ sich der Fall, dass der
  Miniserver nicht anruft, nicht von dem unterscheiden, dass er anruft und
  abgewiesen wird; und wer im Netz Marken durchprobiert, hinterließ keine
  Spur. Jetzt schreibt jede Abweisung eine Zeile mit Grund und Anrufer — die
  Marke selbst nie.
* **`history.csv` wurde als einzige geschützte Datei nicht unteilbar
  geschrieben.** Sie wird täglich vollständig neu geschrieben, und
  `file_put_contents` kürzt sie dazu zuerst auf null. Betroffen war
  ausgerechnet die eine Datei, die sich nicht nachladen lässt.
* **Die Merker überlebten ein Update nicht** — entgegen dem, was drei eigene
  Texte behaupteten. Der Installer löscht `data/plugins/<ordner>/` in jedem
  Upgrade-Zweig; gesichert wurde bisher nur `history.csv`. Ein Update am
  Monatsersten nach 8 Uhr hätte den Monatsbericht ein zweites Mal ausgelöst.
  `preupgrade.sh` und `postinstall.sh` tragen jetzt auch die Merker und den
  Laufzähler über das Update; der Preis-Zwischenspeicher bleibt bewusst
  draußen, weil er sich nachladen lässt.
* **Die Rettung löschte ihre eigene Sicherung auch dann, wenn das
  Zurückholen fehlgeschlagen war.** Das Aufräumen stand ohne Bedingung hinter
  der Schleife, und die Fehlerausgabe war unterdrückt. Geprüft wird jetzt die
  Wirkung — liegt die Datei hinterher da? —, und sonst bleibt die Sicherung
  stehen und sagt es.

### Aufgeräumt

* Die Einzelregel-Rechnung von vor 1.1.2 (`spot_regel_werte()` samt zwei
  Helfern, 103 Zeilen) ist entfernt. Sie stand seit 1.1.2 unbenutzt da,
  während ein Kommentar behauptete, der Reiter *Test* zeige damit die alte
  und die neue Rechnung nebeneinander.
* Vierzehn sichtbare HTML-Entitäten je Sprachdatei sind durch die Zeichen
  selbst ersetzt. Bedeutungstragende und unsichtbare bleiben.
* Drei Textstellen widersprachen dem Code: die Fallzahl des Planer-Selbsttests
  (133 statt 137), die Zusage, Konfiguration und Protokoll überlebten ein
  Update (das Protokoll liegt auf der Ramdisk und wird nicht gesichert) und
  ein Satz, der den MQTT-Reiter für abgeschafft erklärte.

### Gemessen

44 Prüfungen an der ausgelieferten Seite, unter PHP 7.4.33 und 8.4.24, je
44 bestanden. `plan_selbsttest()` 137 Fälle, 0 Fehlschläge in beiden
Fassungen. Jede Korrektur wurde vorher am Fehlerbild und hinterher an ihrer
Wirkung gemessen, die Rettung über das Update an einem vollständigen
Durchlauf aus `preupgrade.sh`, Löschen des Datenordners und `postinstall.sh`.

**Nicht gemessen** und deshalb nicht behauptet: `retain` am laufenden
MQTT-Gateway, das Mithören fremder Themen am Broker, Gateway V2 (der Anwender
fährt V1; was die Oberfläche über V2 sagt, stammt aus einem fremden Plugin)
und der eigene Lastgang an einer echten Quelle. Ein aWATTar-Tarif liegt nicht
vor; die Preis-Schnittstelle ist offen und wurde abgerufen.

## Fassung 1.2.18 — zwei Rechenfehler im Fahrplaner

`webfrontend/html/planer.php` ist in diesem Plugin und in
*Spotpreis Octopus* **byteweise dieselbe Datei**. Gefunden wurden die beiden
Fehler bei der Durchsicht von Octopus 1.1.4.

> **Berichtigung, gemessen am 02.09.2026 vor dieser Veröffentlichung.** Hier
> stand: „behoben sind sie in beiden Linien, und die Prüfsumme stimmt danach
> wieder überein". Das trifft nicht zu. Die veröffentlichte Octopus 1.1.4
> trägt `PLAN_FASSUNG 1.1.1` und **keine** der beiden Korrekturen; die
> Prüfsummen weichen ab (`116102c6…` gegen `252cc917…`, 101.323 gegen
> 100.046 Byte). Octopus braucht dieselbe Datei in einer Folgefassung.
> Ein Satz über eine Prüfsumme, den niemand nachgerechnet hat, ist die
> Fehlerklasse, gegen die dieses Plugin an vier anderen Stellen gebaut wurde.

* **Eine Zeitscheibe zu viel bei glatten kWh/kW-Paaren.** 6,9 kWh bei 2,3 kW
  sind rechnerisch genau drei Stunden, in Gleitkomma aber
  3,00000000000000044409 — `ceil()` machte vier daraus. Ergebnis: ein Drittel
  zu viel gebuchte Energie und eine Stunde Leistung, die den anderen Regeln
  im Budget fehlt. 4,2 / 1,4 verhält sich genauso; 7,4 / 3,7 und 11,0 / 2,2
  waren nie betroffen. Ob es zuschlägt, entscheidet allein die
  Gleitkommadarstellung des Paares.
* **Der Taktschutz riss das Leistungsbudget.** Beim Schließen einer Lücke
  unterhalb der Mindestpause setzte `plan_takt()` Zeitscheiben, die gar keine
  Kandidaten waren — der Kopfkommentar derselben Funktion versprach das
  Gegenteil. Gemessen mit zwei Regeln zu je 2,0 kW bei `budget_kw` 2,0 und
  `min_pause` 30: in der Belegung standen 4 kW. Mit derselben Anordnung war
  auch das zweite Budget nach § 14a EnWG gerissen, und eine Regel mit
  Fenster 20–10 Uhr lief zehn Stunden außerhalb ihres Fensters. Zugemacht
  wird jetzt alles oder nichts, und nur aus Kandidaten: eine gerissene
  Budgetgrenze ist teurer als ein Takt zu viel.

Beide Korrekturen haben eigene Prüffälle im eingebauten Selbsttest
(`plan_selbsttest()`, jetzt 137 Fälle) und sind in beide Richtungen geeicht —
grün mit der Korrektur, rot ohne, unter PHP 7.4.33 wie unter 8.4.24. Die 26
Mutationen von `mutation_planer.py` werden weiterhin alle erkannt.
`PLAN_FASSUNG` steht damit auf 1.1.1; der Reiter *Test* zeigt sie an.

Sonst ist an diesem Plugin nichts geändert.

## Fassung 1.2.17 — der Stat-Zwischenspeicher
Die Protokollkappung (512 000 Byte) steht in `spot_log()` in
`webfrontend/html/spot_lib.php`. *(Hier stand bis 1.2.19 eine Zeilennummer.
Eine Zeilennummer in einem Text, der die Datei überlebt, zeigt nach der
nächsten Änderung woanders hin — der Funktionsname nicht.)* PHP merkt sich
aber die Antworten von
`stat()`: innerhalb **eines** Prozesses sieht `filesize()` die erste Größe
und danach nie wieder eine neue — `file_put_contents(…, FILE_APPEND)` macht
den Eintrag nicht ungültig. Die Kappung fällt dann still aus.

Gemessen am 29.08.2026, 20 000 Zeilen im selben Prozess:

| | ohne `clearstatcache` | mit |
|---|---|---|
| PHP 7.4.33 | 1 220 000 Byte, **nicht gekappt** | 220 332 Byte, gekappt |
| PHP 8.4.24 | 220 332 Byte, gekappt | 220 332 Byte, gekappt |

Die beiden PHP-Fassungen verhalten sich also verschieden — und LoxBerry 3.x
fährt 7.4. Wer nur unter 8.4 misst, sieht den Fehler nie. Folgen hatte das
hier nicht: die Aufrufer sind kurzlebig, und ein **frischer** Prozess kappt
richtig. Eine Funktion darf aber nicht davon abhängen, wer sie wie oft ruft.

Abhilfe: `clearstatcache(true, …)` **vor** dem Tor; der zweite Parameter
beschränkt das Leeren auf diese eine Datei. Dasselbe Muster tragen Robonect,
Saugroboter, SignalBot, Octopus, Sprachsteuerung und WärmepumpeCloud schon
länger — es ist am 29.08.2026 im ganzen Bestand nachgezogen worden.

## Fassung 1.2.14 — der Fahrplaner, und was seine Prüfzahlen verschwiegen

Der gemeinsame Fahrplaner `planer.php` hat neue Fähigkeiten bekommen
(Taktschutz, Hysterese, zweites Netzentgelt-Budget, Rangfolge als eigene
Funktion). Sein Selbsttest stand danach bei 115 Fällen, der Mutationslauf
meldete 18 von 18 erkannt. Beides beruhigt — und beides sagte weniger, als
es aussah:

* **Alle 18 Mutationsanker standen schon in der veröffentlichten 1.2.13.**
  Den Code, der seither dazugekommen ist, rührte keine einzige Mutation an.
  Eine handverlesene Liste kennt nur, woran jemand gedacht hat.
* **Zwei von achtzehn Rückgabefeldern prüfte kein einziger Fall**: `rest`
  und `startmin`. `rest` geht als `R<n>REST` nach Loxone — eine falsche
  Zahl steht dort als „läuft noch X Stunden" in der Visualisierung, und sie
  sieht dabei völlig plausibel aus.
* **45 von 176 Verzweigungen** ließen sich auf `true` oder `false` zwingen,
  ohne dass ein Fall rot wurde. Die meisten davon zu Recht (gleichwertig
  oder Schutz gegen Eingaben, die kein Fall baut) — nicht alle.

Geschlossen mit **18 neuen Prüffällen** (jetzt 133) und **8 neuen
Mutationen** (jetzt 26, alle erkannt). Neu geprüft werden unter anderem die
Restlaufzeit, die Startminute bei Viertelstundenscheiben, die Einheit `w`
(kam in der ganzen Datei nicht vor), der Pfadauflöser für fremdes JSON, die
Gründe `wartet` und `budget` und der Taktschutz samt der Reihenfolge, auf
die sein eigener Kommentar sich beruft.

**Jeder neue Fall ist einzeln geeicht**: die Stelle, die er prüfen soll,
wurde zurückgebaut, und er wurde rot. Ein Fall, der das nicht tut, hebt nur
die Fallzahl. Und weil `planer.php` in diesem und im Octopus-Plugin
byteweise gleich liegt, ist beides in beiden Linien dasselbe.

Dazu entfernt: der Helfer `spot_mqtt_gateway_autostart`, der seit dem
Zusammenlegen in 1.2.13 unbenutzt dastand. Alle drei Stellen, die den
Gateway-Zustand brauchen, brauchen Autostart **und** Fassung — ein Helfer
für nur die Hälfte spart nirgends etwas.

## Fassung 1.2.13 — Durchsicht Zeile für Zeile

Eine vollständige Durchsicht mit einem Prüfstand, der die Seite **wirklich
ausliefert** statt sie nur einzulesen: `php -S` mit einer SDK-Attrappe, deren
`lbheader()` echt ausgibt, unter PHP 7.4 **und** 8.4. Das war nötig, weil am
PHP-CLI `header()` wirkungslos und `headers_sent()` immer falsch ist — die drei
Hauswerkzeuge für die Konfigurationssicherung meldeten für 1.2.11 alle „ok",
während der Knopf *Einstellungen sichern* auf jedem echten LoxBerry eine Seite
statt einer Datei lieferte.

### Vier Fehler, die still waren

**Das Feld Stromsteuer hieß auf Englisch `sexpensive`.** Ein automatischer
Übersetzungslauf hatte das Wort „teuer" **innerhalb** von „steuer" durch einen
Sprachschlüssel ersetzt: `name="s<?= spot_t('TEXT.TEUER') ?>"`. Auf Deutsch
ergab das zufällig wieder `steuer`, auf Englisch `sexpensive`. Das Feld kam
damit nie an, und **jedes Speichern schrieb den Vorgabewert 2,05 ct** statt des
angezeigten Werts — bei einem angezeigten Wert von 9,99 also 7,94 ct/kWh netto
daneben, ohne Meldung und ohne Protokolleintrag. Ein Feldname ist eine
Schnittstelle, kein Anzeigetext.

**Nach dem Zurückspielen zeigte die Seite den alten Stand.** Die Konfiguration
wurde gelesen, bevor der Rückspielzweig lief. Die Meldung sagte „49 Werte
übernommen", jedes Feld auf der Seite zeigte die Werte von vorher — und ein
Klick auf *Speichern* nahm die Sicherung wieder zurück. Der Block steht jetzt
**vor** dem Laden.

**Eine abgelehnte Sicherungsdatei erzeugte gar keine Meldung.** Die
Beanstandungen wurden gesammelt, aber nur innerhalb des Speicherzweigs
ausgegeben; alles, was der Sicherungszweig hineinschrieb, fiel heraus. Die
Ablehnung selbst war vorbildlich — es wurde nichts geändert —, nur erfuhr es
niemand. Ausgegeben wird jetzt an **einer** Stelle für alle Zweige.

**Der Sicherungsblock stand außerhalb jeder Reiterfläche** und war deshalb
unter jedem Reiter sichtbar, auch unter Logdateien. Er steht jetzt im Reiter
*Einstellungen*, zu den Einstellungen, die er sichert.

### MQTT-Gateway V1 und V2 werden unterschieden

Bis 1.2.12 hat das Plugin `Mqtt.Gatewayversion` **nicht gelesen** — und den
Abo-Satz überhaupt nicht gesagt. Wer MQTT einschaltete, bekam die Themenliste
und sonst nichts; unter Gateway V1, der Vorgabe, kam damit am Miniserver kein
einziger Wert an, ohne dass irgendwo stand, warum. Das ist die häufigste
Fehlerursache überhaupt, und sie fehlte hier vollständig.

Der Reiter *Einbindung in Loxone* hat jetzt einen eigenen Schritt 6 mit dem
Thema zum Abschreiben (`<präfix>/#`) und dem Satz, der zur **erkannten
Fassung** passt:

| Erkannt | Was dasteht |
|---|---|
| V1 | „Ohne diesen Eintrag kommt am Miniserver nichts an." |
| V2 | „V2 erkennt die Themengruppe von selbst — einzutragen ist nichts." |
| nicht lesbar | **beide** Sätze, mit dem Hinweis, wo die Fassung steht |

Einen von beiden zu behaupten wäre für die Hälfte der Anlagen falsch. Gemessen
an allen drei Lagen. *(Dass V2 die Themen von selbst erkennt, ist nicht selbst
gemessen — es stammt aus der Oberfläche des fremden MGiSmart-Plugins und passt
zu den Knöpfen, die der LoxBerry-Kern unter V2 abschaltet.)*

### Lebenszeichen: `TS` und `LAUF`

Ein virtueller Eingang behält seinen letzten Wert. Stirbt der Minutenlauf,
steht in Loxone weiter der Preis vom Ausfallzeitpunkt — das ist keine fehlende
Auskunft, sondern eine Falschaussage, und sie sieht aus wie eine richtige. Die
Schaltregeln laufen dann nach einem eingefrorenen Fahrplan weiter.

Neu in der Zeile und über MQTT (`/status/ts`, `/status/zaehler`, `/status/ok`):

* **`TS`** — Zeitpunkt des letzten Laufs in Unix-Sekunden. Der Miniserver
  rechnet selbst: `Alter = (Loxone-Zeit + 1230768000) − TS`.
* **`LAUF`** — ein Zähler, der bei 999 umläuft. Er beantwortet, was der
  Zeitstempel nicht kann: ein Raspberry ohne Echtzeituhr springt beim ersten
  Zeitabgleich, und ein Alter kann danach negativ sein, obwohl alles läuft.

`TS` geht bei **jedem** Durchgang hinaus, auch wenn sich sonst nichts geändert
hat — daran hängt der ganze Zweck. Die Baustein-Liste hat dafür einen neuen
Abschnitt *4g) Ausfallerkennung* mit drei Bausteinen und einer Gegenprobe.

### Der Endpunkt

`?token[]=x` ergab unter PHP 8.4 **HTTP 200 statt 403**: der `(string)`-Wandel
eines Feldes erzeugt die Warnung „Array to string conversion", und die geht
**vor** `http_response_code()` hinaus. Die Abweisung kam beim Aufrufer als
Erfolg an. Behoben mit `is_string()` — erst prüfen, dann alles andere.
Dazu die Trennung lesend/auslösend, siehe oben unter *Endpunkte*.

### Ein Wachposten für die Oberfläche

Alle **zehn** Formulare dieser Fassung trugen ein Merkmal gegen fremde
Absender *(heute sind es zwölf)*. Der
Wachposten steht **einmal** am Kopf der Datei und leert `$_POST`, wenn das
Merkmal fehlt — damit läuft kein Zweig mehr an, ohne dass einer davon davon
wissen muss. Ein „`&& $post`" je Zweig wirkt nur, wenn wirklich jeder daran
hängt, und einen vergisst man.

Das Merkmal liegt in **einer** Quelle, einer Datei im Datenordner; die
PHP-Sitzung ist nur ein Zwischenspeicher mit demselben Wert. Beim Bauen hat
sich gezeigt, warum: `session_start()` gelang auf dem Prüfstand bei einem
Aufruf und beim nächsten nicht — die Seite zeigte dann ein Merkmal aus der
Sitzung, während der Wachposten gegen das aus der Datei verglich. Zwei Quellen
für ein Geheimnis laufen auseinander.

### Reiter Test: eine echte Selbstprüfung

Dreizehn Zeilen mit **drei** Ausgängen — Haken, Kreuz und **Strich**. Der
Strich heißt „nicht feststellbar" und ist ausdrücklich kein Haken; eine
Zusammenfassung, die besser aussieht als ihr schlechtester Punkt, ist
schlimmer als keine. Geprüft wird unter anderem, ob die Konfiguration heil ist,
ob der Minutenlauf noch arbeitet, ob der **eigene Cron-Eintrag** überhaupt
installiert ist, ob die Loxone-Zeile alle angekündigten Felder trägt und ob
Reiterleiste und Flächen zusammenpassen.

Der Aufruf des **eigenen Endpunkts** ist die einzige Zeile, die die getrennten
Verzeichnisbäume findet — das sieht keine Leseprüfung. Er kostet eine
HTTP-Anfrage und läuft deshalb nur auf Knopfdruck; ohne Knopfdruck steht dort
ein Strich. Die ganze Selbstprüfung läuft nur im geöffneten Reiter: alle
Flächen werden serverseitig gerendert, sonst liefe sie bei jedem Klick mit.

### Zwei Tage im Jahr hat ein Tag nicht 24 Stunden

Beide Fälle waren still falsch. Am **Ende der Sommerzeit** (25.10.2026) liefert
aWATTar 25 Stundenpreise, zwei davon auf Stunde 2 — bis 1.2.12 gewann der
zweite und der erste verschwand lautlos (gemessen: 25 Werte hinein, 24 heraus).
Jetzt gilt der erste, der zweite wird vermerkt.

Schwerer wog der **Beginn der Sommerzeit**: Stunde 2 fehlt ganz, und in `PH02`
stand daraufhin `0.000`. Null Cent sieht für jeden Optimierer wie die
günstigste Stunde des Tages aus — eine Zahl, die richtig aussieht und in Loxone
eine Schaltung auslöst. Eine Stunde, die es auf der Uhr nicht gibt, darf nie
gewählt werden; sie bekommt jetzt den **Tageshöchstpreis**. Dasselbe gilt für
`PM00…PM23`, solange die Preise für morgen noch nicht veröffentlicht sind.

### Viertelstunden: gemessen, kein Handlungsbedarf

Am 27.08.2026 an der öffentlichen Schnittstelle nachgemessen:
`api.awattar.de/v1/marketdata` liefert weiterhin **24 Datensätze mit
60-Minuten-Intervallen** in Eur/MWh. Käme feiner aufgelöstes Material an, hätte
der bisherige Code von je vier Viertelstunden drei lautlos verworfen, weil er
nach der Stundenzahl schlüsselt — ein Tag hätte danach völlig normal ausgesehen
und drei Viertel falscher Preise getragen. Die Schrittweite wird jetzt
**gemessen**, alles Feinere zum Stundenmittel zusammengefasst, und der Reiter
Test zeigt die erkannte Auflösung an.

### Neu: eigener Lastgang (ab Werk aus)

Der Tarifvergleich gewichtete den Tagesschnitt bisher mit einem eingebauten
Haushalts-Lastprofil — einer Modellrechnung für einen Durchschnittshaushalt.
Mit Wärmepumpe, Wallbox oder PV liegt die daneben, je nach Verbrauchszeit in
beide Richtungen.

Wer stündliche Verbrauchswerte liefern kann (Zähler-Plugin, eigenes Skript),
bekommt statt dessen eine **Messung**: jede Stunde mit ihrem wirklichen
Verbrauch gegen den Preis derselben Stunde. Gleiche Bauform wie die
PV-Prognose — Adresse, Pfad, Einheit. Verlangt werden mindestens 20 der 24
Stunden; darunter gilt weiter das Profil, denn ein Tagesschnitt aus drei
Stunden sähe aus wie eine Messung. Die Tabelle und die CSV sagen bei **jedem**
Tag, welches von beiden es war.

### Neu: Verlauf als CSV

Der Tarifvergleich behauptet Beträge in Euro. Wer sie nachrechnen will,
braucht die Zahlen, aus denen sie entstanden sind. Ein Knopf im Reiter Test
liefert `history.csv` mit Kopfzeile, Semikolon als Trenner und Komma als
Dezimalzeichen.

### Die Sicherungsdatei

Sie trägt weiterhin den **Aktionstoken** — ohne ihn stünden nach dem
Zurückspielen alle Felder richtig, und der Miniserver käme trotzdem nicht mehr
an das Plugin. Neu ist ein lesbarer Kopf mit Datum und Fassung (`_hinweis`,
`_stand`, `_fassung`); die Leseseite übergeht Schlüssel mit führendem
Unterstrich, statt sie als fremd abzuweisen.

> **Die Datei ist damit geheimnistragend.** Wie ein Passwort behandeln: nicht
> in ein Forum hängen und nicht an einen Fehlerbericht heften. Das
> Formularmerkmal des Wachpostens ist etwas anderes und steht ausdrücklich
> **nicht** darin.

### Gemessen, nicht behauptet

44 Prüfungen an der laufenden Seite, unter PHP 7.4 und 8.4 je 44 bestanden.
Dazu eine Eichung, die jede Korrektur einzeln zurückbaut und nachsieht, ob die
zugehörige Prüfung **rot** wird — eine Prüfung, die auch ohne die Korrektur
grün bleibt, prüft nichts.

## Fassung 1.2.0 — Fahrplaner

Bis 1.1.2 rechnete jede Schaltregel für sich. Wärmepumpe, Wallbox und
Waschmaschine fanden dieselbe günstigste Stunde und schalteten gleichzeitig.
Drei Dinge kommen dazu — **alle drei ab Werk aus**, wer nichts einstellt,
bekommt das Verhalten der Fassung davor:

**Frist und Energiemenge.** Eine Regel kann jetzt sagen „7 kWh bei 3,7 kW,
fertig bis 7 Uhr". Daraus rechnet der Planer die nötige Laufzeit und sucht
nur bis zur Frist — auch wenn es danach billiger wäre. Ist die Uhrzeit heute
schon vorbei, ist morgen gemeint.

**Rangfolge und Leistungsbudget.** Jede Regel bekommt einen Rang und eine
Leistungsangabe, das Plugin ein Gesamtbudget in kW. Geplant wird in
Rangfolge: Rang 1 sucht sich die günstigen Stunden zuerst aus, was er belegt
hat, steht den anderen nicht mehr zur Verfügung. Das ist ein gieriges
Verfahren, kein optimales — dafür in einem Satz erklärbar: *wer vorne steht,
sucht sich zuerst aus.* Wer um drei Uhr nachts wissen will, warum die Wallbox
nicht lädt, bekommt mit `VERD` die Zahl der weggenommenen Stunden und sieht
es sofort.

**PV-Prognose und Speicherstand.** Für jede Stunde mit Sonnenprognose wird
eine Gutschrift vom Preis abgezogen — damit gewinnt die sonnige
Mittagsstunde gegen die billige Nachtstunde. Die Gutschrift steigt linear bis
zu einer Schwelle; eine reine Ja/Nein-Grenze wäre eine Klippe, an der der
Fahrplan bei minimal geänderter Prognose um Stunden springt. Dazu zwei
Sperren je Regel: „nicht laden, wenn morgen mehr als X kWh vom Dach kommen"
und „nur zwischen diesen beiden Speicherständen".

Als Quelle taugt **forecast.solar** (kostenlos, ohne Konto) oder jede eigene
Adresse, die JSON liefert — als Objekt Zeit→Wert oder als Liste von Objekten
mit frei benennbaren Feldern. Für den Speicherstand genügt eine Adresse und
ein Pfad. Beides wird höchstens alle 15 Minuten geholt.

### Der Planer steckt in einer eigenen Datei

`webfrontend/html/planer.php` ist in **diesem und im Octopus-Plugin
byteweise gleich** — dieselbe Rechnung, dieselben Prüffälle. Deshalb trägt
sie das neutrale Kürzel `plan_` statt des Plugin-Kürzels; das ist die einzige
Ausnahme von der Kürzelregel und bewusst gemacht: zwei auseinanderlaufende
Kopien derselben Rechnung wären schlimmer als ein zweites Kürzel.

Sie ist reine Rechnung — kein Netz, keine Dateien, keine Uhr außer dem
übergebenen Zeitpunkt. Deshalb lässt sie sich vollständig durchprüfen:
**137 Fälle, jeder von Hand nachgerechnet**, unter PHP 7.4 und 8.4 alle grün
(53 waren es bei 1.2.0, 101 bei Planerfassung 1.1.0, 133 bei 1.2.14).
Darunter die
Verdrängung durch das Budget, die Frist über Mitternacht, die
Einheitenumrechnung Wh/W/kW und der Fall „PV-Gutschrift lässt die
Sonnenstunde gegen die billigste Stunde gewinnen".

Dazu ein Mutationslauf mit **26 absichtlichen Verfälschungen**, alle
erkannt. Die Zahl der Fälle allein sagt nichts darüber, ob sie die
Rechnung anfassen — erst der Mutationslauf tut das.

**Was das nicht beweist:** dass die Prognosequelle so antwortet, wie sie
soll. Das entscheidet der Dienst am anderen Ende. Der Reiter Einstellungen
zeigt deshalb an, was zuletzt geholt wurde, und nennt den Grund, wenn nichts
ankam.

### Zwei Altfunde nebenbei

**`socket_create()` ohne Absicherung.** Zwei Stellen riefen die Funktion
auf, ohne zu prüfen, ob es die Erweiterung `sockets` überhaupt gibt. Das ist
kein Fehler zur Laufzeit, sondern ein Fatal error: die **ganze Seite** bleibt
weiß, nicht nur die betroffene Zeile — und beim Cron-Lauf steht nichts im
Protokoll, was darauf hinweist. Aufgefallen beim Rendern in einem PHP ohne
die Erweiterung. Beide Stellen haben jetzt einen Rückfallweg über
Datenströme; das Octopus-Plugin machte es an derselben Stelle seit jeher
richtig, die beiden waren auseinandergelaufen.

**Zwei Sprachschlüssel mit Anführungszeichen im Wert.** `<span class="…">`
innerhalb eines quotierten INI-Wertes — HTML-Attribute gehören dort einfach
gequotet. Betroffen waren `TOKEN_AKTIV` und `TOKEN_ERKLAERUNG` in beiden
Sprachdateien.

## Fassung 1.1.2 — nachgemessen und korrigiert

Sechs Punkte aus einer Durchsicht. Vier trafen zu, einer teilweise, einer
beschrieb Code, den es hier nicht gibt. Alles wurde nachgestellt, bevor
etwas geändert wurde.

### Auch die Zwischenspeicher werden unteilbar geschrieben

1.1.1 hatte das `.tmp`+`rename`-Muster auf die `spot.json` gebracht. Drei
Zwischenspeicher schrieben weiter mit einfachem `file_put_contents`: der
Rohabruf von aWATTar, der Zustand (`state.json`) und die CO₂-Werte.

An `state.json` hängen **zwei Schreiber** — der Minutencron und `spot.php`,
wenn der Zwischenspeicher abgelaufen ist — und ein Leser, der bei jedem Abruf
des Miniservers vorbeikommt. `file_put_contents` kürzt die Datei zuerst auf
null.

**Falsche Werte bekommt Loxone dadurch nicht**: `spot_state()` prüft die
gelesene Struktur und rechnet bei Bruch neu. Genau das ist aber der Schaden —
aus einem billigen Lesevorgang wird eine vollständige Neuberechnung, im
schlechtesten Fall mit einem Abruf bei aWATTar, während der Miniserver auf
seine Antwort wartet.

Mit erledigt: `json_encode()` gibt bei ungültigem UTF-8 `false` zurück, und
`file_put_contents($f, false)` schreibt klaglos eine leere Datei und meldet
Erfolg. Der Zwischenspeicher wäre damit dauerhaft unbrauchbar, ohne dass etwas
auffiele — jede Abfrage rechnete neu. `spot_write_json_atomic()` fängt das ab.

### Der Monatsbericht hing an einer Minute

Trifft zu. Die Bedingung lautete `date('H:i') === '08:05'` — das Fenster ist
damit genau **eine Minute** breit. Nachgemessen:

| Der Cron-Lauf startet um | Bericht |
|---|---|
| 08:05:00 – 08:05:59 | kommt |
| 08:06:00 oder später | fällt aus — für den **ganzen Monat** |

Ein Lauf, der sich unter Last um eine Minute verspätet oder ganz ausfällt
(Neustart, Update, Stromausfall um 8 Uhr), kostet den Bericht bis zum
nächsten Monatsersten. Jetzt: am Ersten ab 8 Uhr, sobald der Merker für
diesen Monat fehlt.

**Wo der Merker liegt, ist der ganze Witz.** Der vorgeschlagene Ort
`/tmp/spotpreis/month_report_YYYYMM.done` wäre falsch — `/tmp` ist auf dem
LoxBerry flüchtig. Nachgestellt:

```
Merker im Datenordner, /tmp geleert  -> übersprungen  (richtig)
Merker in /tmp,        /tmp geleert  -> weg -> Bericht käme ein zweites Mal
```

Der Merker liegt deshalb in `data/plugins/<ordner>`, das Neustart *und*
Plugin-Update übersteht, und wird mit `fopen($f, 'x')` angelegt — das schlägt
fehl, wenn er schon da ist, und zwar unteilbar.

**Nebenbefund an derselben Stelle:** Der Merker *„Preise für morgen sind
veröffentlicht"* lag bereits in `/tmp`. Ein Neustart nach 14 Uhr — und die
Ansage samt Pushnachricht kam am selben Tag ein zweites Mal. Auch er liegt
jetzt im Datenordner. Kurzlebige Merker (`ptest`, `said_`, MQTT-Signatur)
bleiben bewusst in `/tmp`: dort ist „nach einem Neustart von vorn" genau
richtig.

### Die Ansagen waren fest auf Deutsch

Trifft zu — und betrifft mehr als den Monatsbericht. Fest verdrahtet waren
**alle** Sprachausgaben: die stündliche Ansage, die Meldung „Preise für
morgen sind da" und der Monatsbericht. Sie kommen jetzt aus dem neuen
Abschnitt `[ANSAGE]` der Sprachdateien.

Dabei fiel eine Kleinigkeit auf, die sich nur im Betrieb zeigt:
`spot_num()` machte aus `24.35` immer `24,4` — mit Komma. Ein englisches TTS
liest „24,3" als zwei Zahlen. Das Dezimalzeichen richtet sich jetzt nach der
Sprache.

Entfallen ist damit auch ein `str_replace` über neun Wörter am Ende von
`spot_announce_text()`, das die umlautfreien Schreibweisen im Quelltext
wieder zurückverwandelte. In den Sprachdateien stehen die Umlaute unmittelbar.

### Die Adresse zum Hausspeicher wurde nicht geprüft

Trifft zu, mit einer Einschränkung bei der Einordnung. Nachgemessen mit
PHP 7.4 und 8.1, jeweils mit dem http-Kontext des Plugins:

| Eingabe | Ergebnis |
|---|---|
| `file:///pfad/datei` | Datei wird **gelesen** |
| `php://filter/…resource=…` | Datei wird **gelesen** (base64) |
| `expect://id` | nichts — Erweiterung nicht vorhanden |
| `ftp://…` | nichts |

Die Antwort landet im Protokoll, und das Protokoll zeigt die Oberfläche an.
Wer die Adresse setzen konnte, holte sich damit beliebige für den Webserver
lesbare Dateien.

**Eine Codeausführung ist das allerdings nicht.** `file_get_contents()` führt
nichts aus; es ist ein Lesezugriff und ein Aufruf an beliebige Rechner und
Ports (SSRF). Und dafür braucht es bereits Zugang zur *angemeldeten*
Plugin-Oberfläche. Erlaubt sind jetzt nur noch `http` und `https`, geprüft an
zwei Stellen — beim Speichern und vor dem Absetzen des Befehls. Eine
abgewiesene Eingabe lässt den bisherigen Wert stehen, statt ihn zu leeren.

### Das Protokoll wurde ganz eingelesen

Befund richtig, vorgeschlagene Abhilfe falsch. An einer Datei kurz vor der
Rotationsgrenze (512 kB, 6384 Zeilen, 300 gewünscht), 7.4 und 8.1 gleich:

| Verfahren | Zeit | Speicherspitze |
|---|---|---|
| `file()` + `array_reverse` (bisher) | 0,3 ms | 1445 kB |
| `exec("tail -n 300")` (Vorschlag) | 1,9 ms | 72 kB |
| rückwärts mit `fseek` (jetzt) | **0,04 ms** | 123 kB |

`tail` ist der langsamste der drei Wege: ein Prozessstart kostet mehr, als
das Einlesen je gespart hat. Rückwärts lesen ist in beidem besser und braucht
keine Shell.

### Was nicht zutraf

**Der `/tmp`-Fehler in `preupgrade.sh`.** Beanstandet war die Zeile
`mkdir -p "/tmp/${ARGV3}_upgrade"` — die es hier nicht gibt. Das Skript
benutzte bereits `$ARGV1`, also genau das, was vorgeschlagen wurde.

Bei der Gelegenheit geprüft, was `$1` überhaupt ist: **kein Pfad**, sondern
eine zehnstellige Zufallskennung (`&generate(10)` in `plugininstall.pl`). Der
absolute Arbeitsordner kommt als **sechstes** Argument. Das alte Skript lief
also nur, weil der Installer vorher in seinen Arbeitsordner wechselt — es
entstand ein relativer Ordner mit dem Namen der Kennung darin. Ein Skript,
das nur wegen des Arbeitsverzeichnisses des Aufrufers funktioniert, ist eine
Falle für den Nächsten; der Arbeitsordner wird jetzt ausdrücklich benutzt,
mit Rückfall auf den bisherigen Weg. Die Sicherung des **Protokolls** ist
entfallen: `log/plugins` liegt auf dem LoxBerry fest auf der Ramdisk und ist
nach jedem Neustart ohnehin leer.

**Das Lob für die Konfigurationsdateien.** Es hieß, das `.tmp`+`rename`-Muster
sei bei den JSON-Dateien bereits vorbildlich umgesetzt und fehle nur bei den
kleinen Merkdateien. Es war umgekehrt: die `spot.json` wurde mit einem
einfachen `file_put_contents` geschrieben, also gekürzt und neu gefüllt. Beide
Stellen schreiben jetzt über `spot_config_save()` mit temp und `rename`.

### Zusätzlich

Der Endpunkt `spot.php` liegt im unangemeldeten Bereich und kann mehr als
lesen: `?say=1` spielt eine Ansage über die Lautsprecher, `?ptest=1` löst eine
Pushnachricht aus. Es gibt jetzt ein **freiwilliges** Token im Reiter
*Einbindung in Loxone* (Vergleich mit `hash_equals`). Freiwillig, weil ein
Pflichttoken bei jedem bestehenden Aufbau die Werte im Miniserver abreißen
ließe; die Knöpfe auf der Plugin-Seite führen es automatisch mit. Außerdem
neu: `prerelease.cfg`, die bisher fehlte, obwohl `PRERELEASECFG` gesetzt war.

## Fassung 1.1.1 — aufgeräumt

### Der Cron-Lauf lag im unangemeldeten Web-Verzeichnis

`cron.php` stand unter `webfrontend/html/`. LoxBerry veröffentlicht diesen
Ordner als `/plugins/<ordner>/` **ohne Anmeldung** — jeder im Netz konnte

    http://<loxberry>/plugins/spotpreis/cron.php

aufrufen und damit den Minutenlauf auslösen: Sprachansage, Pushnachricht,
MQTT-Veröffentlichung und, wenn eingeschaltet, `spot_marstek_control()` —
ein HTTP-Aufruf an den Hausspeicher mit Ladeleistung und Laufzeit.

Ein Cron-Skript wird von der Kommandozeile gestartet, nicht vom Browser. Es
liegt jetzt unter `bin/`, wo es über HTTP gar nicht erreichbar ist; `cron.01min`
zeigt auf `REPLACELBPBINDIR` statt `REPLACELBPHTMLDIR`. Die Bibliothek
`spot_lib.php` bleibt unter `webfrontend/html/`: sie wird auch vom
Miniserver-Endpunkt und von der Oberfläche gebraucht, definiert aber nur
Funktionen — ein Aufruf über HTTP liefert nichts.

### Reste eines automatischen Übersetzungslaufs

- **Drei Kommentare** gingen durch `spot_t()`. In einem war sogar ein Wort
  zerschnitten: `spot_t('TEXT.EINHEIT') . 'liches'` für „Einheitliches" — auf
  Englisch wäre daraus „Unitliches" geworden. Kommentare sind für den
  Entwickler, nicht für den Anwender; sie stehen wieder als Klartext da.
- **Fünf Schlüssel waren angelegt, aber nirgends angeschlossen**
  (`GNSTIG`, `SAUBER`, `BRSENPREIS_NEGATIV`, `FESTER_TARIF_IST_GNSTIGER_UM`,
  `DEN_GEPFLEGTEN_MONATSMENGEN`). Sie gehören zu Texten, die in PHP-Ternären
  stehen — die der automatische Lauf nicht erwischt hat. Sie sind jetzt
  angeschlossen, nicht gelöscht.
- **Rund 50 weitere sichtbare Texte** hatten noch gar keinen Schlüssel:
  Monatsnamen, Spaltenköpfe der Baustein-Tabellen, die Sätze des
  Kostenvergleichs, die Achsenbeschriftung des Diagramms und die Meldungen
  nach einem Abruf.

Beide Sprachdateien hatten **mit 1.2.11 619 Schlüssel und waren
deckungsgleich**; jeder wurde benutzt, keiner fehlte, die Zahl der
`%s`-Platzhalter stimmte in beiden Sprachen überein. *(Die Zahl ist die von
damals. Heute sind es 893 — sie steht hier, weil dieses Kapitel eine
Fassung beschreibt, nicht den heutigen Stand.)*

Nur `ALLGEMEIN.JA`, `.NEIN` und `.SPEICHERN` waren tatsächlich tot und sind
entfernt. `REITER.MQTT` wurde damals mit entfernt, weil der Reiter in 1.1.1
kurzzeitig fehlte — er ist seither zurück, und der Schlüssel mit ihm.

### Weiteres

- **`uninstall/uninstall` fehlte.** Beim Deinstallieren blieben
  `config/plugins/<ordner>.backup.json` (die Sicherung der Tarifeinstellungen,
  bewusst *neben* dem Konfigordner) und `/tmp/spotpreis` liegen. Im MQTT-Broker
  bleibt nichts stehen — das Plugin sendet mit `publish`, nicht mit `retain`.
- **Die Reiter waren `<div>`, keine Verweise**, und den Reiterwunsch nahm die
  Seite nur per POST an. Alle Flächen stehen bis zum Lauf des JavaScripts auf
  `display:none` — ohne JavaScript war die Seite leer, und auf einen Reiter
  verlinken ging nicht. Jetzt echte Links mit `?tab=…`, und der Server setzt
  `sm-active` an Reiter und Fläche.

Bewusst **nicht** übersetzt: die 41 Loxone-Feldnamen (`Prio`, `MinSoc`, `ANN`),
die Protokolleinträge und die Voreinstellung `Wärmepumpe` — letztere ist ein
gespeicherter, vom Anwender änderbarer Wert, kein Oberflächentext.

## Lizenz

MIT — siehe [LICENSE](LICENSE).

## Marken und Gewährleistung

aWATTar ist eine Marke der aWATTar GmbH, Energy-Charts ein Angebot des
Fraunhofer-Instituts für Solare Energiesysteme ISE. Dieses Plugin steht in
keiner Verbindung zu diesen Einrichtungen und wird von ihnen weder
herausgegeben noch unterstützt. Es benutzt lediglich deren öffentlich
zugängliche Schnittstellen.

Die Preise dienen der Steuerung im eigenen Haus. Maßgeblich für die
Abrechnung ist allein das, was der Stromlieferant in Rechnung stellt — die
hier eingestellten Preisbestandteile sind Richtwerte und müssen selbst
geprüft werden.
