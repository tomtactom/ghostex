<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section id="einordnen" tabindex="-1">
    <h2>„Dienstag wieder Kaffee?“</h2>
    <p>Sonst kommt um die Zeit längst ein „Klar, halb vier?“ zurück. Diesmal ist am Mittwoch noch keine Antwort da. Du fragst nach, ob alles okay ist. Auch darauf kommt nichts.</p>
    <p>Wenn jemand den Kontakt einseitig abbricht und das Ende unausgesprochen lässt, nennen viele das <strong>Ghosting</strong>. Das kann beim Dating passieren, in einer Beziehung oder mitten in einer langjährigen Freundschaft.</p>
    <details>
        <summary>Ab wann ist es Ghosting?</summary>
        <p>Eine feste Zahl von Tagen gibt es dafür nicht. Vielleicht sind drei Wochen Pause zwischen euch ganz normal. Vielleicht habt ihr euch bisher jeden Abend geschrieben.</p>
        <p>Ein angekündigter Rückzug gibt Orientierung. Manchmal melden sich auch beide mit der Zeit seltener. Besonders verunsichern kann es, wenn sich der vertraute Rhythmus nur auf einer Seite ändert und offenbleibt, wie es weitergeht.</p>
    </details>
</section>
<section>
    <h2>Ein Dienstag, zwei Perspektiven</h2>
    <p>Zwei Nachrichten, die nie abgeschickt wurden.</p>
    <div class="voices">
        <a href="<?= $links['betroffene'] ?>#zweifel">
            „Gestern ist mir was passiert, das ich dir sofort erzählen wollte. Jetzt weiß ich nicht mal, ob du noch von mir hören willst.“
            <span>Wenn du auf Antwort wartest</span>
        </a>
        <a href="<?= $links['kontaktabbruch'] ?>#perspektive">
            „Ich hab gemerkt, dass ich mich gar nicht mehr auf unsere Treffen freue. Wie sag ich dir das, wenn du gerade fragst, ob es mir gut geht?“
            <span>Wenn du dich zurückgezogen hast</span>
        </a>
    </div>
</section>
