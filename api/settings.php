<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $pdo = getDb();
    jsonResponse([
        'ok' => true,
        'showImagesForGuests' => getShowImagesForGuests($pdo),
        'activeTheme' => getActiveTheme($pdo),
    ]);
}

if ($method === 'POST') {
    requireAuth();
    $data = readJsonBody();
    $pdo = getDb();

    if (array_key_exists('showImagesForGuests', $data)) {
        $show = !empty($data['showImagesForGuests']);
        setShowImagesForGuests($pdo, $show);
    }

    if (array_key_exists('activeTheme', $data)) {
        $theme = (string) $data['activeTheme'];
        if (!isValidTheme($theme)) {
            jsonResponse(['ok' => false, 'message' => 'Temática no válida'], 422);
        }
        setActiveTheme($pdo, $theme);
    }

    if (!array_key_exists('showImagesForGuests', $data) && !array_key_exists('activeTheme', $data)) {
        jsonResponse(['ok' => false, 'message' => 'Ningún parámetro de configuración enviado'], 422);
    }

    jsonResponse([
        'ok' => true,
        'showImagesForGuests' => getShowImagesForGuests($pdo),
        'activeTheme' => getActiveTheme($pdo),
    ]);
}

jsonResponse(['ok' => false, 'message' => 'Método no permitido'], 405);
