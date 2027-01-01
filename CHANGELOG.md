# Versions-Historie

- 2.0.2 @ 01.01.2027 13:36
  - update submodule CommonStubs
    - Konstanten `OBJECTID_INVALID`/`OBJECTID_MIN`/`OBJECTID_MAX`, Stand der Umstellung in `Migrate()`
    - Übersetzung: Schaltfläche „Update abschließen“
    - nur noch IPSModuleStrict
    - Fix: Maskierung in Debug-Ausgaben

- 2.0.1 @ 26.12.2026 16:28
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 19.12.2026 14:17
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Darstellungen: Vorgabe für bestehende Instanzen nur noch über `Migrate()`
    - Unterstützung von `IPSModuleStrict`

- 1.7 @ 18.12.2026 15:20
  - Neu: `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen)
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (Test mit `log_no_parent`/`collectApiCallStats`), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich
  - update submodule CommonStubs
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte rot, Abstufung der Einheit, Dauer/Datenrate
    - Vorgabe `use_presentation` nur noch über `Migrate()`, `IsNewInstance()` entfernt

- 1.6.2 @ 14.12.2026 11:54
  - update submodule CommonStubs
    - Darstellungen zur Laufzeit und ohne Zuordnungen: GetVarProfileDef(), UpdateVariablePresentation(), RefreshVariablePresentation(), VarProfile2SimplePresentation()
    - Aufzählung: Profil-Suffix an den Texten
    - IsNewInstance(); Darstellungen bei neuen Instanzen voreingestellt

- 1.6.1 @ 14.12.2026 11:33
  - Änderung: Tage mit Symbol (Test, ob ein Modul-Update geänderte Darstellungen ohne „Übernehmen“ nachführt)

- 1.6 @ 13.12.2026 14:23
  - Neu: Testvariablen für Variablenprofile mit Platzhaltern in den Zuordnungen (Prozent mit/ohne Aktion, Luftqualität mit Farben je Schwelle, Tage, Energie)
  - update submodule CommonStubs
    - Darstellungen: Platzhalter in Zuordnungen (Wertanzeige bzw. Schieberegler mit Intervallen), Intervalle vollständig

- 1.5 @ 13.12.2026 13:04
  - Neu: Erprobung von Darstellungen statt Variablenprofilen (ab Symcon 9.0), wählbar per Instanz-Eigenschaft; Testvariablen mit eigenen und Standard-Variablenprofilen, mit und ohne Aktion, Float-Profil mit Schwellwerten und Icons, Variable mit per Eigenschaft abschaltbarer Aktion
  - interne Änderungen: Definition der Variablenprofile in ModuleVarProfile()
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen: `RegisterPresentationProperty()`, `UsePresentation()`, `GetPresentationFormItem()`, `CommonMaintainVariable()`, `VarProfile2Presentation()`

- 1.4 @ 12.12.2026 16:11
  - interne Änderungen: CHANGELOG aus README ausgelagert, GitHub-Action entfernt
  - update submodule CommonStubs
    - Korrekturen für veralteten PHP-Code
    - `UnregisterHook()`, `CleanupHook()`, `UnregisterOAuth()`, `CleanupOAuth()`
    - `GetOAuthState()`, `CheckOAuthState()`, `ClearOAuthState()`
    - `MaskSecrets()` inkl. optionaler unmaskierter Ausgabe
    - `ClearModuleStats()`, `msec2str()`, `GetModuleInfo()`, `RegexpPattern()`
    - Submodul `.style` in CommonStubs entfernt

- 1.3 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.2 @ 03.11.2023 11:06
  - update submodule CommonStubs

- 1.1 @ 25.05.2022 17:29
  - interne Funktionen sind nun entweder private oder nur noch via IPS_RequestAction() erreichbar

- 1.0.2 @ 27.04.2022 16:41
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)

- 1.0.1 @ 19.04.2022 07:55
  - Initiale Version
