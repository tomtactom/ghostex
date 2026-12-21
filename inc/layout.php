<?php
if (!isset($pages, $page, $title)) {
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
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <a class="brand" href="./">Ghostex</a>
        <nav aria-label="Hauptnavigation">
            <?php foreach ($pages as $key => $label): ?>
                <a href="<?= $key === 'start' ? './' : '?seite=' . rawurlencode($key) ?>"
                   <?= $page === $key ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
        <h1><?= htmlspecialchars($title) ?></h1>
        <?php if (isset($pages[$page])) {
            require __DIR__ . '/pages/' . $page . '.php';
        } ?>
    </main>
</body>
</html>
