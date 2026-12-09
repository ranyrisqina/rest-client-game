<?php
require_once __DIR__ . '/config.php';

function fetchGames(string $search = '', int $pageSize = 12): array
{
    $params = [
        'key' => RAWG_API_KEY,
        'page_size' => $pageSize,
    ];

    if (trim($search) !== '') {
        $params['search'] = trim($search);
    }

    $url = RAWG_BASE_URL . '/games?' . http_build_query($params);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'User-Agent: RESTClientKatalogGame/1.0',
            'Accept: application/json'
        ],
    ]);

    $response = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        return [
            'status_code' => 0,
            'raw' => '',
            'data' => null,
            'error' => $error,
        ];
    }

    $decoded = json_decode($response, true);

    return [
        'status_code' => $statusCode,
        'raw' => $response,
        'data' => $decoded,
        'error' => null,
    ];
}