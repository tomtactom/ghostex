<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<details class="notiz">
    <summary><?= $page === 'betroffene' ? 'Einen Brief für mich schreiben' : 'Meine Gedanken fürs Gespräch sortieren' ?></summary>
    <p id="privat">Was du hier schreibst, bleibt in diesem Tab. Ghostex verschickt und speichert deinen Text nicht. Beim Neuladen geht er verloren.</p>
    <?php foreach ($prompts as $prompt): ?>
        <label><?= htmlspecialchars($prompt) ?>
            <textarea rows="3" autocomplete="off" spellcheck="false" aria-describedby="privat"></textarea>
        </label>
    <?php endforeach; ?>
    <button type="button" class="clear-note" hidden>Notizen löschen</button>
</details>
