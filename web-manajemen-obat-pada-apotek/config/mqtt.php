<?php

return [
    // Broker publik HiveMQ (siapa saja bisa terhubung, jadi pakai MQTT_PREFIX acak + MQTT_SECRET)
    'host'   => env('MQTT_HOST', 'broker.hivemq.com'),
    'port'   => (int) env('MQTT_PORT', 1883),
    'tls'    => (bool) env('MQTT_TLS', false),
    'prefix' => env('MQTT_PREFIX'),   // awalan topik yang unik, mis. apotek57-9f3a1c
    'secret' => env('MQTT_SECRET'),   // kunci rahasia untuk tanda tangan data (sama dengan di ESP32)
];
