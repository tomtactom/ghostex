<?php
if (!isset($links[$page])) { http_response_code(404); exit; }

$references = [
    'start' => [
        ['Was als Ghosting gilt', 'Schokkenbroek et al. (2025)', '10.1016/j.chb.2025.108637'],
        ['Wann sich Warten wie Ignoriertwerden anfühlt', 'Büttner & Lutz (2025)', '10.1016/j.chb.2025.108774'],
        ['Wie Freundschaften enden', 'Santucci et al. (2025)', '10.1177/02654075251334226'],
        ['Warum Menschen manchmal aus Rücksicht schweigen', 'Park & Klein (2024)', '10.1037/xge0001590'],
    ],
    'betroffene' => [
        ['Gefühle nach einem Kontaktabbruch in Freundschaften', 'Yap et al. (2021)', '10.11594/ijmaber.02.10.12'],
        ['Was Ungewissheit mit uns macht', 'Leckfor et al. (2023)', '10.1177/02654075221149955'],
        ['Wie sich die Belastung über mehrere Tage entwickelt', 'Telari et al. (2025)', '10.1016/j.chb.2025.108756'],
        ['Warum die Hoffnung auf eine Antwort bleiben kann', 'Szczesniak et al. (2025)', '10.1111/pere.70018'],
        ['Wie Menschen mit offenen Fragen umgehen', 'LeFebvre & Fan (2020)', '10.1111/pere.12322'],
    ],
    'kontaktabbruch' => [
        ['Wie Menschen den eigenen Rückzug erleben', 'Wu & Bamishigbin (2023)', '10.1111/pere.12518'],
        ['Rücksicht als Motiv für Ghosting', 'Park & Klein (2024)', '10.1037/xge0001590'],
        ['Sicherheit bei der Entscheidung, einen Kontakt zu beenden', 'Freedman et al. (2022)', '10.1016/j.jesp.2022.104368'],
        ['Erfahrungen mit erneutem Kontakt', 'Campaioli et al. (2022)', '10.5817/CP2022-5-10'],
        ['Was eine Entschuldigung glaubwürdig macht · allgemeine Konfliktforschung', 'Lewicki et al. (2016)', '10.1111/ncmr.12073'],
    ],
];
?>
<details class="references">
    <summary>Was sagt die Forschung dazu?</summary>
    <p>Viele Studien untersuchen Dating oder kurze Chatkontakte. Wie es nach einer langen Freundschaft weitergeht, ist weniger gut erforscht.
        <?php if ($page === 'start'): ?>
            Die Szene am Dienstag ist erfunden.
        <?php else: ?>
            Die Nachrichtenbeispiele sind eigene Formulierungen. Wie sie bei einem bestimmten Menschen ankommen, ist offen.
        <?php endif; ?>
    </p>
    <ul>
        <?php foreach ($references[$page] as [$topic, $authors, $doi]): ?>
            <li><a href="https://doi.org/<?= htmlspecialchars($doi) ?>"><?= htmlspecialchars($topic) ?></a>
                <small><?= htmlspecialchars($authors) ?></small></li>
        <?php endforeach; ?>
    </ul>
</details>
<details>
    <summary>Ich möchte mit jemandem darüber reden</summary>
    <p>Wenn dich die Situation belastet, kann ein Gespräch mit einer Person außerhalb deines Freundeskreises guttun. Im <a href="https://beratungsfinder.de/">Beratungsfinder der DAJEB</a> findest du kostenfreie Beratung in Deutschland, vor Ort, online oder am Telefon.</p>
</details>
