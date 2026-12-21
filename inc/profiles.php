<?php
// Jede Kontur ist eine verkleinerte Kopie desselben Profils.
if (!isset($page)) {
    http_response_code(404);
    exit;
}
?>
<svg class="profiles" viewBox="0 0 560 420" aria-hidden="true" fill="none" stroke-width="2.6" stroke-linecap="round">
    <defs>
        <path id="profile" vector-effect="non-scaling-stroke"
              d="M102 395 C-132 265 133 -61 218 96
                 c24 27 19 51 17 75 -1 13 35 48 30 55 -4 7 -23 6 -23 14
                 0 7 9 10 6 14 -2 4 -12 7 -12 7 0 0 13 4 8 11
                 -16 18 8 43 -23 48 -19 3 -58 -19 -64 -5 -8 18 3 44 8 51"/>
        <g id="lines">
            <?php for ($i = 0; $i < 24; $i++): ?>
                <use href="#profile" transform="translate(<?= $i * 41 / 24 ?> <?= $i * 198 / 24 ?>) scale(<?= 1 - $i / 24 ?>)"/>
            <?php endfor; ?>
        </g>
    </defs>
    <g class="left"><use href="#lines" transform="translate(0 -10)"/></g>
    <g class="right"><use href="#lines" transform="translate(558 9) scale(-1 .97)"/></g>
</svg>
