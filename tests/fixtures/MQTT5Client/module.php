<?php

declare(strict_types=1);

require_once __DIR__ . '/../MQTTClient/module.php';

// Models the published native-envelope interface, not the MQTT 5 wire implementation.
class SyntheticMQTT5Client extends SyntheticMQTTClient
{
}
