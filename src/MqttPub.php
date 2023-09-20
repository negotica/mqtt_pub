<?php

namespace Negotica\MqttPubLaravel;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class MqttPub
{
    private $client;

    public function __construct($host, $port)
    {
        $this->client = Http::withOptions([
            'base_uri' => "http://$host:$port",
        ]);
    }

    public function publish(string $topic, string $message, int $qos = null, bool $retain = null): Response
    {
        return $this->client->post('/pub', array_merge(
            [
                'topic' => $topic,
                'message' => $message,
            ], array_filter([
                'qos' => $qos,
                'retain' => $retain,
            ])
        ));
    }
}
