<?php
if (!defined('GHOSTEX')) { http_response_code(404); exit; }
[$headline, $description] = match ($page) {
    'start' => ['Ghosting in Freundschaft und Dating', 'Was passiert, wenn der Kontakt ohne Erklärung abbricht? Zwei Perspektiven auf Ghosting und konkrete Ideen für den Umgang mit Funkstille.'],
    'betroffene' => ['Geghostet worden? Mit der Ungewissheit umgehen', 'Was hilft, wenn die Antwort ausbleibt? Finde Anregungen zum Umgang mit Selbstzweifeln, zum Setzen von Grenzen und zum Abschiednehmen.'],
    'kontaktabbruch' => ['Jemanden geghostet – wie kann ich mich wieder melden?', 'Wie kam dein Rückzug an? Bereite ein persönliches Gespräch vor, finde Worte für eine Entschuldigung und achte auf Kontaktgrenzen.'],
    'impressum' => [$title, 'Wer Ghostex betreibt und wie du Fragen oder Hinweise zur Website weitergeben kannst.'],
    'datenschutz' => [$title, 'Was mit deinen Entwürfen, Gesprächsnotizen und technischen Daten bei Ghostex passiert und an wen du dich wenden kannst.'],
    default => [$title, 'Diese Seite ist nicht verfügbar. Auf der Startseite findest du beide Perspektiven auf Ghosting.'],
};
$headline .= ' · Ghostex';
$canonical = $origin . ($links[$page] ?? '/' . $page . '.php');
$image = $origin . '/assets/img/ghostex.png';
$alt = 'Zwei einander zugewandte Gesichter aus blauen und terrakottafarbenen Linien';
?>
    <title><?= gxEscape($headline) ?></title>
    <meta name="description" content="<?= gxEscape($description) ?>">
    <meta name="theme-color" content="#fffaef">
    <meta name="referrer" content="no-referrer">
    <link rel="icon" type="image/svg+xml" href="/assets/img/zeichen.svg">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/guide.css?v=2">
    <link rel="stylesheet" href="/assets/css/site.css">
<?php if ($page !== '404'): ?>
    <link rel="canonical" href="<?= gxEscape($canonical) ?>">
<?php endif; ?>
<?php if (isset($pages[$page])): ?>
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    <meta property="og:site_name" content="Ghostex">
    <meta property="og:title" content="<?= gxEscape($headline) ?>">
    <meta property="og:description" content="<?= gxEscape($description) ?>">
    <meta property="og:url" content="<?= gxEscape($canonical) ?>">
    <meta property="og:image" content="<?= gxEscape($image) ?>">
    <meta property="og:image:alt" content="<?= $alt ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= gxEscape($headline) ?>">
    <meta name="twitter:description" content="<?= gxEscape($description) ?>">
    <meta name="twitter:image" content="<?= gxEscape($image) ?>">
    <meta name="twitter:image:alt" content="<?= $alt ?>">
    <script type="application/ld+json"><?= json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => $canonical,
        'name' => $headline, 'description' => $description, 'inLanguage' => 'de',
        'isPartOf' => ['@type' => 'WebSite', '@id' => $origin . '/#website', 'name' => 'Ghostex', 'url' => $origin . '/'],
    ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php else: ?>
    <meta name="robots" content="noindex,follow">
<?php endif; ?>
