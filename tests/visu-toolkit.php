<?php

declare(strict_types=1);

require_once (getenv('SYMCON_MODULE_CI_ROOT') ?: dirname(__DIR__, 2) . '/Symcon_ModuleCI') . '/php-tests/scripts/VisuToolkitCheck.php';
VisuToolkitCheck::colors(dirname(__DIR__));

require __DIR__ . '/stubs/autoload.php';
IPS\Kernel::reset();
$root = dirname(__DIR__);
$library = json_decode(file_get_contents($root . '/library.json'), true, 16, JSON_THROW_ON_ERROR);
IPS\ModuleLoader::loadSingleModule($root . '/Z2MAutomations', $library['id']);

class ToolkitTileProbe extends Z2MAutomations
{
    public array $updates = [];

    public function Messages(): array
    {
        return $this->GetMessageList();
    }

    protected function LoadConfigurationForm(): array
    {
        return json_decode(file_get_contents(dirname(__DIR__) . '/Z2MAutomations/form.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    protected function UpdateVisualizationValue(mixed $Value): bool
    {
        $this->updates[] = json_decode($Value, true, 16, JSON_THROW_ON_ERROR);
        return true;
    }
}

function checkTile(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

function tileField(array $items, string $name): ?array
{
    foreach ($items as $item) {
        if (($item['name'] ?? '') === $name) return $item;
        $child = tileField($item['items'] ?? [], $name);
        if ($child !== null) return $child;
    }
    return null;
}

$moduleID = '{23D57681-8424-48DC-9FF0-25C110C533A9}';
$registry = new ReflectionProperty(IPS\ModuleLoader::class, 'modules');
$modules = $registry->getValue();
$modules[$moduleID]['Class'] = ToolkitTileProbe::class;
$registry->setValue(null, $modules);
$id = IPS_CreateInstance($moduleID);
$module = IPS\InstanceManager::getInstanceInterface($id);
$form = static fn (): array => json_decode($module->GetConfigurationForm(), true, 512, JSON_THROW_ON_ERROR)['elements'];
checkTile(tileField($form(), 'VisuToolkitDesignSelection') === null && !IPS_GetProperty($id, 'TileAutoSelectionContrast'), 'Optional source and contrast default');
$messages = $module->Messages();
$refs = $module->GetReferenceList();
require __DIR__ . '/visu-core.inc.php';
VisuToolkitCheck::form($form(), $core, false);
$options = tileField($form(), 'VisuToolkitDesignSelection')['options'];
checkTile(count($options) === 3 && array_column($options[2]['value'], 'value') === [$core, true], 'Select local, palette or full design in one step');
IPS_SetProperty($id, 'VisualizationThemeUseCustomColors', true);
IPS_SetProperty($id, 'VisualizationThemeTextColor', 0x112233);
IPS_SetProperty($id, 'VisualizationThemeAccentColor', 0x0055BB);
IPS_SetProperty($id, 'VisuToolkitColorSource', $core);
IPS_ApplyChanges($id);
$css = static fn (): string => (new ReflectionMethod($module, 'VisuToolkitStatusCSS'))->invoke($module);
checkTile(str_contains($css(), '--visu-toolkit-violet:#8833FF') && str_contains($css(), '--visu-toolkit-ok:#117744') && !str_contains($css(), '--symc-background'), 'Palette mode ignores design');
checkTile(!tileField($form(), 'VisualizationThemeAccentColor')['enabled'] && tileField($form(), 'VisualizationThemeTextColor')['enabled'], 'Lock only inherited colors');
IPS_SetProperty($id, 'VisuToolkitUseDesign', true);
IPS_ApplyChanges($id);
$html = $module->GetVisualizationTile();
checkTile(str_contains($html, '<style id="visu-toolkit-status">' . $css()) && str_contains($css(), '--symc-radius-small:0px') && str_contains($css(), '--visu-toolkit-design-accent:#FFFF00'), 'Initial tile contains the full layer including zero radius');
checkTile(str_contains($css(), '--visu-toolkit-on-accent:#FFFFFF') && str_contains($css(), '--visu-toolkit-selection-text:#DDDDDD'), 'Keep supplied contrast by default');
checkTile(str_contains($module->GetConfigurationForm(), '16/16') && !str_contains($module->GetConfigurationForm(), 'IPSViewVisuToolkit'), 'All design fields counted for the native tile only');
checkTile(!tileField($form(), 'VisualizationThemeTextColor')['enabled'] && in_array($tile, $module->GetReferenceList(), true), 'Linked visualization and field lock');
IPS_SetProperty($id, 'TileAutoSelectionContrast', true);
IPS_ApplyChanges($id);
checkTile(str_contains($css(), '--visu-toolkit-on-accent:#000000') && str_contains($css(), '--visu-toolkit-selection-text:#000000'), 'Correct both contrast pairs only when requested');
$module->updates = [];
$module->MessageSink(0, $tile, IM_CHANGESETTINGS, []);
checkTile(!$module->updates, 'Identical changes do not redraw the tile');
$design['accentColor'] = '#121212';
$responses[$core] = json_encode($palette + ['design' => $design]);
$module->MessageSink(0, $tile, IM_CHANGESETTINGS, []);
checkTile(count($module->updates) === 1 && $module->updates[0]['type'] === 'visu-toolkit-status' && $module->updates[0]['colors']['--visu-toolkit-design-accent'] === '#121212', 'One live update on a design edit');
$responses[$core] = json_encode($palette);
$module->MessageSink(0, $core, IM_CHANGESETTINGS, []);
checkTile(!str_contains($css(), '--symc-background') && str_contains($css(), '--visu-toolkit-violet') && !in_array($tile, $module->GetReferenceList(), true), 'Older providers retain palette only');
$responses[$core] = 'invalid';
$module->MessageSink(0, $core, IM_CHANGESTATUS, []);
checkTile($css() === '' && str_contains($module->GetVisualizationTile(), '--content-color:#112233;--accent-color:#0055BB') && tileField($form(), 'VisualizationThemeAccentColor')['enabled'], 'Bad source restores local values');
$responses[$core] = json_encode($palette + ['design' => $design]);
$module->MessageSink(0, $core, IM_CHANGESTATUS, []);
checkTile(str_contains($css(), '--visu-toolkit-design-accent:#121212'), 'Recover without reopening');
$module->MessageSink(0, $tile, OM_UNREGISTER, []);
checkTile(!str_contains($css(), '--symc-background') && str_contains($css(), '--visu-toolkit-violet'), 'Removed visualization restores palette');
$module->MessageSink(0, $core, OM_UNREGISTER, []);
checkTile($css() === '' && $module->GetReferenceList() === $refs, 'Removed core restores local colors and releases references');
IPS_SetProperty($id, 'VisuToolkitColorSource', 0);
IPS_ApplyChanges($id);
checkTile($css() === '' && $module->Messages() === $messages && $module->GetReferenceList() === $refs && IPS_GetProperty($id, 'VisualizationThemeAccentColor') === 0x0055BB, 'Local mode preserves references, subscriptions and settings');
echo "Visu Toolkit tile checks passed.\n";
