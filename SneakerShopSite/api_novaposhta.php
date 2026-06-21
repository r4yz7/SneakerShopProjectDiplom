<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config/api_config.php'; 

$apiKey = NOVA_POSHTA_API_KEY;

$action = $_GET['action'] ?? '';

if ($action === 'searchCity') {
    $query = trim($_GET['query'] ?? '');
    if (mb_strlen($query) < 2) {
        echo json_encode([]);
        exit;
    }

    $requestData = [
        "apiKey" => $apiKey,
        "modelName" => "Address",
        "calledMethod" => "getCities",
        "methodProperties" => [
            "FindByString" => $query,
            "Limit" => "10"
        ]
    ];

    echo sendRequest($requestData);
}

if ($action === 'getWarehouses') {
    $cityRef = $_GET['cityRef'] ?? '';
    if (empty($cityRef)) {
        echo json_encode([]);
        exit;
    }

    $requestData = [
        "apiKey" => $apiKey,
        "modelName" => "Address",
        "calledMethod" => "getWarehouses",
        "methodProperties" => [
            "CityRef" => $cityRef
        ]
    ];

    echo sendRequest($requestData);
}

function sendRequest($data) {
    $ch = curl_init('https://api.novaposhta.ua/v2.0/json/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}