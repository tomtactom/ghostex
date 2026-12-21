<?php
if (!defined('GHOSTEX')) { http_response_code(404); exit; }

function gxEscape(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$config = [];
$file = __DIR__ . '/settings.inc.php';
if (is_file($file)) {
    try {
        $raw = require $file;
        if (is_array($raw)) {
            foreach ($raw as $key => $value) {
                if (is_string($value) && trim($value) !== '') $config[$key] = trim($value);
            }
        }
    } catch (Throwable $e) {
        error_log('Ghostex: Konfiguration konnte nicht geladen werden.');
    }
}
if (!filter_var($config['email'] ?? '', FILTER_VALIDATE_EMAIL)) unset($config['email']);
$origin = rtrim($config['origin'] ?? '', '/');
if (!preg_match('~^https://[a-z0-9.-]+$~iD', $origin) || !filter_var($origin, FILTER_VALIDATE_URL)) {
    $origin = 'https://ghostex.fulgens.de';
}
$identified = isset($config['name'], $config['address'], $config['email']);
$documented = $identified && isset($config['host'], $config['logs'], $config['log_retention'],
    $config['web_basis'], $config['mail_provider'], $config['mail_retention'], $config['mail_basis'],
    $config['transfers'], $config['authority'], $config['updated']);
