<?php

declare(strict_types=1);

require __DIR__ . '/stubs/autoload.php';

$check = static function (bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
};
IPS\Kernel::reset();
$root = dirname(__DIR__);
$library = json_decode(file_get_contents($root . '/library.json'), true, 512, JSON_THROW_ON_ERROR);
foreach (['Z2MConnection', 'tests/fixtures/MQTTClient', 'tests/fixtures/MQTT5Client', 'tests/fixtures/MQTT5Klient'] as $folder) IPS\ModuleLoader::loadSingleModule($root . '/' . $folder, $library['id']);

class MQTT5ConnectionProbe extends Z2MConnection
{
    public array $debug = [];

    protected function SendDebug(string $Message, string $Data, int $Format): bool
    {
        $this->debug[] = $Data;
        return true;
    }
}

$registry = new ReflectionProperty(IPS\ModuleLoader::class, 'modules');
$modules = $registry->getValue();
$modules[Z2MAutomations\SystemContract::CONNECTION_MODULE]['Class'] = MQTT5ConnectionProbe::class;
$registry->setValue(null, $modules);
$id = IPS_CreateInstance(Z2MAutomations\SystemContract::CONNECTION_MODULE);
$connection = IPS\InstanceManager::getInstanceInterface($id);
$legacyGatewayID = IPS_CreateInstance('{7B0A22DD-3D1D-4812-A178-64F11B37A17D}');
IPS_ApplyChanges($legacyGatewayID);
$gatewayID = IPS_CreateInstance('{716F9DC4-D5C0-4EA9-9160-48284EF1B719}');
IPS_ApplyChanges($gatewayID);
$gateway = IPS\InstanceManager::getInstanceInterface($gatewayID);
$parents = json_decode($connection->GetCompatibleParents(), true, 16, JSON_THROW_ON_ERROR);
$check(in_array('{7B0A22DD-3D1D-4812-A178-64F11B37A17D}', $parents['moduleIDs'], true), 'Former bundled MQTT 5 Client remains selectable');
$check(in_array('{716F9DC4-D5C0-4EA9-9160-48284EF1B719}', $parents['moduleIDs'], true), 'Standalone MQTT5Klient must be selectable as a gateway');
$check(in_array(Z2MAutomations\Z2MProtocol::MQTT_CLIENT, $parents['moduleIDs'], true)
    && in_array(Z2MAutomations\Z2MProtocol::MQTT_SERVER, $parents['moduleIDs'], true), 'Native MQTT Client and Server remain selectable');
IPS_ConnectInstance($id, $legacyGatewayID);
IPS_SetProperty($id, 'BaseTopic', 'synthetic/mqtt5');
IPS_SetProperty($id, 'Active', true);
IPS_ApplyChanges($id);
$systemID = IPS_GetProperty($id, 'SystemID');
$state = static fn (): array => json_decode($connection->GetTransportState(), true, 32, JSON_THROW_ON_ERROR);
$check($state()['mqttConnected'], 'An active legacy MQTT 5 gateway is still recognized');
$configuration = IPS_GetConfiguration($id);
$check(IPS_DisconnectInstance($id) && IPS_ConnectInstance($id, $gatewayID), 'Existing connection can switch to MQTT5Klient');
$check($state()['mqttConnected'] && $gateway->sent === [] && IPS_GetConfiguration($id) === $configuration, 'MQTT5Klient is recognized after switching without publishing or altering saved properties');
$check($connection->GetConfigurationForParent() === '{}', 'MQTT 5 credentials and subscriptions are never overwritten');
$tx = $connection->CheckHealth();
$check($tx !== '' && count($gateway->sent) === 1 && $gateway->sent[0]['Topic'] === 'synthetic/mqtt5/bridge/request/health_check', 'Health publishes once using the existing native HEX envelope');
$reply = ['transaction' => $tx, 'status' => 'ok', 'data' => ['healthy' => true]];
$gateway->publish('synthetic/mqtt5/bridge/response/health_check', $reply, true);
$check($state()['health'] === 'pending', 'Retained MQTT 5 replies cannot confirm a fresh request');
$gateway->publish('synthetic/other/bridge/response/health_check', $reply);
$check($state()['health'] === 'pending', 'Another base topic cannot confirm this connection');
$gateway->publish('synthetic/mqtt5/bridge/response/health_check', $reply);
$check($state()['health'] === 'healthy' && $state()['bridgeOnline'], 'Matching MQTT 5 reply confirms Zigbee2MQTT reachability');
$gateway->changeStatus(201);
$check(!$state()['mqttConnected'] && $connection->CheckHealth() === '' && count($gateway->sent) === 1, 'Inactive MQTT 5 gateway prevents sends and invalidates confirmation');
$gateway->changeStatus(102);
$check($state()['mqttConnected'] && !$state()['bridgeOnline'] && IPS_GetProperty($id, 'SystemID') === $systemID, 'Reconnect preserves stable system identity and requires fresh confirmation');
IPS_SetProperty($id, 'Active', false);
IPS_ApplyChanges($id);
$check(!$state()['mqttConnected'] && $connection->CheckHealth() === '' && count($gateway->sent) === 1, 'Disabled connection sends nothing through MQTT 5');
$check(str_contains(implode(' ', $connection->debug), 'MQTT 5'), 'Gateway diagnostics explain MQTT 5 support');

echo "MQTT 5 gateway: selection, native envelopes, fresh replies, lifecycle and debug passed.\n";
