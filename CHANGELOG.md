# Unveröffentlicht

Laufende Änderungs- und Funktionsübersicht einschließlich des bereits mit Beta
0.189 verfügbaren Grundumfangs. Die Abgrenzung des nächsten Beta-Updates und der
geprüfte Quellstand stehen in [der Beta-Abnahme](docs/BETA_ABNAHME.md).
Versionsnummer und Veröffentlichungsdatum werden dem endgültigen
Veröffentlichungscommit zugeordnet; die automatische Versionierung bleibt maßgeblich.

## Neu

- Der Kacheldesigner übernimmt auf Wunsch Farben oder das vollständige Design einer Visu Zentrale aus dem Visu Toolkit. Änderungen erreichen die offene Bedienleiste. Für den Design-Akzent lässt sich die Textkontrastkorrektur zuschalten.
- Der Kacheldesigner bietet eigene Farben für die äußere Symcon-Kachel. Der eingebettete Automationseditor behält seine Gestaltung.
- Unter **Spenden / Schenkung** öffnet das PayPal-Logo in jeder Instanzkonfiguration die PayPal.Me-Seite des Autors.
- Z2MConnection unterstützt zusätzlich unseren **MQTT 5 Client** als Gateway.
  Auswahl, Transportstatus, zentrale Systemzuordnung und Übernahmevorschau
  verwenden dieselbe Liste unterstützter Gateways. Der vorhandene
  PUBLISH-Datenvertrag bleibt erhalten; bestehende Verbindungen, Abonnements
  und Zugangsdaten werden nicht automatisch verändert. Debug erklärt die
  Gateway-Erkennung und eine abgelehnte Zuordnung.

- Eine gemeinsame Übersicht zeigt die gespeicherten Automationen aller
  zugeordneten Z2M-Systeme, deren Freigaben und den bestätigten Betriebszustand.
  Bei unterbrochener Verbindung bleiben frühere Beobachtungen als solche erkennbar.

- Browserdesigner und Kachel gleichen frisch gelesene Z2M-Automationen mit dem
  lokalen Entwurf ab. Unabhängige Änderungen lassen sich zusammenführen;
  widersprüchliche Änderungen werden je Eintrag entschieden und lokal gesichert.
  Ausgewählte Regeln als `.z2mad` und lokale Arbeitsstände als `.z2map` austauschen
  und einem vorhandenen System zuordnen. Neu hinzugefügte Regeln beginnen aus.

- Der Gerätekatalog erhält Fenstergriffstellungen, Sensorwerte und andere
  typisierte Eigenschaften unabhängig von der Grenze der alten Auswahllisten.
  Später eingelesene Geräte verschwinden dadurch nicht mehr bei vielen
  Gerätefunktionen. Die Auswahl erklärt Zustands- und Messwertkanäle; gemischte
  Geräte bleiben für beide Arten nutzbar.

- Browserdesigner und Kachel bieten bei der Übermittlung die ausdrückliche
  Option, den bisherigen Automatikbetrieb nach bestätigter Speicherung und
  Rückprüfung wieder aufzunehmen. Sie ist standardmäßig aus, erhält die bisherige
  Wiederanlaufeinstellung und vergibt keine Freigaben für neue Regeln.

- Systemübergreifende Automationen zeigen gestoppte, unbekannte und aktive
  Zielnetze mit verständlichen Hinweisen. Ein direkter Wechsel öffnet deren
  Betrieb; anschließend führt ein Button zum ursprünglichen Netz zurück.
  Die Aktivierung nennt die gespeicherten freigegebenen Regeln. Partnerempfang
  ohne eigene aktive Regeln wird gesondert erklärt.

- Im Formular für neue und vorhandene Automationen lassen sich Z2M-Netze
  auch im Browserdesigner und in der Kachel für Bedingungen und Aktionen wählen.
  Fehlende Partnerfreigaben und nicht bestätigte Gerätekataloge werden erklärt;
  Geräteauslöser bleiben lokal.

- Gerätebausteine im Ablauf und ihre Eigenschaften zeigen das zugehörige
  Z2M-Netzwerk mit Systemname und Basistopic, auch bei Partnergeräten.

- Im Browserdesigner und in der Kachel den lokalen Entwurf in Schritt 6 direkt
  aus dem ausgewählten Z2M-System aktualisieren. Eigene Änderungen bleiben bis
  zur ausdrücklichen Ersetzungsbestätigung erhalten; eine private Sicherung
  ermöglicht die lokale Wiederherstellung. Die Übermittlung nach Z2M bleibt separat.

- Nummerierter Arbeitsplatz im Browserdesigner und in der Kachel: Einrichtung,
  Entwurf, Prüfung, bestätigte Übermittlung und Betrieb haben eigene Bereiche.
  Fehler lassen sich an der benannten Stelle korrigieren; Freigabeschalter sind
  direkt unter Betrieb erreichbar. Der Übermittlungsablauf führt nach Bestätigung
  durch Statusprüfung, nötigen Stopp, erneute Prüfung und bestätigtes Speichern.
  Der Start bleibt separat. Sprache wird zentral gewählt, YAML bei Bedarf in
  Schritt 5 exportiert. Vorhandene Symcon-Verbindungen und Entwürfe bleiben erhalten.

- Gerätewerte ausdrücklich freigegebener Partnersysteme als Bedingungen
  verwenden. Jede Prüfung fragt die zuständige Erweiterung nach einer frischen
  Entscheidung. Fehlende Werte, gestoppte Empfänger und Zeitüberschreitungen
  verhindern die Aktion.

- Im Browserdesigner und in der Kachel Automationen in einem Formular erstellen
  und den vollständigen Systementwurf optional als YAML herunterladen. Neue
  Regeln beginnen ausgeschaltet. Die Übernahme nach Zigbee2MQTT bleibt separat.

- Eigene, automatisch steigende Erweiterungsversion ab 0.2.0. Geänderte
  Erweiterungsquellen erhöhen beim Bauen die letzte Versionszahl; unveränderte
  Builds behalten ihre Version. Verbindung, Zentrale und Webdesigner zeigen
  Versionsnummer und Buildkennung gemeinsam an.

- Je Automation wählen, ob ein wartender Lauf nach einem Z2M-Neustart fortgesetzt
  wird. Bei bereits abgelaufener Wartezeit lässt sich die ausstehende Aktion
  nachholen oder der Lauf beenden. Bereits erledigte Aktionen werden nicht
  wiederholt. Standard bleibt der Abbruch des unterbrochenen Laufs.
- Eine Automationszentrale verwaltet bis zu acht Z2M-Systeme mit getrennten
  Entwürfen und vorhandenen Symcon-MQTT-Verbindungen. Geräte und Kanäle können
  im Browserdesigner gesucht und ohne YAML-Kenntnisse ausgewählt werden.
- Geräteereignisse, Messwerte, mehrere Uhrzeiten und Sonnenzeiten mit Zeitversatz
  als Auslöser. Mehrere Geräte können dieselbe Regel unabhängig starten.
- Bedingungen für Gerätewerte, Wochentage und Zeitfenster; Geräte und Gruppen
  schalten, Helligkeit und Farbe setzen sowie vorhandene Z2M-Szenen aufrufen.
- Aktionsschritte mit Wartezeiten und wiederverwendbare Aktionsfolgen.
  Reihenfolge per Drag & Drop oder Pfeilbuttons ändern.
- Regeln erstellen, bearbeiten, kopieren, löschen und filtern. Neue Regeln und
  Kopien beginnen ausgeschaltet. Unterstützte Symcon-Ereignisse lassen sich nach
  Vorschau als ausgeschaltete Entwürfe übernehmen; Originalereignisse bleiben erhalten.
- Gerichtete Partnerfreigaben für Aktionen zwischen Z2M-Systemen. Bestehende
  Freigaben bleiben beim Bearbeiten erhalten; vor einem Entzug werden betroffene
  Regeln angezeigt. Getrennte Broker benötigen eine passende MQTT-Bridge.
- Entwürfe ausdrücklich prüfen und speichern, gespeicherte Regeln aktivieren
  oder stoppen und einzelne Abläufe mit Bedingungsprüfung einmal starten.
  Bei erneuter Auslösung ignorieren, neu starten oder die Wartezeit verlängern.
- Automatischer Wiederanlauf nach Z2M-Neustart ist einstellbar. Aktivierte Regeln
  laufen in der eigenen Z2M-Erweiterung und benötigen kein laufendes Symcon.
- Nach einem Z2M-Neustart wird der Erweiterungs- und Betriebsstatus automatisch
  bestätigt. Falls die Erweiterung noch startet, wird nur die lesende Statusabfrage
  höchstens dreimal versucht. Manuelle Aufträge haben Vorrang; Schalt- und
  Speicheraufträge werden nicht wiederholt.
- Erweiterungsinstallation je System mit Bestätigung, Buildvergleich und
  anschließendem Geräteabruf. Zeitbegrenzte Debug-Aufzeichnungen erklären
  Abläufe und systemübergreifende Aktionen.
- Gemeinsamer Browserdesigner auf Deutsch und Englisch, mit Hell-/Dunkelansicht,
  responsivem Layout und Sprachwechsel ohne Verlust offener Eingaben.
  Derselbe Designer ist zusätzlich in der nativen Symcon-Kachel verfügbar.
- Vorhandene Z2M-Automationen sicher einlesen und bisherige Einzelinstanzen
  mit privaten Sicherungen und lokalem Rückweg übernehmen. Die ausführliche
  Einrichtung mehrerer Mosquitto-Broker steht in der Verbindungsanleitung.

## Fixes

- Beim gemeinsamen Laden mit anderen Bibliotheken im selben PHP-Prozess werden bereits geladene Debug- und Darstellungshelper wiederverwendet.
- Der Designer startet nach Ablauf der zweiminütigen Übertragungsfrist
  keinen weiteren Befehl, auch wenn eine Prüfung erst danach erfolgreich
  zurückkommt. Bereits bestätigte Speicherungen bleiben erhalten.
- Im Designer haben die Netzwerkzeilen einen gleichmäßigen Rahmen. Statustexte,
  Farben und die Position der Schaltflächen bleiben erhalten.

- Z2MConnection kann den **MQTT 5 Client** aus der eigenständigen Library **MQTT5Klient** als Gateway auswählen und verwenden. Der frühere MQTT 5 Client aus dem kombinierten Broker-Paket wird weiterhin unterstützt.

- Browserdesigner und Kachel prüfen benötigte Partner-Gerätedaten vor einem
  Betriebsstopp. Bei fehlenden Daten wird nichts gestoppt oder übertragen;
  der Hinweis führt zum Aktualisieren im Partner-System. Die Prüfung erfasst
  auch Bedingungen und Aktionsfolgen. Die abschließenden Prüfungen vor dem
  Speichern und die ausdrückliche Wiederaufnahme bleiben erhalten.

- Bei kurzzeitig beschäftigtem Modul zeigt die Ansicht im Browserdesigner und
  in der Kachel zunächst einen Wartehinweis und lädt mehrmals begrenzt nach.
  Erst nach erfolgloser Wartephase erscheint der Lesefehler. Teilweise geladene
  alte Gerätekataloge werden verworfen; Übertragung und Steuerbefehle werden
  nicht wiederholt. Dauerhafte Lesefehler bleiben sichtbar.

- Die geführte Übermittlung im Browserdesigner und in der Kachel übernimmt
  neue Automationen auch bei gespeicherter Wiederanlaufoption. Ein bestätigter
  Stopp entzieht den aktiven Wiederanlauf, behält aber diese Einstellung.
  Der Ablauf unterscheidet beides, bevor er den vollständigen Entwurf speichert.

- „Werte setzen → Umschalten“ wird für bedienbare State-Kanäle einschließlich
  L1/L2 beim Anlegen und Bearbeiten akzeptiert. Native TOGGLE-Werte bleiben bei
  Wiederöffnen, gemeinsam gesetzten Werten und YAML-Ausgabe unverändert erhalten.

- Hinweise zu fehlenden oder unbestätigten Gerätedaten nennen im Browserdesigner
  und in der Kachel Schritt 4 und die tatsächliche Aktualisierungsschaltfläche.
  Die hervorgehobene Schaltfläche steht direkt im Warnhinweis unter der
  Systemauswahl und öffnet den Bereich. In Schritt 4 entfällt der zusätzliche
  Navigationshinweis; dort ist „Gerätedaten aktualisieren“ hervorgehoben.
  Andere Hinweise und Fehler bleiben sichtbar. Der Abruf startet erst über
  die ausdrücklich gewählte Aktualisierung.

- Zentral verwaltete Z2M-Verbindungen zeigen anstelle des gesperrten
  Installationsbuttons die zuständige Automationszentrale mit Name und Instanz-ID.
  Dadurch erscheint keine wirkungslose Sicherheitsabfrage mehr. Eigenständige
  Verbindungen behalten die Installation mit ausdrücklicher Bestätigung.

- Entwürfe, Auswahl und offene Eingaben bleiben bei Systemwechseln, Geräteabruf
  und Zugangserneuerung erhalten. Veraltete oder parallele Aufrufe werden
  verständlich abgewiesen, ohne unbestätigte Schreibbefehle erneut zu senden.
- Detaillierte Prüfungsfehler nennen die betroffene Regel und Angabe und bleiben
  bei Statusabfragen erhalten. Entwurf, gespeicherter Stand und Automatikbetrieb
  werden in der Oberfläche getrennt angezeigt.
- Mausradbedienung an verschachtelten Scrollgrenzen sowie Darstellung und
  Texttransport in der nativen Kachel korrigiert.
- Gateway-/Topicauswahl, einzelne Gerätekanäle, Vorbelegung vorhandener Regeln
  und die Bedienung des Designers über HTTP im lokalen Netzwerk korrigiert.

Die unveränderte bisherige Entwicklungsübersicht steht im
[Entwicklungsverlauf](docs/history/CHANGELOG_DEVELOPMENT.md).
