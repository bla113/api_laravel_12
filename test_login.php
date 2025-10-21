<?php

// Script simple para probar el login de la API

$url = 'http://127.0.0.1:8001/api/login';
$data = [
    'email' => 'admin@ejemplo.com',
    'password' => 'admin123'
];

$options = [
    'http' => [
        'header' => [
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error al realizar la petición\n";
} else {
    echo "Respuesta del login:\n";
    echo $result . "\n";

    // Decodificar y mostrar de forma más legible
    $response = json_decode($result, true);
    if ($response) {
        echo "\n--- Respuesta formateada ---\n";
        echo "Success: " . ($response['success'] ? 'true' : 'false') . "\n";
        echo "Message: " . $response['message'] . "\n";
        if (isset($response['data']['user'])) {
            echo "Usuario: " . $response['data']['user']['name'] . "\n";
            echo "Email: " . $response['data']['user']['email'] . "\n";
            echo "Token: " . substr($response['data']['token'], 0, 20) . "...\n";
        }
    }
}
