<?php

namespace Negotica\MqttPubLaravel\Facades;

use Illuminate\Support\Facades\Facade;

class MqttPub extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'mqtt_pub';
    }
}
