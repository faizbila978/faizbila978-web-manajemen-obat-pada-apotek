<?php

// Broker MQTT private (EMQX Cloud). Nilai diambil dari .env.
return [
    'host'     => env('MQTT_HOST'),
    'port'     => (int) env('MQTT_PORT', 8883),
    'tls'      => (bool) env('MQTT_TLS', true),
    'username' => env('MQTT_USERNAME'),
    'password' => env('MQTT_PASSWORD'),
    // Path file sertifikat CA yang diunduh dari EMQX Cloud, mis. storage/app/emqxsl-ca.crt
    'ca_file'  => env('MQTT_CA_FILE') ? base_path(env('MQTT_CA_FILE')) : null,
    'prefix'   => env('MQTT_PREFIX', 'apotek75-907kd'),
    'secret'   => env('MQTT_SECRET'),
];
