<?php
declare(strict_types=1);

$pages = [
    'start' => 'Allgemeine Informationen',
    'betroffene' => 'Ich wurde geghostet',
    'kontaktabbruch' => 'Ich habe jemanden geghostet',
];

$page = $_GET['seite'] ?? 'start';
if (!is_string($page) || !isset($pages[$page])) {
    http_response_code(404);
    $page = '404';
}

$title = $pages[$page] ?? 'Seite nicht gefunden';
$links = isset($_SERVER['GHOSTEX_ROUTES'])
    ? ['start' => '/', 'betroffene' => '/erleben', 'kontaktabbruch' => '/rueckzug']
    : ['start' => '/', 'betroffene' => '/?seite=betroffene', 'kontaktabbruch' => '/?seite=kontaktabbruch'];

require __DIR__ . '/inc/layout.php';
