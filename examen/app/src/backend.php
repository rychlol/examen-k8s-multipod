<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['mensaje'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos. Envía JSON con el campo "mensaje".']);
    exit;
}

$mensaje = trim((string)$data['mensaje']);

$longitud = strlen($mensaje);              // número de caracteres
$palabras = str_word_count($mensaje);      // número de palabras (aprox)
$mayus    = strtoupper($mensaje);
$minus    = strtolower($mensaje);

echo json_encode([
    'original'  => $mensaje,
    'mayusculas'=> $mayus,
    'minusculas'=> $minus,
    'longitud'  => $longitud,
    'palabras'  => $palabras
]);
