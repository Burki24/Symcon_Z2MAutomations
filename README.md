# Z2MAutomations

[![Symcon PHPModul](https://img.shields.io/badge/Symcon-PHPModul-blue.svg)](https://www.symcon.de/)
[![Symcon Version](https://img.shields.io/badge/Symcon-9.0%2B-blue.svg)](library.json)
[![License](https://img.shields.io/badge/License-PolyForm%20Noncommercial%201.0.0-blue.svg)](LICENSE)
[![Check Style](https://github.com/Burki24/Symcon_Z2MAutomations/actions/workflows/style.yml/badge.svg?branch=main)](https://github.com/Burki24/Symcon_Z2MAutomations/actions/workflows/style.yml?query=branch%3Amain)
[![Tests](https://github.com/Burki24/Symcon_Z2MAutomations/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/Burki24/Symcon_Z2MAutomations/actions/workflows/tests.yml?query=branch%3Amain)

[![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](#8-spenden)

![Z2MAutomations – visueller Automationsdesigner für bis zu acht Z2M-Systeme](docs/z2mautomations-title.webp)

Erstellt und verwaltet Automationen für Zigbee2MQTT: Geräteauslöser, Uhrzeiten,
Sonnenzeiten, Bedingungen, Szenen und Aktionsfolgen. Eine Automationszentrale
verwaltet bis zu acht Z2M-Systeme. **Hauptarbeitsbereich ist das eigene Webfrontend,
der Automationsdesigner im Browser.** Dort werden Automationen ohne Programmier-
oder YAML-Kenntnisse erstellt, bearbeitet und verwaltet.

Der Designer ist auf Deutsch und Englisch verfügbar. Die Sprache lässt sich
auch während einer Bearbeitung wechseln; offene Eingaben bleiben erhalten.

Die Regeln werden an eine eigene Zigbee2MQTT-Erweiterung übertragen und dort
nach dem Aktivieren selbstständig ausgeführt. Symcon muss dafür nicht weiterlaufen.
Die native Symcon-Kachel bietet einen zusätzlichen Zugang zum Designer. Die äußere Bedienleiste kann [Farben und Design aus dem Visu Toolkit](#visu-toolkit) übernehmen.

## Inhaltsverzeichnis

- [Screenshots](#screenshots)
- [1. Voraussetzungen](#1-voraussetzungen)
- [2. Funktionsumfang](#2-funktionsumfang)
- [3. Enthaltene Module](#3-enthaltene-module)
- [4. Installation](#4-installation)
- [5. Konfiguration in Symcon](#5-konfiguration-in-symcon)
- [6. Änderungen](#6-änderungen)
- [7. Lizenz](#7-lizenz)
- [8. Spenden](#8-spenden)

## Screenshots

### Webfrontend: Automationsdesigner

Der Browserdesigner ist der Hauptanlaufpunkt für die Einrichtung von Automationen.
Links werden Regeln und Geräte ausgewählt, in der Mitte ist der Ablauf mit
**Wenn**, **Nur wenn** und **Dann** sichtbar. Rechts stehen die Eigenschaften.

![Webfrontend mit Systemauswahl, Automationsübersicht und einer Beispielautomation](docs/screenshots/webfrontend.png)

### Alternative Kachelansicht

Derselbe Automationsdesigner lässt sich zusätzlich direkt in der nativen
Symcon-Kachel verwenden. Die Aufnahme zeigt die Ansicht als Kachel.

![Alternative Symcon-Kachelansicht mit vollständig eingebettetem Automationsdesigner](docs/screenshots/kachelansicht.png)

### Z2M-Verbindung

Hier werden die MQTT-Anbindung und das Basistopic des jeweiligen Z2M-Systems
eingerichtet sowie Verbindung und Erweiterungsstand angezeigt.

![Z2M-Verbindungsmodul mit MQTT-Einstellungen und Erweiterungsstand](docs/screenshots/z2m-verbindung.png)

### Konfigurationsformular der Automationszentrale

Die Zentrale ordnet die Verbindungen zu und bietet die Systemauswahl.
Mit **Automationsdesigner öffnen** geht es von hier in das eigene Webfrontend.

![Konfigurationsformular der Automationszentrale mit Systemauswahl und Button zum Öffnen des Browserdesigners](docs/screenshots/automationszentrale.png)

## 1. Voraussetzungen

- Symcon ab Version **9.0** mit PHP **8.5**.
- Ein erreichbares Zigbee2MQTT-System und eine passende Symcon-Instanz vom Typ
  **MQTT Client**, **MQTT Server** oder unser **MQTT 5 Client**.
- Für die Installation der Erweiterung muss externes JavaScript in Z2M bereits
  freigeschaltet sein. Die Library ändert diese Einstellung nicht.
- Für Aktionen zwischen getrennten Brokern eine MQTT-Bridge und passende
  Partnerfreigaben der beteiligten Z2M-Systeme.
- Die native Großansicht der Kachel ist ab Symcon 9.1 verfügbar; unter 9.0
  steht der Designer innerhalb der normalen Kachel zur Verfügung.

Praxisnachweise liegen für Symcon 9.0 und 9.1 sowie Z2M 2.14.2 und 2.14.2-dev
vor. Umfang und Grenzen stehen in der [Kompatibilitätsübersicht](docs/COMPATIBILITY.md).

## 2. Funktionsumfang

- Geräteautomationen für Taster, Bewegungsmelder und andere Gerätezustände;
  mehrere Auslöser können dieselbe Regel unabhängig starten.
- Zeitautomationen mit mehreren Uhrzeiten, Wochentagen sowie Sonnenauf- und
  Sonnenuntergang mit Zeitversatz.
- Bedingungen für beispielsweise Helligkeit, Temperatur und Zeitfenster.
- Geräte und Gruppen schalten, Helligkeit und Farbe setzen und vorhandene
  Z2M-Szenen aufrufen.
- Mehrere Aktionen mit Wartezeiten ausführen und Aktionsfolgen in verschiedenen
  Automationen wiederverwenden.
- Bis zu acht Z2M-Systeme mit getrennten Entwürfen in einer Zentrale verwalten;
  freigegebene Geräte und Gruppen anderer Systeme als Aktionsziele verwenden.
- Vorhandene Z2M-Automationen einlesen und unterstützte Symcon-Ereignisse nach
  Vorschau als ausgeschaltete Entwürfe importieren.
- Automationen erstellen, bearbeiten, kopieren und löschen; gespeicherte Regeln
  aktivieren und stoppen sowie einzelne Abläufe einmal starten oder beenden.
- Bei erneuter Auslösung ignorieren, neu starten oder die Wartezeit zurücksetzen;
  automatischen Wiederanlauf nach einem Z2M-Neustart einstellen.
- Wartende Automatikläufe nach einem Z2M-Neustart wahlweise fortsetzen; bei bereits
  abgelaufener Wartezeit die ausstehende Aktion nachholen oder den Lauf beenden.

Die Bedienung der einzelnen Funktionen steht in der README des jeweiligen Moduls.

## 3. Enthaltene Module

- [Zigbee2MQTT Automationszentrale](Z2MAutomations/README.md)
  - Eine zentrale Instanz zum Erstellen, Bearbeiten, Prüfen und Übertragen der
    Automationen für bis zu acht Z2M-Systeme.
  - Stellt das eigene Webfrontend als Hauptoberfläche zur Einrichtung der
    Automationen bereit. Der vollständige Designer ist zusätzlich in der
    nativen Symcon-Kachel nutzbar.
  - Die Zentrale benötigt keine eigene MQTT-Schnittstelle.
- [Zigbee2MQTT Verbindung](Z2MConnection/README.md)
  - Eine Verbindungsinstanz je Z2M-System, verbunden mit dessen vorhandenem
    MQTT Client, MQTT Server oder MQTT 5 Client.
  - Stellt die Verbindung zum jeweiligen Z2M-System sowie dessen Erweiterungsstand
    und Gerätedaten für die Zentrale bereit.
  - Die Modulanleitung enthält auch die
    [Einrichtung mehrerer Mosquitto-Broker](Z2MConnection/README.md#bis-zu-acht-mqtt-broker-miteinander-verbinden).

## 4. Installation

Im **Module Store** nach **Z2MAutomations** suchen und den **Beta-Kanal**
wählen. Hinweise zu Sicherung, Einrichtung und Rückmeldungen stehen in der
[Beta-Anleitung](docs/BETA.md). Den Prüfstand des nächsten Updates nennt die
[Beta-Abnahme](docs/BETA_ABNAHME.md).

Alternativ die Library über die Symcon-Modulverwaltung aus dem Repository
[Burki24/Symcon_Z2MAutomations](https://github.com/Burki24/Symcon_Z2MAutomations) hinzufügen.
Als Zweig **main** verwenden.

## 5. Konfiguration in Symcon

1. Je Z2M-System eine Instanz **Zigbee2MQTT Verbindung** anlegen und dem passenden
   MQTT Client, MQTT Server oder MQTT 5 Client zuordnen. Das Z2M-Basistopic eintragen, die
   MQTT-Anbindung im Modul aktivieren und die Verbindung prüfen.
2. Eine **Zigbee2MQTT Automationszentrale** anlegen. Im Bereich **Z2M-Systeme**
   die gewünschten Verbindungen anhaken und **Systemzuordnung übernehmen** wählen.
3. Für jedes System den Erweiterungsstand prüfen und die Erweiterung bei Bedarf
   installieren. Unter **Direkt aus Z2M einrichten** auf **Z2M-Automationen sicher
   einlesen** klicken, die Vorschau prüfen und **Verbindung übernehmen und Entwurf
   einrichten** bestätigen. Dieser Schritt ist auch bei einem noch leeren Z2M-System
   nötig; er legt dessen lokalen Entwurf an und verändert keine Automationen in Z2M.
4. In der Zentrale auf **Automationsdesigner öffnen** klicken. Das eigene
   Webfrontend öffnet sich im Browser. Dort das gewünschte **Z2M-System** auswählen
   und über **+ Neue Automation** die Regel mit Auslösern, optionalen Bedingungen
   und Aktionen zusammenstellen.
5. Die Änderungen in den lokalen Entwurf übernehmen. Neue Regeln beginnen
   ausgeschaltet; vor der gewünschten Nutzung den Regelschalter einschalten.
6. Den Entwurf in Z2M prüfen, speichern und die gespeicherten Automationen
   aktivieren. Erst dann führt Z2M die eingeschalteten Regeln aus.

In Schritt 8 bietet die Übermittlungsbestätigung **Bisherigen Betrieb anschließend
wieder aufnehmen** an. Die Option ist bei jeder Übermittlung zunächst aus und
steht nur bei zuvor bestätigt aktivem Betrieb zur Verfügung. Die Wiederaufnahme
erfolgt erst nach erfolgreicher Prüfung, bestätigter Speicherung und Rückprüfung.

Nach der Zuordnung liest der Browserdesigner beziehungsweise die Kachel beim
Verbinden die vorhandenen Automationen ein und führt sie mit lokalen Ergänzungen
zusammen. Unterschiedliche Fassungen derselben Regel werden zur Auswahl gezeigt.
Unter **Arbeitsstand wählen** lassen sich ausgewählte Regeln samt benötigter
Aktionsfolgen als **`.z2mad`** sichern und einem gewählten Netz hinzufügen.
**`.z2map`** sichert die Entwürfe aller zugeordneten Netze. Auch ältere
**`.z2ma`**-App-Projekte lassen sich als Quelle auswählen. Neue importierte Regeln
bleiben ausgeschaltet; eine lokale Zusammenführung kann bis zur nächsten Änderung
über die automatische Sicherung zurückgenommen werden.
Neue Regeln bleiben bis zur ausdrücklichen Freigabe ausgeschaltet. Die bisherige
Wiederanlaufeinstellung bleibt erhalten; unterbrochene Einzelläufe werden nicht
wiederholt. Ohne die Option bleibt der Betrieb nach dem Speichern gestoppt.
Bei unbestätigter Wiederaufnahme den Betriebsstatus lesen; die App wiederholt
keinen Start automatisch.

Eine Zentrale genügt für bis zu acht Z2M-Systeme. Mehrere Systeme können denselben
MQTT-Broker verwenden, wenn sie unterschiedliche Basistopics besitzen. Für getrennte
Broker beschreibt die [Modulanleitung der Verbindung](Z2MConnection/README.md#bis-zu-acht-mqtt-broker-miteinander-verbinden)
die Einrichtung. Empfangende Systeme benötigen zusätzlich eine gespeicherte
[Partnerfreigabe](Z2MAutomations/README.md#partnerfreigaben-im-browserdesigner)
für das sendende System; die Gegenrichtung wird separat erlaubt.

Nach einem Library-Update den Erweiterungsstand je System prüfen und bei einem
Updatehinweis die mitgelieferte Erweiterung über die Zentrale installieren.
Die Gerätedaten werden anschließend automatisch nachgeladen; Entwürfe bleiben
erhalten. Ein Erweiterungsupdate kann laufende Abläufe kurz unterbrechen.

Die weitere Konfiguration und Bedienung des Webfrontends stehen in der
[Anleitung zum Browserdesigner](Z2MAutomations/README.md#automationsdesigner-im-browser).
Die MQTT-Einrichtung ist in der README des Verbindungsmoduls beschrieben.

### Visu Toolkit

Die Einstellung gilt nur für die äußere Bedienleiste der nativen Kachel. Der eingebettete Automationseditor behält seine Gestaltung.

Mit dem [Visu Toolkit von Heiko (pitti)](https://community.symcon.de/t/modul-visu-toolkit-html-kacheln-ohne-flackern/145216) kann eine **Visu Zentrale** die Farben mehrerer Ansichten steuern. Die Farben werden automatisch zugeordnet. Die eigene Gestaltung funktioniert auch ohne Toolkit.

1. Richte im Visu Toolkit eine **Visu Zentrale** ein. Für das vollständige Design brauchst du Visu Toolkit ab Version 1.5 und eine Kachelvisualisierung mit eigenem Design. Wähle diese Visualisierung in der Zentrale aus.
2. Öffne im **Kacheldesigner** den Bereich **Farben**. Wähle unter **Gestaltungsquelle** die Zentrale und den gewünschten Umfang. Bei mehreren Zentralen helfen Name und Instanz-ID bei der Auswahl.
3. Speichere mit **Übernehmen**. Prüfe danach im Designer, welche Farben die Zentrale liefert.

| Gestaltungsquelle | Wirkung |
| --- | --- |
| **Eigene Gestaltung verwenden** | Das ist die Voreinstellung. Mit dieser Wahl gelten wieder die gespeicherten lokalen Einstellungen. |
| **Farben aus Visu Toolkit übernehmen** | Die Ansicht übernimmt die passenden Palettenfarben und Farbrollen. |
| **Vollständiges Design aus Visu Toolkit übernehmen** | Zusätzlich gelten die passenden Designwerte der Kachelvisualisierung, etwa für Hintergrund, Text und Akzent. |

**Farbrollen** beschreiben, wofür eine Farbe steht. Das Toolkit unterscheidet Information (`info`), Erfolg (`ok`), Warnung (`warning`), Fehler (`error`), Ereignis (`event`), Aufgabe (`task`), Neutral (`neutral`) und Alle (`all`). Jede Ansicht nutzt die für sie passenden Rollen.

Die Linie unter einer Statusmeldung nutzt Information, Erfolg, Warnung oder Fehler.

Beim vollständigen Design hat die **Design-Akzentfarbe** für Auswahl und Fokus Vorrang. Fehlt sie, gilt die bisherige Farbzuordnung.

**Textkontrast der Auswahl automatisch korrigieren (Design-Akzentfarbe)** ist standardmäßig aus. Bei einem Kontrast unter 4,5:1 wechselt die Schrift auf fokussierten und gedrückten Tasten zu Schwarz oder Weiß. Die gespeicherten Farben bleiben erhalten.

**Wenn die Auswahl oder Farben fehlen**

- Ohne kompatible Zentrale und ohne gespeicherte Zuordnung bleibt die Auswahl ausgeblendet.
- Beim vollständigen Design bedeutet **16/16**, dass die Zentrale alle 16 Designparameter liefert. Welche davon die Ansicht verwendet, hängt vom Modul ab.
- Fehlt das eigene Design, bleiben die verfügbaren Toolkit-Farben aktiv. Für fehlende Werte und bei Ausfall der Zentrale gelten die bisherigen Einstellungen.

Im [Kacheldesigner](Z2MAutomations/README.md#kacheldesigner) siehst du, wie sich die Farben auf Status, Tastaturfokus und gedrückte Schaltflächen auswirken.

## 6. Änderungen

Neue Funktionen und Fehlerkorrekturen stehen im [Changelog](CHANGELOG.md).

## 7. Lizenz

[PolyForm Noncommercial License 1.0.0](LICENSE).

## 8. Spenden

Mit einer freiwilligen Spende kannst du die Weiterentwicklung dieses Projekts unterstützen.

[![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](https://www.paypal.me/BurkhardKneiseler)
