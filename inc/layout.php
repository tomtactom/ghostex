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
    <meta name="description" content="Wenn der Kontakt abbricht und Fragen offenbleiben. Zwei Perspektiven auf Ghosting in Freundschaft und Dating, mit Worten für eine Nachricht oder einen Abschied.">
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
    <link rel="stylesheet" href="/assets/css/guide.css?v=2">
</head>
<body id="oben" class="<?= $page === '404' ? 'error' : $page ?>">
    <a class="skip" href="#inhalt">Zum Inhalt</a>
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
    <main id="inhalt">
        <div class="opening">
            <div>
                <p class="eyebrow"><?= $page === 'start' ? 'Freundschaft &amp; Dating' : 'Ghosting' ?></p>
                <h1><?= $page === 'start' ? 'Ghosting' : $title ?></h1>
                <?php if ($page === 'start'): ?>
                    <p class="intro">Ihr habt euch mit „Bis nächste Woche“ verabschiedet. Das ist jetzt einen Monat her.</p>
                <?php elseif ($page === 'betroffene'): ?>
                    <p class="intro">„Ich würde einfach gern wissen, ob wir noch befreundet sind.“</p>
                <?php elseif ($page === 'kontaktabbruch'): ?>
                    <p class="intro">„Ich hab die Nachricht so oft angefangen. Und dann war’s mir irgendwann peinlich, mich überhaupt noch zu melden.“</p>
                <?php else: ?>
                    <p class="intro">Hier findest du die drei Seiten von Ghostex.</p>
                <?php endif; ?>
                <?php if ($page === 'start'): ?>
                    <a class="jump" href="#einordnen">Ist das schon Ghosting?</a>
                <?php endif; ?>
            </div>
            <?php require __DIR__ . '/profiles.php'; ?>
        </div>
        <?php if ($page === 'start' || $page === '404') require __DIR__ . '/paths.php'; ?>
        <?php if (isset($pages[$page])): ?>
            <div class="guide">
            <?php if ($page !== 'start') require __DIR__ . '/guide.php'; ?>
            <div class="reading" id="lesen" tabindex="-1" role="region" aria-label="Lesebereich">
                <?php if ($page !== 'start'): ?>
                    <div class="current" hidden>
                        <span></span>
                        <a href="#auswahl">Auswahl ändern</a>
                        <div class="topic-share" hidden>
                            <button type="button" class="copy" data-topic data-path="<?= $links[$page] ?>">Themenlink kopieren</button>
                            <span role="status"></span>
                        </div>
                    </div>
                <?php endif; ?>
                <?php require __DIR__ . '/pages/' . $page . '.php'; ?>
                <?php if ($page !== 'start'): ?>
                    <nav class="follow" aria-label="Weiterlesen" hidden>
                        <a data-next></a>
                        <a href="#lesen">Alles lesen</a>
                        <a href="#auswahl">Zur Auswahl</a>
                    </nav>
                <?php endif; ?>
                <?php require __DIR__ . '/notes.php'; ?>
            </div>
            </div>
            <?php if ($page !== 'start') require __DIR__ . '/paths.php'; ?>
        <?php endif; ?>
    </main>
    <footer>
        <a href="#oben">Nach oben</a>
        <?php if (isset($links[$page])): ?>
            <div class="share" hidden>
                <button type="button" class="copy" data-path="<?= $links[$page] ?>">Seitenlink kopieren</button>
                <span role="status"></span>
            </div>
        <?php endif; ?>
    </footer>
    <script src="/assets/menu.js" defer></script>
    <script src="/assets/copy.js?v=3" defer></script>
    <?php if (isset($pages[$page]) && $page !== 'start'): ?>
        <script src="/assets/guide.js?v=2" defer></script>
    <?php endif; ?>
</body>
</html>
