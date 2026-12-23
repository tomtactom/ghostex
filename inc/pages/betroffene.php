<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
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
<section id="zweifel" tabindex="-1">
    <h2>„War beim letzten Mal irgendwas?“</h2>
    <p>Ihr habt euch an der Tür noch ewig festgequatscht. Jetzt liest du eure letzten Nachrichten durch und suchst die Stelle, an der sich etwas verändert hat.</p>
    <p>Wenn du dabei irgendwann bei „Ich war wohl zu anstrengend“ landest, lohnt sich ein Blick auf das, was du tatsächlich weißt. Du hast gefragt, ob ihr euch wiederseht. Eine Antwort steht aus. Was die andere Person über dich denkt, geht daraus nicht hervor.</p>
    <details>
        <summary>Wir hatten vorher Streit.</summary>
        <p>Gibt es etwas Konkretes, das du heute anders sagen würdest? Dafür kannst du Verantwortung übernehmen. Aus der Funkstille allein erfährst du wenig darüber, wie die andere Person den Streit erlebt hat.</p>
    </details>
    <p>Und es tut weh, dass ausgerechnet der Mensch, mit dem du sonst über so was reden würdest, gerade fehlt.</p>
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
<section id="wieder" tabindex="-1">
    <h2>Wochen später kommt ein „Hey“.</h2>
    <p>Freust du dich? Bist du wütend? Vielleicht hast du die Nachricht erst mal wieder geschlossen. Wie viel Nähe möchtest du jetzt eigentlich?</p>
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
<section id="vertrauen" tabindex="-1">
    <h2>„Können wir das noch mal versuchen?“</h2>
    <p>Ihr habt euch ausgesprochen. Auf dem Heimweg merkst du, wie sehr du dich aufs nächste Treffen freust. Und dann fällt dir ein, wie oft du schon vergeblich gewartet hast.</p>
    <p>Was würde beim nächsten Mal einen Unterschied machen? Vielleicht geht es dir vor allem darum, deinen Abend planen zu können.</p>
    <details>
        <summary>Wie spreche ich das an?</summary>
        <p>„Wenn wir fürs Kino verabredet sind und ich bis mittags nichts höre, weiß ich nie, ob ich dir eine Karte mitkaufen kann. Wie wär’s, wenn wir künftig beide selbst buchen?“</p>
        <p>Was passt zu euch beiden? Probiert eine kleine Absprache beim nächsten Treffen aus. Danach kannst du schauen, ob du dich damit wohler fühlst.</p>
    </details>
    <details>
        <summary>Die andere Person weiß selbst noch keinen Rat.</summary>
        <p>Vielleicht bleibt es für heute bei einem „Ich weiß es auch nicht“. Du kannst dir Zeit nehmen und für dich entscheiden, wie viel du gerade planen möchtest. Wer beim nächsten Mal die Initiative übernimmt, könnt ihr auch später besprechen.</p>
    </details>
</section>
<section id="muster" tabindex="-1">
    <h2>„Jetzt warte ich schon wieder.“</h2>
    <p>Beim letzten Gespräch hast du verstanden, warum es so lange still war. Die Entschuldigung hat dir gutgetan. Und heute sitzt du wieder mit einem freien Abend da.</p>
    <p>Was hat sich seit dem Gespräch für dich im Alltag verändert? Wer macht Vorschläge, wer fragt nach, wer hält sich Zeit frei?</p>
    <details>
        <summary>Ich verstehe die Gründe und bin trotzdem verletzt.</summary>
        <p>Du kennst die Belastung der anderen Person. Deine eigene spürst du vielleicht daran, dass du schon beim Abschicken unruhig wirst. Wie wäre es, die nächste Verabredung der anderen Person zu überlassen und deine Woche so zu planen, wie sie dir gefällt?</p>
    </details>
    <details>
        <summary>Ab und zu kommt ein Herz auf meine Story.</summary>
        <p>Über das Herz hast du dich gefreut. Deine Frage nach einem Treffen ist weiterhin offen. Wenn dich jede Reaktion wieder ins Warten bringt, kannst du die Beiträge für eine Weile ausblenden.</p>
    </details>
    <details>
        <summary>Wir sehen uns im selben Freundeskreis.</summary>
        <p>Für den nächsten Abend kann ein kurzes „Hallo“ reichen. Wenn du Rückhalt möchtest, verabrede dich vorher mit einer vertrauten Person. Ihr könnt auch zusammen gehen, falls es dir zu viel wird.</p>
    </details>
    <p><a href="#vertrauen">Wir wollen beide etwas verändern</a></p>
</section>
<section id="abschied" tabindex="-1">
    <h2>Die Freundschaft ist vorbei. Ich würde dich gern noch einmal sehen.</h2>
    <p>Vielleicht hast du selbst den Schlussstrich gezogen. Was dir noch fehlt, ist die Gelegenheit, einander zu sagen, was euch die Zeit zusammen bedeutet hat.</p>
    <p>Für einen gemeinsamen Abschied braucht es ein Ja von euch beiden. Bei einer Bitte um Ruhe oder einer Blockierung bleibt der Abstand bestehen.</p>
    <p><a href="#offen">Ich habe schon gefragt und warte noch.</a></p>
    <p data-paused hidden>Die Einladung bleibt ausgeblendet, solange du Abstand gewählt hast. <a href="#nachrichten">Angabe ansehen oder ändern</a></p>
    <details data-outreach>
        <summary>Wir sind noch in Kontakt. Wie frage ich?</summary>
        <p>„Für mich bleibt es dabei, dass unsere Freundschaft zu Ende ist. Ich würde mich gern in Ruhe von dir verabschieden. Könntest du dir vorstellen, dass wir uns noch mal auf einen Kaffee treffen? Wenn du das nicht möchtest, verstehe ich das.“</p>
        <p>Wenn die Frage offen bleibt, kannst du es bei dieser einen Einladung belassen.</p>
    </details>
    <details>
        <summary>Wir wollen uns beide treffen.</summary>
        <p>Wo könnt ihr in Ruhe reden und auch wieder gehen? Vereinbart einen überschaubaren Zeitraum. Du könntest eine Erinnerung mitbringen, über die du heute noch lächelst. Auch was dir wehgetan hat, hat hier Platz.</p>
    </details>
</section>
<section id="offen" tabindex="-1">
    <h2>Auch meine Bitte um ein letztes Gespräch bleibt offen.</h2>
    <p>Du hattest dich schon darauf eingestellt, dass ihr euch künftig seltener oder gar nicht mehr seht. Jetzt wartest du doch wieder. Diesmal auf die Gelegenheit, Tschüss zu sagen.</p>
    <p>Du hast ausgesprochen, was du dir wünschst. Warum die Antwort ausbleibt, bleibt offen. Für ein Treffen gibt es gerade keine Zusage.</p>
    <details>
        <summary>Ich überlege, noch ein letztes Mal zu fragen.</summary>
        <p>Wie ging es dir in den Tagen nach deiner letzten Frage? Falls du merkst, dass du wieder von vorn anfangen würdest zu warten, lass die Einladung stehen. Die andere Person kann darauf zurückkommen. Ob du dann noch reden möchtest, kannst du in Ruhe entscheiden.</p>
    </details>
    <details>
        <summary>Mir fehlt, dass jemand weiß, was wir hatten.</summary>
        <p>Wem würdest du gern erzählen, wie ihr euch kennengelernt habt? „Hast du heute Abend ein bisschen Zeit? Ich würde dir gern von jemandem erzählen, den ich gerade vermisse.“</p>
    </details>
    <p>Du kannst dir schon heute einen Moment für deinen Abschied nehmen. Auch wenn du dir das gemeinsame Gespräch weiterhin wünschst.</p>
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
