<?php if (!isset($pages, $links, $page)) { http_response_code(404); exit; } ?>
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
