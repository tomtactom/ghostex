<?php if (!isset($messages)) { http_response_code(404); exit; } ?>
<div class="messages">
    <?php foreach ($messages as $wish => $message): ?>
        <details>
            <summary><?= htmlspecialchars($wish) ?></summary>
            <blockquote><?= htmlspecialchars($message) ?></blockquote>
            <button type="button" class="copy" hidden>Text kopieren</button>
            <span role="status"></span>
        </details>
    <?php endforeach; ?>
</div>
