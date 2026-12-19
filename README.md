[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Rumpfmodul ohne eigene Funktion; dient als Testträger.

Aktuell: Erprobung von Darstellungen (ab Symcon 9.0) als Alternative zu Variablenprofilen.
- Die Instanz-Eigenschaft _Darstellungen statt Variablenprofilen verwenden_ legt fest, ob die Variablen wie bisher ein Variablenprofil (in der Darstellung „Legacy-Profil“) oder eine Darstellung erhalten. Unterhalb von Symcon 9.0 wird die Eigenschaft nicht angezeigt; es bleibt bei Variablenprofilen.
- Eigene Variablenprofile mit Werte-Zuordnungen werden umgesetzt: Variablen mit Aktion erhalten die Darstellung _Aufzählung_, Variablen ohne Aktion die Darstellung _Wertanzeige_ (Integer/Float mit Intervallen, Boolean/String mit Optionen; Farben als Schriftfarbe).
- Schwellwerte (z. B. Float-Profil mit Werten ab 0, 20, 80) werden zu Intervallen vom jeweiligen Wert bis vor den nächsten; Icons der Zuordnungen werden übernommen (die Kachel-Visualisierung setzt klassische Icon-Namen wie `Warning` oder `Ok` selbst um).
- Platzhalter in den Namen der Zuordnungen (`%d`, `%d%%`, `%.1f kWh`) ersetzt eine Darstellung nicht; sie werden zu Intervallen ohne festen Text, mit Präfix/Suffix und Nachkommastellen aus dem Format. Unterhalb der ersten Zuordnung bleibt die Anzeige wie im Profil leer. Mit Aktion wird daraus ein _Schieberegler_ mit dem Bereich des Profils (Variablen _Prozent_, _Prozent mit Aktion_, _Luftqualität_, _Tage_, _Energie_).
- Wird die Aktion einer Variablen ab- oder zugeschaltet, wechselt die Darstellung mit (Variable _Wählbarer Modus_).
- Variablen mit Standardprofilen (z. B. `~Switch`, `~UnixTimestamp`) behalten ihr Profil.
- Lehnt Symcon eine Darstellung ab, wird eine Warnung protokolliert und die Variable erhält das Variablenprofil.

## 2. Voraussetzungen

- Symcon ab Version 8.2

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Installation des Moduls

Im [Module Store](https://www.symcon.de/service/dokumentation/komponenten/verwaltungskonsole/module-store/) ist das Modul unter dem Suchbegriff *TestModule* zu finden.<br>
Alternativ kann das Modul über [Module Control](https://www.symcon.de/service/dokumentation/modulreferenz/module-control/) unter Angabe der URL `https://github.com/demel42/TestModule.git` installiert werden.

### b. Einrichtung in IPS

## 4. Funktionsreferenz

alle Funktionen sind über _RequestAction_ der jew. Variablen ansteuerbar

### Variablen

| Ident      | Bezeichnung           | Typ     | Variablenprofil  | Aktion |
| :--------- | :-------------------- | :------ | :--------------- | :----- |
| YesNo      | Ja/Nein               | boolean | TestModule.YesNo | ja     |
| Mode       | Modus                 | integer | TestModule.Mode  | ja     |
| State      | Zustand               | integer | TestModule.Mode  | nein   |
| Switch     | Schalter              | boolean | ~Switch          | ja     |
| Level      | Füllstand             | float   | TestModule.Level | nein   |
| Selectable | Wählbarer Modus       | integer | TestModule.Mode  | per Eigenschaft |
| Percent    | Prozent               | integer | TestModule.Percent | nein |
| PercentAction | Prozent mit Aktion | integer | TestModule.Percent | ja   |
| Quality    | Luftqualität          | integer | TestModule.Quality | nein |
| Days       | Tage                  | integer | TestModule.Days  | nein   |
| Energy     | Energie               | float   | TestModule.Energy | nein  |
| LastUpdate | Letzte Aktualisierung | integer | ~UnixTimestamp   | nein   |

## 5. Konfiguration

### TestModule Device

#### Properties

| Eigenschaft               | Typ      | Standardwert | Beschreibung |
| :------------------------ | :------  | :----------- | :----------- |
| Instanz deaktivieren      | boolean  | false        | Instanz temporär deaktivieren |
| Darstellungen statt Variablenprofilen verwenden | boolean | _[1]_ | ab Symcon 9.0: Darstellungen statt Variablenprofilen |
| Variable "Wählbarer Modus" mit Aktion | boolean | true | Variable _Wählbarer Modus_ bedienbar oder nur Anzeige |
|                           |          |              | |
| - Protokollierung und Debug - | |              | |
| Meldung bei inaktivem Gateway | boolean | true      | Test des Panels |
| Daten von API-Aufrufen sammeln | boolean | false    | Test des Panels |
|                           |          |              | |

_[1]_: Voreinstellung bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen (über `Migrate()`) weiterhin Variablenprofile.

#### Aktionen

| Bezeichnung                | Beschreibung |
| :------------------------- | :----------- |

### Variablenprofile

Es werden folgende Variablenprofile angelegt:
* Boolean<br>
TestModule.YesNo
* Integer<br>
TestModule.Mode, TestModule.Percent, TestModule.Quality, TestModule.Days
* Float<br>
TestModule.Level, TestModule.Energy

## 6. Anhang

### GUIDs
- Modul: `{E6FC697B-BC75-1CF1-F773-5BC8D7FE9B8F}`
- Instanzen:
  - TestModuleDevice: `{09A2F3FA-5CC8-ADF2-254D-39A8E3261D70}`
- Nachrichten:

### Quellen

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
