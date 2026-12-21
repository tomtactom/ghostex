<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section>
    <h2>„Habe ich etwas übersehen?“</h2>
    <p>Du liest die letzten Nachrichten noch einmal. War da schon etwas anders? Vielleicht war das letzte Treffen sogar besonders schön. Gerade dann kann es schwer sein, die Stille danach zu verstehen.</p>
    <p>Mit der Person fehlt dir vielleicht auch ein Stück Alltag. Der Anruf auf dem Heimweg. Das Foto, das du sonst sofort weitergeschickt hättest. Dass du darum trauerst, ist auch dann verständlich, wenn ihr euch nie verabschiedet habt.</p>
    <details>
        <summary>Warum schaue ich immer wieder aufs Handy?</summary>
        <p>Solange das Ende offen ist, könnte die nächste Nachricht alles verändern. Ein Teil von dir wartet vielleicht noch auf genau diesen Moment. Gleichzeitig können Traurigkeit, Wut oder der Wunsch auftauchen, selbst auf Abstand zu gehen.</p>
        <p>In zwei Chatstudien klang der Schmerz nach einem stillen Abbruch langsamer ab als nach einer klaren Absage. Wie lange es bei dir dauert, lässt sich daraus nicht ableiten.</p>
    </details>
</section>
<section>
    <h2>Was würde dir heute guttun?</h2>
    <p>Was fehlt dir in diesem Moment am meisten? Eine Antwort von genau diesem Menschen? Nähe? Oder einfach mal eine Stunde, in der du an etwas anderes denkst?</p>
    <p><strong>Wenn deine Gedanken kreisen.</strong> „Ich habe seit drei Wochen keine Antwort“ ist das, was du weißt. Vielleicht taucht dazu der Gedanke auf, du wärst zu anstrengend gewesen. Aus dem Schweigen allein lässt sich das nicht schließen.</p>
    <p><strong>Wenn der Chat dich immer wieder einholt.</strong> Du könntest ihn für einen Abend stummschalten und dir für diese Zeit etwas vornehmen, auf das du dich freust.</p>
    <p><strong>Wenn du jemanden bei dir haben möchtest.</strong> So könntest du eine vertraute Person fragen. „Mir fehlt gerade jemand. Hast du Zeit für einen Spaziergang? Ich würde einfach gern ein bisschen erzählen.“</p>
</section>
<section id="nachrichten" tabindex="-1">
    <h2>Will ich noch einmal schreiben?</h2>
    <p>Was möchtest du der Person sagen, auch wenn eine Antwort ausbleibt? Vielleicht hast du schon alles gesagt. Auch dann kannst du für dich entscheiden, wie es weitergeht.</p>
    <p>Wenn die Person keinen Kontakt mehr möchte oder dich blockiert hat, respektiere diese Grenze. Ein Brief, der bei dir bleibt, kann Platz für das Ungesagte geben.</p>
    <?php
    $messages = [
        'Ich möchte wissen, wo wir stehen' => 'Hey, ich vermisse unsere Treffen. Seit ein paar Wochen höre ich nichts mehr von dir. Möchtest du noch Kontakt mit mir? Eine kurze Antwort würde mir helfen.',
        'Ich möchte sagen, wie es mir geht' => 'Unsere Freundschaft bedeutet mir viel. Dass meine Nachrichten unbeantwortet bleiben, tut mir weh. Ich weiß gerade nicht, woran ich bin.',
        'Ich möchte mich verabschieden' => 'Ich merke, dass mir das Warten schwerfällt. Ich werde mich jetzt nicht mehr melden. Die Zeit mit dir war mir wichtig. Ich wünsche dir alles Gute.',
    ];
    require __DIR__ . '/../messages.php';
    ?>
</section>
<section>
    <h2>Und wenn es still bleibt?</h2>
    <p>Du kannst jemanden vermissen und schon wieder eigene Pläne machen. Vielleicht verabredest du dich nächsten Dienstag mit jemand anderem.</p>
    <p>Falls irgendwann eine Nachricht kommt, kannst du dir dann Zeit nehmen. Ob du dann reden möchtest, wieder Nähe suchst oder lieber Abstand hältst, entscheidest du.</p>
</section>
