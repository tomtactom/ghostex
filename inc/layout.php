<?php
if (!isset($pages, $page, $title, $links)) {
    http_response_code(404);
    exit;
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Ghostex</title>
    <link rel="icon" href="/assets/img/zeichen.svg">
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if (isset($links[$page])): ?>
        <meta property="og:type" content="website">
        <meta property="og:locale" content="de_DE">
        <meta property="og:title" content="Ghostex – Zwei Perspektiven auf Ghosting">
        <meta property="og:url" content="https://ghostex.fulgens.de<?= $links[$page] ?>">
        <meta property="og:image" content="https://ghostex.fulgens.de/assets/img/ghostex.png">
        <meta property="og:image:alt" content="Zwei einander zugewandte Gesichter aus blauen und terrakottafarbenen Linien">
    <?php endif; ?>
</head>
<body class="<?= $page === '404' ? 'error' : $page ?>">
    <header>
        <a class="brand" href="/" aria-label="Ghostex – Startseite">
            <img src="/assets/img/zeichen.svg" alt="" width="40" height="36">ghostex
        </a>
        <details>
            <summary>Menü</summary>
            <nav aria-label="Hauptnavigation">
                <?php foreach ($pages as $key => $label): ?>
                    <a href="<?= $links[$key] ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach; ?>
            </nav>
        </details>
    </header>
    <main>
        <div class="opening">
            <div>
                <p><?= $page === 'start' ? $title : 'Ghosting' ?></p>
                <h1><?= $page === 'start' ? 'Ghosting' : $title ?></h1>
            </div>
            <?php require __DIR__ . '/profiles.php'; ?>
        </div>
        <nav class="paths" aria-label="Weitere Ansichten">
            <?php foreach ($pages as $key => $label): ?>
                <?php if ($key === $page) continue; ?>
                <a class="to-<?= $key ?>" href="<?= $links[$key] ?>">
                    <span><?= $label ?></span>
                    <svg viewBox="0 0 32 36" aria-hidden="true">
                        <path d="M4 18H28M17 7L28 18L17 29" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if (isset($pages[$page])): ?>
            <div class="reading"><?php require __DIR__ . '/pages/' . $page . '.php'; ?></div>
        <?php endif; ?>
    </main>
    <script src="/assets/menu.js" defer></script>
</body>
</html>
