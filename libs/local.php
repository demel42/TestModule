<?php

declare(strict_types=1);

trait TestModuleLocalLib
{
    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        return $formStatus;
    }

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    // Definition der eigenen Variablenprofile; false, wenn unbekannt
    private function ModuleVarProfile(string $ident)
    {
        switch ($ident) {
            case 'TestModule.YesNo':
                $associations = [
                    ['Wert' => false, 'Name' => $this->Translate('No'), 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('Yes'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'TestModule.Mode':
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('Automatic'), 'Farbe' => -1],
                    ['Wert' => 1, 'Name' => $this->Translate('Manual'), 'Farbe' => -1],
                    ['Wert' => 2, 'Name' => $this->Translate('Off'), 'Farbe' => 0xFF0000],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 2,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'TestModule.Level':
                // Schwellwerte mit (klassischen) Icons
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('Low'), 'Icon' => 'Warning', 'Farbe' => 0xFF0000],
                    ['Wert' => 20, 'Name' => $this->Translate('Medium'), 'Icon' => '', 'Farbe' => 0xFFA500],
                    ['Wert' => 80, 'Name' => $this->Translate('High'), 'Icon' => 'Ok', 'Farbe' => 0x00C000],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => $associations,
                ];
                break;
            case 'TestModule.Percent':
                // wie OpenSprinkler.WateringLevel: 0 leer, ab 1 mit '%'
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 250,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => 1, 'Name' => '%d%%', 'Farbe' => -1],
                    ],
                ];
                break;
            case 'TestModule.Quality':
                // wie Dyson/Netatmo: Zahl mit Farbe je Schwelle, Suffix aus dem Profil
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' µg/m³',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => 0, 'Name' => '%d', 'Farbe' => 0x228B22],
                        ['Wert' => 36, 'Name' => '%d', 'Farbe' => 0xFFA500],
                        ['Wert' => 54, 'Name' => '%d', 'Farbe' => 0xFF0000],
                    ],
                ];
                break;
            case 'TestModule.Days':
                // wie OpenSprinkler.SummaryDays: 0 als Text, ab 1 die Zahl
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 90,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Calendar',
                    'associations' => [
                        ['Wert' => 0, 'Name' => $this->Translate('today only'), 'Farbe' => -1],
                        ['Wert' => 1, 'Name' => '%d', 'Farbe' => -1],
                    ],
                ];
                break;
            case 'TestModule.Energy':
                // wie MieleAtHome: Float mit Einheit im Platzhalter
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => 0.1, 'Name' => '%.1f kWh', 'Farbe' => -1],
                    ],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function InstallVarProfiles(bool $reInstall = false)
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = [
            'TestModule.YesNo',
            'TestModule.Mode',
            'TestModule.Level',
            'TestModule.Percent',
            'TestModule.Quality',
            'TestModule.Days',
            'TestModule.Energy',
        ];
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // modulspezifische Darstellung; null = keine eigene Regel (Legacy-Profil)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def != false) {
            return $this->VarProfile2Presentation($def, $withAction);
        }
        return null;
    }
}
