<?php

declare(strict_types=1);

class SyntheticVisuCore extends IPSModuleStrict
{
    public function Create(): void
    {
        parent::Create();
        $this->RegisterPropertyInteger('Visualization', 0);
    }
}

function WWXVT_GetColors(int $id): string
{
    return $GLOBALS['responses'][$id] ?? '';
}

$create = static function (string $guid): int
{
    $object = IPS\ObjectManager::registerObject(1);
    IPS\InstanceManager::createInstance($object, ['Class' => SyntheticVisuCore::class, 'ModuleID' => $guid, 'ModuleName' => 'Synthetic', 'ModuleType' => 3]);
    return $object;
};
$core = $create('{C0B877FD-7401-CC8A-068A-14DD88B619F5}');
$tile = $create('{B5B875BB-9B76-45FD-4E67-2607E45B3AC4}');
IPS_SetProperty($core, 'Visualization', $tile);
IPS_ApplyChanges($core);
$palette = ['version' => 1, 'roles' => ['ok' => '#117744', 'warning' => '#BBBB00', 'info' => '#005588', 'error' => '#AA2222'], 'palette' => ['violet' => '#8833FF']];
$design = ['accentColor'     => '#FFFF00', 'onAccentColor' => '#FFFFFF', 'defaultCardColor' => '#EEEEEE', 'onDefaultCardColor' => '#DDDDDD', 'borderRadius' => 0,
    'primaryBackgroundColor' => '#111111', 'primaryTextColor' => '#FFFFFF', 'secondaryBackgroundColor' => '#222222',
    'secondaryTextColor'     => '#CCCCCC', 'onDarkCardColor' => '#FFFFFF', 'onLightCardColor' => '#111111',
    'errorColor'             => '#FF4040', 'onErrorColor' => '#FFFFFF', 'defaultChartColor' => '#336699', 'titleSizeStrategy' => 1, 'fixedTitleSizeIndex' => 2];
$responses[$core] = json_encode($palette + ['design' => $design]);
