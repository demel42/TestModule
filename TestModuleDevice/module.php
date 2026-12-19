<?php

declare(strict_types=1);

require_once __DIR__ . '/../libs/common.php';
require_once __DIR__ . '/../libs/local.php';

class TestModuleDevice extends IPSModuleStrict
{
    use TestModule\StubsCommonLib;
    use TestModuleLocalLib;

    public function __construct(int $InstanceID)
    {
        parent::__construct($InstanceID);

        $this->CommonConstruct(__DIR__);
    }

    public function __destruct()
    {
        $this->CommonDestruct();
    }

    public function Create(): void
    {
        parent::Create();

        $this->RegisterPropertyBoolean('module_disable', false);
        $this->RegisterPresentationProperty();
        $this->RegisterPropertyBoolean('with_action', true);

        $this->RegisterPropertyBoolean('log_no_parent', true);
        $this->RegisterPropertyBoolean('collectApiCallStats', false);

        $this->RegisterAttributeString('UpdateInfo', json_encode([]));
        $this->RegisterAttributeString('ModuleStats', json_encode([]));

        $this->InstallVarProfiles(false);

        $this->RegisterMessage(0, IPS_KERNELMESSAGE);
    }

    public function Migrate(string $JSONData): string
    {
        parent::Migrate($JSONData);

        $data = $this->MigrateDecode($JSONData);
        if ($data == false) {
            return '';
        }
        $changed = $this->MigratePresentationProperty($data);
        return $changed ? $this->MigrateEncode($data) : '';
    }

    public function MessageSink(int $timestamp, int $senderID, int $message, array $data): void
    {
        parent::MessageSink($timestamp, $senderID, $message, $data);

        if ($message == IPS_KERNELMESSAGE && $data[0] == KR_READY) {
        }

        if (IPS_GetKernelRunlevel() == KR_READY) {
            $this->SendDebug(__FUNCTION__, 'timestamp=' . $timestamp . ', senderID=' . $senderID . ', message=' . $message . ', data=' . print_r($data, true), 0);
            $this->SendDebug(__FUNCTION__, '_IP=' . print_r($_IPS, true), 0);
        }
    }

    public function ApplyChanges(): void
    {
        parent::ApplyChanges();

        $this->MaintainReferences();

        $messageIds = [
            KL_CUSTOM,
        ];
        $this->UnregisterMessages($messageIds);

        if ($this->CheckPrerequisites() != false) {
            $this->SetStatus(self::$IS_INVALIDPREREQUISITES);
            return;
        }

        if ($this->CheckUpdate() != false) {
            $this->SetStatus(self::$IS_UPDATEUNCOMPLETED);
            return;
        }

        if ($this->CheckConfiguration() != false) {
            $this->SetStatus(self::$IS_INVALIDCONFIG);
            return;
        }

        // Maintain Variables
        $vpos = 0;

        // Testvariablen: eigenes Profil mit/ohne Aktion, Standardprofile
        $this->CommonMaintainVariable('YesNo', $this->Translate('Yes/No'), VARIABLETYPE_BOOLEAN, 'TestModule.YesNo', $vpos++, true, true);
        $this->MaintainAction('YesNo', true);
        $this->CommonMaintainVariable('Mode', $this->Translate('Mode'), VARIABLETYPE_INTEGER, 'TestModule.Mode', $vpos++, true, true);
        $this->MaintainAction('Mode', true);
        $this->CommonMaintainVariable('State', $this->Translate('State'), VARIABLETYPE_INTEGER, 'TestModule.Mode', $vpos++, true, false);
        $this->CommonMaintainVariable('Switch', $this->Translate('Switch'), VARIABLETYPE_BOOLEAN, '~Switch', $vpos++, true, true);
        $this->MaintainAction('Switch', true);
        $this->CommonMaintainVariable('Level', $this->Translate('Level'), VARIABLETYPE_FLOAT, 'TestModule.Level', $vpos++, true, false);
        // Aktion per Eigenschaft abschaltbar: Darstellung muss mitwechseln
        $with_action = $this->ReadPropertyBoolean('with_action');
        $this->CommonMaintainVariable('Selectable', $this->Translate('Selectable mode'), VARIABLETYPE_INTEGER, 'TestModule.Mode', $vpos++, true, $with_action);
        $this->MaintainAction('Selectable', $with_action);
        // Platzhalter in Zuordnungen
        $this->CommonMaintainVariable('Percent', $this->Translate('Percent'), VARIABLETYPE_INTEGER, 'TestModule.Percent', $vpos++, true, false);
        $this->CommonMaintainVariable('PercentAction', $this->Translate('Percent with action'), VARIABLETYPE_INTEGER, 'TestModule.Percent', $vpos++, true, true);
        $this->MaintainAction('PercentAction', true);
        $this->CommonMaintainVariable('Quality', $this->Translate('Air quality'), VARIABLETYPE_INTEGER, 'TestModule.Quality', $vpos++, true, false);
        $this->CommonMaintainVariable('Days', $this->Translate('Days'), VARIABLETYPE_INTEGER, 'TestModule.Days', $vpos++, true, false);
        $this->CommonMaintainVariable('Energy', $this->Translate('Energy'), VARIABLETYPE_FLOAT, 'TestModule.Energy', $vpos++, true, false);
        $this->CommonMaintainVariable('LastUpdate', $this->Translate('Last update'), VARIABLETYPE_INTEGER, '~UnixTimestamp', $vpos++, true, false);

        $module_disable = $this->ReadPropertyBoolean('module_disable');
        if ($module_disable) {
            $this->SetStatus(IS_INACTIVE);
            return;
        }

        $this->SetStatus(IS_ACTIVE);

        if (IPS_GetKernelRunlevel() == KR_READY) {
        }
    }

    private function GetFormElements()
    {
        $formElements = $this->GetCommonFormElements('TestModul Device');

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            return $formElements;
        }

        $formElements[] = [
            'type'    => 'CheckBox',
            'name'    => 'module_disable',
            'caption' => 'Disable instance'
        ];

        $formElements[] = $this->GetPresentationFormItem();

        $formElements[] = [
            'type'    => 'CheckBox',
            'name'    => 'with_action',
            'caption' => 'Variable "Selectable mode" with action',
        ];

        $formElements = array_merge($formElements, $this->GetLoggingDebugFormElements(true));

        return $formElements;
    }

    private function GetFormActions()
    {
        $formActions = [];

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            $formActions[] = $this->GetCompleteUpdateFormAction();

            $formActions[] = $this->GetInformationFormItem();
            $formActions[] = $this->GetReferencesFormAction();

            return $formActions;
        }

        $formActions[] = [
            'type'     => 'ExpansionPanel',
            'caption'  => 'Expert area',
            'expanded' => false,
            'items'    => [
                $this->GetInformationFormItem(),
            ],
        ];

        $formActions[] = $this->GetReferencesFormAction();

        return $formActions;
    }

    private function LocalRequestAction($ident, $value)
    {
        $r = true;

        switch ($ident) {
            default:
                $r = false;
                break;
        }
        return $r;
    }

    public function RequestAction(string $ident, mixed $value): void
    {
        if ($this->LocalRequestAction($ident, $value)) {
            return;
        }
        if ($this->CommonRequestAction($ident, $value)) {
            return;
        }

        if ($this->GetStatus() == IS_INACTIVE) {
            $this->SendDebug(__FUNCTION__, 'instance is inactive, skip', 0);
            return;
        }

        $this->SendDebug(__FUNCTION__, 'ident=' . $ident . ', value=' . $value, 0);

        $r = false;
        switch ($ident) {
            case 'YesNo':
            case 'Mode':
            case 'Switch':
            case 'Selectable':
            case 'PercentAction':
                $r = true;
                $this->SetValue('State', $ident == 'Mode' ? (int) $value : $this->GetValue('State'));
                $this->SetValue('LastUpdate', time());
                break;
            default:
                $this->SendDebug(__FUNCTION__, 'invalid ident ' . $ident, 0);
                break;
        }
        if ($r) {
            $this->SetValue($ident, $value);
        }
    }
}
