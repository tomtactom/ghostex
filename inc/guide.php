<?php
if (!isset($links[$page])) { http_response_code(404); exit; }

// Each key anchors the first section, even without JavaScript.
// Additional sections and the optional next topic are independent.
$topics = $page === 'betroffene' ? [
    'heute' => ['Ich schaue ständig nach', [], 'nachrichten'],
    'zweifel' => ['Hab ich etwas falsch gemacht?', [], 'heute'],
    'nachrichten' => ['Ich überlege, noch mal zu schreiben', [], 'loslassen'],
    'loslassen' => ['Ich will für mich Abschied nehmen', [], 'heute'],
    'wieder' => ['Jetzt kommt wieder eine Nachricht', [], 'zweifel'],
] : [
    'perspektive' => ['Wie ging es der anderen Person?', ['verantwortung'], 'abschied'],
    'nachrichten' => ['Ich möchte mich wieder melden', [], 'perspektive'],
    'abschied' => ['Ich möchte mich verabschieden', ['gespraech', 'gehen'], 'perspektive'],
    'gespraech' => ['Wir haben uns zum Reden verabredet', ['gehen'], 'perspektive'],
    'schutz' => ['Ich brauche Abstand zu meinem Schutz', [], null],
];
?>
<nav class="topics" id="auswahl" tabindex="-1" aria-labelledby="frage">
    <h2 id="frage">Was beschäftigt dich gerade?</h2>
    <?php foreach ($topics as $id => [$label, $more, $next]): ?>
        <a href="#<?= $id ?>" data-more="<?= implode(' ', $more) ?>" data-next="<?= $next ?>">
            <span><?= htmlspecialchars($label) ?></span>
        </a>
    <?php endforeach; ?>
    <a href="#lesen"><span>Alles lesen</span></a>
</nav>
