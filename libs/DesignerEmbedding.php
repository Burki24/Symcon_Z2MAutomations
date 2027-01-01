<?php

declare(strict_types=1);

namespace Z2MAutomations;

use RuntimeException;
use Throwable;

/** One access contract for the native tile and the existing browser designer. */
trait DesignerEmbedding
{
    protected const VISU_TOOLKIT_ROLES = ['info', 'ok', 'warning', 'error'];
    protected const VISU_TOOLKIT_DESIGN_OUTPUTS = ['tile'];
    protected const VISU_TOOLKIT_SELECTION_OUTPUTS = ['tile'];
    protected const VISU_TOOLKIT_BINDINGS = [
        'info'    => [],
        'ok'      => [],
        'warning' => [],
        'error'   => [],
        'violet'  => ['VisualizationThemeAccentColor']
    ];

    protected const TILE_DESIGNER_AREAS = [
        'Text'       => [96, 68, 'Status messages, button labels and borders'],
        'Background' => [425, 42, 'Background of the outer tile'],
        'Accent'     => [295, 88, 'Keyboard focus around a button']
    ];

    /** Render the native shell without changing the shared designer package. */
    public function GetVisualizationTile(): string
    {
        return $this->TraceModuleCall(__FUNCTION__, __LINE__, function (): string
        {
            $html = $this->VisualizationAsset('tile.html');
            $this->DebugEvent('AKTION', 'Vollständigen Designer als Symcon-Kachel vorbereitet. Eigener eingebetteter Arbeitsbereich verwendet die Kachelgröße und Symcons Darstellung; keine Z2M-Anfrage.');
            return $this->VisuToolkitTileHTML(str_replace(
                ['/* TILE_STYLE */', '/* TILE_ORIGIN */', '/* TILE_INTERACTION */', '/* TILE_SCRIPT */', '/* TILE_BOOTSTRAP */'],
                [$this->DesignerTileCSS(), $this->VisualizationHTTPOriginScript(), $this->VisualizationInteractionScript(), $this->VisualizationAsset('tile.js'),
                    json_encode(['version' => 1, 'objectId' => $this->InstanceID, 'canMaximize' => $this->DesignerVisualizationType() === 2, 'path' => '/hook/' . $this->DesignerHookName() . '/index.html'], JSON_THROW_ON_ERROR | JSON_HEX_TAG)],
                $html
            ));
        });
    }

    public function RequestAction(string $Ident, mixed $Value): void
    {
        $this->TraceModuleCall(__FUNCTION__, __LINE__, function () use ($Ident, $Value): void
        {
            $request = is_string($Value) && strlen($Value) <= 1024 ? json_decode($Value, true) : null;
            if ($Ident !== 'DesignerTile' || !is_array($request) || !$this->DesignerEditShape($request, ['client', 'request', 'action', 'systemId'])
                || !is_string($request['client']) || !is_string($request['request'])
                || preg_match('/\A[a-f0-9]{32}\z/D', $request['client']) !== 1 || preg_match('/\A[a-f0-9]{32}\z/D', $request['request']) !== 1
                || !in_array($request['action'], ['status', 'access'], true) || !is_string($request['systemId'])) {
                $this->DebugEvent('FEHLER', 'Kachelanfrage abgelehnt: Aufruf oder Auswahl ist ungültig. Es wurde kein Auftrag an Z2M gesendet.');
                return;
            }
            $reply = ['type' => 'z2ma-tile', 'version' => 1, 'client' => $request['client'], 'request' => $request['request'], 'action' => $request['action']];
            try {
                $state = $this->DesignerTileState($request['systemId']);
                $reply += ['ok' => true, 'state' => $state];
                if ($request['action'] === 'access') $reply['access'] = $this->WithTransportLock(fn (): array => $this->IssueDesignerAccess($state['selectedSystem']));
            } catch (Throwable) {
                $reply = array_replace($reply, ['ok' => false, 'message' => 'Die Ansicht ist derzeit nicht verfügbar. Bitte die Systemzuordnung im Modul prüfen und erneut versuchen.']);
                $this->DebugEvent('FEHLER', 'Kachelstatus oder Designerzugang konnte nicht bereitgestellt werden. Bitte die Systemzuordnung und das Modul-Debug prüfen.');
            }
            $payload = json_encode($reply, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            if (!$this->UpdateVisualizationValue($payload)) {
                $this->DebugEvent('FEHLER', 'Symcon konnte die Antwort nicht an die Kachel übergeben. Bitte den Kachelstatus erneut aktualisieren; Entwürfe und Z2M bleiben unverändert.');
            } elseif ($reply['ok']) {
                $this->DebugEvent('SENDEN', $request['action'] === 'access'
                    ? 'Designerzugang für das in der Kachel gewählte System als JSON-Text an Symcon übergeben. Zugangsdaten bleiben geschützt; offene Entwürfe unverändert.'
                    : 'Kachelstatus aus vorhandenen Moduldaten als JSON-Text an Symcon übergeben. Keine Z2M-Abfrage und kein Systemwechsel im nativen Editor.', ['Systeme' => count($state['systems']), 'AusgabeBytes' => strlen($payload)]);
            }
        });
    }

    private function TileDesignerPanel(bool $illustrated = true): array
    {
        $style = $this->VisualizationThemeFormItems('220px');
        $drawing = '<rect x="20" y="24" width="428" height="270" rx="12" fill="#eef3f8"/>'
            . '<path d="M44 68h102M194 68h67M324 68h66" stroke="#30455b" stroke-width="7"/>'
            . '<g fill="none" stroke="#30455b" stroke-width="2"><rect x="170" y="49" width="115" height="38" rx="6"/>'
            . '<rect x="300" y="49" width="115" height="38" rx="6"/></g>'
            . '<rect x="295" y="44" width="125" height="48" rx="10" stroke="#097cb4" stroke-width="4" fill="none"/>'
            . '<rect x="33" y="108" width="402" height="172" rx="5" fill="#cbd5df"/>'
            . '<path d="M110 109v171M111 148h323" stroke="#eef3f8" stroke-width="4"/>';
        $guide = $this->VisualizationDesignerColorGuide(false, $style, 'Only the outer tile changes. The embedded editor keeps its own theme.', $drawing, self::TILE_DESIGNER_AREAS);
        if (!$illustrated) {
            $guide['items'] = array_values(array_filter($guide['items'], static fn (array $item): bool => $item['type'] !== 'Image'));
        }
        if ($this->VisuToolkitColors(false)) {
            $guide['items'][] = ['type' => 'Label', 'caption' => $this->Translate('The line below the message shows the status color. Violet marks keyboard focus unless the design supplies an accent.')];
        }
        if (isset($this->VisuToolkitDesign(false)['accentColor'])) {
            $guide['items'][] = ['type' => 'Label', 'caption' => $this->Translate('Focused buttons use 18% design accent over the card. Pressed buttons use the full accent.')];
        }
        $panel = $this->VisualizationDesignerPanel(false, $this->Translate('Tile designer'), $style, $guide);
        $panel = $this->VisuToolkitForm(['elements' => [$panel]])['elements'][0];
        if (!$illustrated) {
            // Large legacy forms keep controls, warnings and the text guide, omitting the swatch previews.
            foreach ($panel['items'] as &$section) {
                if ($section['name'] === 'TileDesignerColors') {
                    $section['items'] = array_values(array_filter($section['items'], static fn (array $item): bool => $item['type'] !== 'ExpansionPanel'));
                }
            }
            unset($section);
        }
        return $panel;
    }

    /** Keep host tokens on the document root intact for the embedded editor. */
    private function DesignerTileCSS(): string
    {
        $css = $this->VisualizationAsset('tile.css');
        $colors = $this->VisualizationThemeColorOverrides();
        $properties = [];
        foreach (['--symc-text' => '--content-color', '--symc-background' => '--card-color', '--symc-accent' => '--accent-color'] as $token => $property) {
            if (isset($colors[$token])) {
                $properties[] = $property . ':' . $colors[$token];
            }
        }
        return $properties === [] ? $css : $css . "\nbody{" . implode(';', $properties) . '}';
    }

    private function DesignerVisualizationType(): int
    {
        return version_compare(IPS_GetKernelVersion(), '9.1', '>=') ? 2 : 1;
    }

    private function DesignerTileState(string $selected): array
    {
        $systems = [];
        if ($this->WorkspaceMode()) {
            $overview = json_decode($this->WorkspaceOverview($this->ReadWorkspace()), true, 32, JSON_THROW_ON_ERROR);
            foreach ($overview['systems'] as $system) {
                [$status, $role] = match (true) {
                    !$system['connectionCurrent']      => ['Systemzuordnung bitte prüfen', 'warning'],
                    !$system['online']                 => ['Z2M noch nicht als erreichbar bestätigt', 'warning'],
                    !$system['confirmed']              => ['Erweiterung noch nicht bestätigt', 'warning'],
                    $system['activeRevision'] !== null => ['Automatik aktiv · Stand ' . $system['activeRevision'], 'ok'],
                    default                            => ['Kein aktiver Automatikbetrieb bestätigt', 'info']
                };
                $systems[] = ['systemId' => $system['systemId'], 'name' => $system['name'], 'baseTopic' => $system['binding']['baseTopic'],
                    'rules'              => $system['rules'], 'sequences' => $system['sequences'], 'openInput' => $system['openInput'],
                    'status'             => $status, 'statusRole' => $role];
            }
            if ($selected === '') $selected = $overview['selectedSystem'];
        }
        if ($selected !== '' && !in_array($selected, array_column($systems, 'systemId'), true)) throw new RuntimeException('binding_changed');
        if ($selected === '' && $systems !== []) $selected = $systems[0]['systemId'];
        return ['systems' => $systems, 'selectedSystem' => $selected, 'readAt' => $this->Now()];
    }

    /** Tokens stay in the URL fragment; the module stores only their hash. */
    private function IssueDesignerAccess(string $system = ''): array
    {
        if (!$this->RegisterHook($this->DesignerHookName())) throw new RuntimeException('hook_unavailable');
        if ($system !== '') $this->WorkspaceRecord($this->ReadWorkspace(), $system);
        $token = bin2hex(random_bytes(32));
        $sessions = $this->DesignerSessions();
        $session = ['hash' => hash('sha256', $token), 'expires' => $this->Now() + 900, 'limit' => $this->Now() + 28800,
            'scope'        => $this->DesignerAccessScope(), 'initialSystem' => $system,
            'create'       => true, 'edit' => true, 'sequences' => true, 'manage' => true, 'receipts' => []];
        if ($this->WorkspaceMode()) foreach (['setup', 'runtime', 'catalog', 'imports', 'diagnostics', 'installation', 'permissions'] as $right) $session[$right] = true;
        $sessions[] = $session;
        $this->WriteEditorBuffer('DesignerSessions', json_encode(array_slice($sessions, -4), JSON_THROW_ON_ERROR));
        $this->DebugEvent('AKTION', 'Designerzugang erstellt: 15 Minuten gültig, bei geöffneter Ansicht bis zu acht Stunden verlängerbar. Entwürfe und Auswahl bleiben unverändert; keine Abfrage oder Geräteaktion.');
        return ['path' => '/hook/' . $this->DesignerHookName() . '/index.html', 'token' => $token, 'systemId' => $system, 'expires' => $session['expires']];
    }

    private function DesignerInitialSystem(string $token): string
    {
        foreach ($this->DesignerSessions() as $session) if (hash_equals($session['hash'], hash('sha256', $token))) return $session['initialSystem'] ?? '';
        return '';
    }

    private function RenewDesignerAccess(): array
    {
        $failure = $this->DesignerWriteHeaders();
        if ($failure !== null) return $failure;
        $token = $_SERVER['HTTP_X_Z2MA_READ_TOKEN'] ?? '';
        return $this->WithTransportLock(function () use ($token): array
        {
            if (!$this->DesignerTokenAllowed($token)) return [403, ['message' => 'Der Designerzugang ist abgelaufen. Bitte über das Modul oder die Kachel erneut öffnen. Offene Eingaben werden nicht gelöscht.']];
            if (trim($this->DesignerRequestBody()) !== '{}') return [400, ['message' => 'Der Zugang konnte nicht verlängert werden. Bitte erneut versuchen.']];
            $sessions = $this->DesignerSessions();
            $expires = null;
            foreach ($sessions as &$session) {
                if (!hash_equals($session['hash'], hash('sha256', $token))) continue;
                $limit = $session['limit'] ?? $session['expires'];
                if ($limit <= $this->Now()) return [403, ['message' => 'Bitte den Designer nach acht Stunden erneut über das Modul oder die Kachel öffnen.']];
                $session['expires'] = min($this->Now() + 900, $limit);
                $expires = $session['expires'];
            }
            unset($session);
            if ($expires === null) return [403, ['message' => 'Der Designerzugang ist inzwischen abgelaufen. Bitte über das Modul oder die Kachel erneut öffnen.']];
            $this->WriteEditorBuffer('DesignerSessions', json_encode($sessions, JSON_THROW_ON_ERROR));
            $this->DebugEvent('AKTION', 'Designerzugang verlängert. Offene Eingaben, laufende Anfragen, Systemauswahl und alle Zugriffsrechte bleiben erhalten; keine Z2M-Anfrage.');
            return [200, ['ok' => true, 'expires' => $expires]];
        });
    }
}
