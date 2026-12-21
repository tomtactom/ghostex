<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section id="zweifel" tabindex="-1">
    <h2>„War beim letzten Mal irgendwas?“</h2>
    <p>Ihr habt euch an der Tür noch ewig festgequatscht. Jetzt liest du eure letzten Nachrichten durch und suchst die Stelle, an der sich etwas verändert hat.</p>
    <p>Wenn du dabei irgendwann bei „Ich war wohl zu anstrengend“ landest, lohnt sich ein Blick auf das, was du tatsächlich weißt. Du hast gefragt, ob ihr euch wiederseht. Eine Antwort steht aus. Was die andere Person über dich denkt, geht daraus nicht hervor.</p>
    <p>Und es tut weh, dass ausgerechnet der Mensch, mit dem du sonst über so was reden würdest, gerade fehlt.</p>
</section>
<section id="heute" tabindex="-1">
    <h2>Ich schau schon wieder nach.</h2>
    <p>Du legst das Handy weg. Zwei Minuten später hast du den Chat wieder offen. Was hoffst du da gerade zu lesen?</p>
    <p>Da steht „zuletzt online vor einer Minute“. Und schon geht’s wieder los. „Dann hat sie meine Nachricht doch bestimmt gesehen?“</p>
    <details>
        <summary>Nach dem Nachschauen geht’s mir schlechter</summary>
        <p>Für heute Abend könntest du den Chat aus deiner Übersicht nehmen und das Handy beim Essen in der Küche lassen. Wenn es dich wieder hinzieht, sag dir kurz, was los ist. „Du fehlst mir gerade.“ Dann schau, wonach dir ist.</p>
        <p>Manchmal tut Gesellschaft gut. „Hast du nachher Zeit, eine Runde rauszugehen? Ich häng grad ziemlich durch.“</p>
    </details>
    <details>
        <summary>Ich halte mir immer noch den Abend frei</summary>
        <p>Wenn dich jemand für Dienstag ins Kino einlädt und du Lust hast, sag zu. Falls die Nachricht doch noch kommt, kannst du dann überlegen, wann es dir passt.</p>
    </details>
</section>
<section id="nachrichten" tabindex="-1">
    <h2>Noch einmal schreiben?</h2>
    <p>Wie war der Abend, nachdem du die letzte Nachricht abgeschickt hattest? Wenn du danach stundenlang aufs Handy geschaut hast, ist das ein guter Grund, den nächsten Entwurf erst mal liegen zu lassen.</p>
    <p>Falls jemand um Ruhe gebeten hat, lass den Kontakt ruhen.</p>
    <?php require __DIR__ . '/../contact.php'; ?>
    <?php
    $messages = [
        'Ich möchte wissen, wo wir stehen' => 'Hey, ich vermisse unsere Treffen. Möchtest du mich noch sehen? Ich würde gern wissen, woran ich bin.',
        'Ich möchte sagen, wie es mir geht' => 'Ich hab mir Sorgen um dich gemacht. Inzwischen frag ich mich, ob unsere Freundschaft für dich vorbei ist. Dass ich das nur raten kann, tut mir weh.',
        'Ich möchte mich verabschieden' => 'Ich merke, dass mir das Warten nicht guttut. Ich werde mich jetzt nicht mehr melden. Ich bin froh, dass wir die Zeit zusammen hatten. Mach’s gut.',
    ];
    require __DIR__ . '/../messages.php';
    ?>
</section>
<section id="loslassen" tabindex="-1">
    <h2>Wie verabschiede ich mich allein?</h2>
    <p>„Wenn ich gewusst hätte, dass wir uns an dem Abend zum letzten Mal sehen, hätte ich dir noch gesagt …“</p>
    <p>Wenn du magst, schreib den Satz für dich weiter. Was wirst du vermissen? Worüber bist du noch sauer? Der Brief bleibt bei dir. Auch die Stellen, die du der anderen Person nie so sagen würdest.</p>
    <?php
    $prompts = ['Das hätte ich dir gern noch gesagt …', 'Was mir fehlen wird …', 'Was ich mir für die nächste Woche wünsche …'];
    require __DIR__ . '/../notiz.php';
    ?>
    <p>Gerade an den Tagen, an denen ihr euch sonst gesehen habt, kann die Lücke groß sein. Wem könntest du erzählen, wie eure Dienstage waren?</p>
</section>
<section id="wieder" tabindex="-1">
    <h2>Wochen später kommt ein „Hey“.</h2>
    <p>Du freust dich. Und merkst, wie du schon wieder auf die nächste Nachricht wartest. Wie viel Nähe möchtest du jetzt eigentlich?</p>
    <details>
        <summary>Ich möchte erst darüber reden, was los war.</summary>
        <p>„Ich freu mich, von dir zu hören. Bevor wir uns wieder verabreden, würde ich gern verstehen, warum du damals weg warst.“</p>
        <p>Was passiert, wenn du erzählst, wie es dir ging? Hört die Person zu? Hält sie sich an das, was ihr verabredet?</p>
    </details>
    <details>
        <summary>Ich weiß noch gar nicht, was ich will.</summary>
        <p>Du kannst die Nachricht erst mal liegen lassen. Wenn du kurz reagieren möchtest, reicht auch „Deine Nachricht kam für mich ziemlich überraschend. Ich brauch ein bisschen Zeit.“</p>
    </details>
    <details>
        <summary>Für mich ist es vorbei.</summary>
        <p>„Ich möchte den Kontakt nicht wieder aufnehmen. Bitte schreib mir nicht mehr.“</p>
    </details>
    <p>Ist das schon öfter so gelaufen? Du kannst eine Einladung ausschlagen, den Chat stummschalten oder den Kontakt ganz beenden. Auch eine Nachricht, über die du dich gefreut hast, kann erst mal unbeantwortet bleiben.</p>
</section>
