<?php

namespace Negotica\MqttPub;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/mqtt_pub.php', 'mqtt_pub');

        $this->app->when(MqttPub::class)
            ->needs('$host')
            ->giveConfig('mqtt_pub.host');

          $this->app->when(MqttPub::class)
            ->needs('$port')
            ->giveConfig('mqtt_pub.port');

        $this->app->bind('mqtt_pub', function ($app) {
            $host = $app['config']->get('mqtt_pub.host');
            $port = $app['config']->get('mqtt_pub.port');

            return new MqttPub($host, $port);
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/mqtt_pub.php' => config_path('mqtt_pub.php'),
            ], 'config');
        }
    }
}
