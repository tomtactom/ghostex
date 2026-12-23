<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<div class="contact">
    <p><strong>Was trifft auf euch zu?</strong></p>
    <details name="kontakt" data-rest>
        <summary>Es gibt eine klare Kontaktgrenze.</summary>
        <p>Wenn jemand um Ruhe gebeten oder dich blockiert hat, lass den Kontakt auch über andere Wege ruhen. Was dir noch auf der Seele liegt, könntest du für dich aufschreiben.</p>
    </details>
    <?php if ($page === 'betroffene'): ?>
        <details name="kontakt" data-rest>
            <summary>Ich habe schon mehrmals gefragt.</summary>
            <p>Du hast schon gesagt, was du wissen möchtest. Wie wäre es, wenn du den Chat für heute schließt? Wenn dir jetzt jemand zum Reden fehlt, könntest du einer vertrauten Person schreiben. „Hast du kurz Zeit? Ich würde gerade gern erzählen, was passiert ist.“</p>
        </details>
        <details name="kontakt" data-rest>
            <summary>Ich warte auf eine Antwort zu einem Abschied.</summary>
            <p>Deine Einladung steht. <a href="#offen">Was dir jetzt beim Abschied helfen kann</a></p>
        </details>
        <details name="kontakt">
            <summary>Ich möchte zum ersten Mal nachfragen.</summary>
            <p>Was genau möchtest du wissen? Eine kurze Frage reicht oft aus. Überleg dir auch, was du nach dem Abschicken vorhast, wenn die Antwort auf sich warten lässt.</p>
        </details>
    <?php else: ?>
        <details name="kontakt" data-rest>
            <summary>Ich habe mich schon entschuldigt und warte.</summary>
            <p>Wenn es dir schwerfällt, die Ungewissheit auszuhalten, sprich mit jemandem, den du gut kennst. Die andere Person entscheidet in ihrem Tempo, ob sie antworten möchte.</p>
        </details>
        <details name="kontakt">
            <summary>Nach der Entschuldigung ist es wieder passiert.</summary>
            <p><a href="#danach">Was kann ich jetzt konkret verändern?</a></p>
        </details>
        <details name="kontakt">
            <summary>Ich habe mich bisher gar nicht gemeldet.</summary>
            <p>Was möchtest du für deinen Teil erklären? Wenn du ein Gespräch anbietest, überleg dir, wann du wirklich Zeit zum Zuhören hast.</p>
        </details>
    <?php endif; ?>
</div>
