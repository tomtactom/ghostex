<?php
if (!isset($links[$page])) { http_response_code(404); exit; }

// Each link also works as an ordinary fragment without JavaScript.
$groups = $page === 'betroffene' ? [
    'Wenn die Antwort ausbleibt' => [
        'heute' => ['Ich schaue ständig nach', 'zweifel'],
        'zweifel' => ['Hab ich etwas falsch gemacht?', 'heute'],
        'nachrichten' => ['Noch mal schreiben?', 'loslassen'],
    ],
    'Wenn es weitergeht' => [
        'wieder' => ['Jetzt kommt wieder eine Nachricht', 'vertrauen'],
        'vertrauen' => ['Ich möchte die Freundschaft erhalten', 'muster'],
        'muster' => ['Es passiert immer wieder', 'loslassen'],
    ],
    'Wenn es vorbei ist' => [
        'abschied' => ['Ich wünsche mir einen gemeinsamen Abschied', 'offen'],
        'offen' => ['Meine Bitte um Abschied bleibt offen', 'loslassen'],
        'loslassen' => ['Ich will für mich Abschied nehmen', 'heute'],
    ],
] : [
    'Was zwischen uns passiert ist' => [
        'perspektive' => ['Wie ging es der anderen Person?', 'verantwortung'],
        'aufgeschoben' => ['Ich wollte doch noch antworten', 'nachrichten'],
        'schutz' => ['Ich brauche Abstand zu meinem Schutz', null],
    ],
    'Wie es weitergehen kann' => [
        'verantwortung' => ['Wie entschuldige ich mich?', 'danach'],
        'nachrichten' => ['Ich möchte mich wieder melden', 'perspektive'],
        'danach' => ['Nach der Entschuldigung', 'perspektive'],
    ],
    'Wenn es um Abschied geht' => [
        'gebeten' => ['Jemand hat mich um einen Abschied gebeten', 'perspektive'],
        'abschied' => ['Ich möchte mich verabschieden', 'perspektive'],
        'gespraech' => ['Wir haben uns zum Reden verabredet', 'perspektive', 'gehen'],
    ],
];
?>
<nav class="topics" id="auswahl" tabindex="-1" aria-labelledby="frage">
    <h2 id="frage">Was beschäftigt dich gerade?</h2>
    <?php foreach ($groups as $heading => $topics): ?>
        <h3><?= gxEscape($heading) ?></h3>
        <?php foreach ($topics as $id => $topic): ?>
            <a href="#<?= $id ?>" data-more="<?= $topic[2] ?? '' ?>" data-next="<?= $topic[1] ?>">
                <span><?= gxEscape($topic[0]) ?></span>
            </a>
        <?php endforeach; ?>
    <?php endforeach; ?>
    <a href="#lesen"><span>Alles lesen</span></a>
</nav>
