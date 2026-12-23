<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section id="perspektive" tabindex="-1">
    <h2>Was kam bei der anderen Person an?</h2>
    <p>Was war das Letzte, das du der anderen Person gesagt hast? Wenn es „Bis Dienstag“ war, hat sie sich den Nachmittag womöglich freigehalten.</p>
    <p>Du weißt, was seitdem bei dir los war. Was davon wusste sie?</p>
    <details>
        <summary>Ich brauchte einfach eine Pause.</summary>
        <p>Als du das Handy weggelegt hast, warst du vielleicht erst mal erleichtert. Wer dir „Alles okay bei dir?“ geschrieben hat, hat sich womöglich genau in dem Moment Sorgen gemacht.</p>
        <p data-outreach>Falls du wieder Kontakt möchtest, könntest du fragen „Wie war das für dich, als du so lange nichts von mir gehört hast?“ Lass dir erzählen, was du bisher nur vermuten kannst.</p>
    </details>
    <details>
        <summary>Für mich war es schon länger vorbei.</summary>
        <p>Du hattest Zeit, dich an den Gedanken zu gewöhnen. Woran hätte die andere Person erkennen können, dass du die Freundschaft beenden möchtest?</p>
        <p>Wenn ihr darüber sprecht, kann die Nachricht für sie ganz neu sein. Vielleicht fallen ihr die Fragen dazu erst auf dem Heimweg ein.</p>
    </details>
    <p>Hast du dich zurückgezogen, weil du dich unsicher fühlst? <a href="#schutz">Hier geht es um deinen Schutz.</a></p>
</section>
<section id="aufgeschoben" tabindex="-1">
    <h2>„Das beantworte ich in Ruhe.“</h2>
    <p>Erst sitzt du in der Bahn. Dann kommst du nach Hause und denkst beim Zähneputzen wieder dran. Am Wochenende hast du das Gefühl, dass du inzwischen eine ziemlich gute Erklärung brauchst.</p>
    <p>Was steht dir heute im Weg?</p>
    <details>
        <summary>Ich verliere die Nachricht aus dem Blick.</summary>
        <p>Wann hast du das nächste Mal ein paar ruhige Minuten? Leg dir genau dafür eine Erinnerung an. Falls eine Verabredung im Raum steht, schau zuerst nach, ob die andere Person gerade auf ein Ja oder Nein wartet.</p>
    </details>
    <details>
        <summary>Ich schäme mich, weil es so lange her ist.</summary>
        <p>Wenn du an eine Frage denkst, die noch offen ist, wie würdest du sie heute beantworten? Schreib diesen Satz erst mal für dich auf. Was du bedauerst, kannst du danach ergänzen.</p>
    </details>
    <details>
        <summary>Nach unserem Streit fehlen mir die Worte.</summary>
        <p>Was hat dich verletzt? Und was bedauerst du an deinem eigenen Verhalten? Das können zwei verschiedene Dinge sein. Falls du dich im Kontakt unsicher fühlst, findest du <a href="#schutz">hier Gedanken zum Selbstschutz</a>.</p>
    </details>
    <details>
        <summary>Ich mag die Person und habe wenig Kraft.</summary>
        <p>Was wäre selbst in einer anstrengenden Woche machbar? Vielleicht passt ein kurzes Telefonat. Vielleicht brauchst du gerade eine Pause. Wie viel du über deine Gesundheit erzählst, liegt bei dir.</p>
    </details>
</section>
<section id="schutz" tabindex="-1">
    <h2>Ich brauche Abstand, um mich zu schützen.</h2>
    <p>Wenn dich jemand bedrängt, bedroht oder deine Grenzen wiederholt übergeht, hat deine Sicherheit Vorrang. Du kannst den Kontakt beendet lassen und die Person blockieren. Auch eine letzte Nachricht kann den Kontakt wieder öffnen.</p>
    <p>Bei wiederholter Belästigung findest du <a href="https://www.polizei-beratung.de/fileadmin/Medien/045-IB-Stalking.pdf">Hinweise und Anlaufstellen zum Thema Stalking (PDF)</a>.</p>
    <p>Wem vertraust du? Wenn du möchtest, bitte jemanden, bei dir zu bleiben, während du entscheidest, wie du mit weiteren Nachrichten umgehst.</p>
</section>
<section id="verantwortung" tabindex="-1">
    <h2>„Das ist mir inzwischen so peinlich.“</h2>
    <p>Was hast du konkret getan? Was hat das für den anderen Menschen bedeutet? Falls du das noch nicht weißt, kannst du es offenlassen.</p>
    <p>„Du hast extra einen Abend für mich freigehalten und ich hab dir nicht abgesagt. Das tut mir leid.“</p>
    <details>
        <summary>Ich wusste schon, dass ich keinen Kontakt mehr möchte.</summary>
    <p>„Du hast mich zweimal gefragt, ob wir uns noch sehen. Ich wusste schon, dass ich das nicht mehr möchte. Ich hab mich vor dem Gespräch gedrückt und dich warten lassen. Das tut mir leid.“</p>
    </details>
    <p>Was davon trifft auf dich zu? Wenn du selbst noch unsicher bist, sag genau das. Und wenn du um Entschuldigung bittest, gib der anderen Person Zeit. Auch ein „Ich bin immer noch sauer“ kann die Antwort sein.</p>
</section>
<section id="nachrichten" tabindex="-1">
    <h2>Ich möchte mich wieder melden.</h2>
    <p>Falls jemand um Ruhe gebeten hat, lass den Kontakt ruhen.</p>
    <?php require __DIR__ . '/../contact.php'; ?>
    <?php
    $messages = [
        'Ich möchte mich nach langer Zeit entschuldigen' => 'Ich hab damals einfach aufgehört, dir zu antworten. Dass ich dich damit so hängen gelassen habe, tut mir leid. Ich erwarte keine Antwort.',
        'Ich möchte wieder Kontakt' => 'Hey, mir fehlen unsere Gespräche. Es tut mir leid, dass ich mich damals einfach nicht mehr gemeldet habe. Wärst du offen dafür, mal zu telefonieren?',
        'Mir ist gerade alles zu viel' => 'Ich hab mich zurückgezogen, weil mir gerade alles zu viel ist. Tut mir leid, dass ich dir das erst jetzt sage. Im Moment schaffe ich keine Treffen. Ich weiß noch nicht, wann sich das ändert.',
        'Ich wünsche mir weniger Kontakt' => 'Ich sehe dich gern. Jede Woche ist mir inzwischen zu viel. Es tut mir leid, dass ich deine Frage einfach offengelassen habe. Wie wär’s, wenn wir uns ab und zu spontan verabreden?',
        'Ich bin noch unsicher' => 'Ich weiß gerade selbst nicht, wie es mit uns weitergeht. Tut mir leid, dass ich mich so lange nicht gemeldet habe. Ich würde gern noch ein paar Tage nachdenken. Am Sonntag rufe ich dich an, auch wenn ich dann noch unsicher bin.',
    ];
    require __DIR__ . '/../messages.php';
    ?>
</section>
<section id="danach" tabindex="-1">
    <h2>„Ich hab mich entschuldigt. Wie geht’s jetzt weiter?“</h2>
    <p>Es war eine Erleichterung, das endlich auszusprechen. Ein paar Tage später steht wieder eine Frage im Chat. Diesmal merkst du gleich, wie du das Antworten verschiebst.</p>
    <details>
        <summary>Wir wollen beide in Kontakt bleiben.</summary>
        <p>Frag nach einer konkreten Situation. Was war beim letzten Mal besonders schwer? Vielleicht ging es um die zwei freien Tage, die dein Gegenüber extra für einen Besuch eingeplant hatte.</p>
        <p>Wenn die Initiative bisher oft von der anderen Seite kam, könntest du den nächsten Termin selbst vorschlagen. Frag nach dem Treffen, wie das für euch beide war.</p>
    </details>
    <details>
        <summary>Ich habe eine Zusage wieder nicht eingehalten.</summary>
        <p>Was ist für die andere Person dadurch liegen geblieben? Übernimm den Teil, den du noch klären kannst. Wenn etwa eine Reservierung offen ist, kümmere dich darum. Ein neues Versprechen kann warten, bis du weißt, was du einhalten kannst.</p>
        <p>Du kannst bedauern, was passiert ist, auch wenn die andere Person inzwischen Abstand möchte.</p>
    </details>
    <details>
        <summary>Meine Entschuldigung blieb unbeantwortet.</summary>
        <p>Das Warten kann schwerfallen. Lass die Nachricht stehen. Ob die andere Person wieder Kontakt möchte, entscheidet sie selbst. Was du beim nächsten Mal anders machen willst, kannst du auch für dich festhalten.</p>
    </details>
    <details>
        <summary>Die Freundschaft ist inzwischen vorbei.</summary>
        <p>Eine Entschuldigung kann angenommen sein und die Freundschaft zu Ende. Hat dich die andere Person ausdrücklich um ein letztes Gespräch gebeten? <a href="#gebeten">Hier kannst du dir überlegen, wie du dazu stehst.</a></p>
    </details>
</section>
<section id="gebeten" tabindex="-1">
    <h2>„Können wir uns wenigstens noch verabschieden?“</h2>
    <p>Die Freundschaft ist schon zu Ende. Jetzt liegt da diese Frage. Vielleicht befürchtest du, beim Treffen wieder über die ganze Entscheidung zu reden. Vielleicht würdest du selbst gern noch etwas sagen.</p>
    <p>Wer um einen Abschied bittet, möchte womöglich ein letztes Mal erzählen, was schön war und was wehgetan hat. Auch das Warten auf deine Antwort kann wieder wehtun.</p>
    <p>Ist die Einladung noch aktuell und fühlt sich ein Gespräch für dich sicher an? Eine spätere Bitte um Ruhe hat Vorrang. <a href="#schutz">Wenn du dich bedrängt fühlst</a></p>
    <div data-outreach>
        <details>
            <summary>Ich möchte mich treffen.</summary>
            <p>„Ja, ich würde dich gern noch mal sehen und mich verabschieden. Es tut mir leid, dass ich deine Frage so lange offengelassen habe. Passt dir ein Spaziergang am Samstag?“</p>
            <p>Wenn die Einladung länger her ist, frag zuerst, ob der Wunsch noch besteht. Erst wenn ihr beide zugesagt habt, steht ein Treffen an.</p>
        </details>
        <details>
            <summary>Am Telefon wäre es leichter.</summary>
            <p>„Ein Treffen ist mir gerade zu viel. Ich würde mich gern am Telefon von dir verabschieden. Wie wäre das für dich?“</p>
        </details>
        <details>
            <summary>Ich habe Angst vor der Reaktion.</summary>
            <p>Was macht dir Sorgen? Wenn du fürchtest, die andere Person zu enttäuschen, kannst du schon vorher sagen, dass du bei deiner Entscheidung bleibst. Bei Angst um deine Sicherheit kannst du den Kontakt ruhen lassen.</p>
        </details>
        <details>
            <summary>Ich weiß es noch nicht.</summary>
            <p>Kannst du absehen, wann du eine Entscheidung treffen kannst? Nenne nur dann einen Zeitpunkt. Wenn du gerade gar keine Zusage machen kannst, sag das ehrlich. So kann die andere Person für sich planen.</p>
        </details>
        <details>
            <summary>Ich möchte kein Abschiedsgespräch.</summary>
            <p>„Ich habe über deine Frage nachgedacht. Ich möchte mich nicht mehr treffen und auch nicht telefonieren. Es tut mir leid, dass ich dich mit der Frage so lange hab warten lassen. Mach’s gut.“</p>
        </details>
    </div>
    <p data-paused hidden>Du hast angegeben, dass der Kontakt gerade ruht. <a href="#nachrichten">Angabe ansehen oder ändern</a></p>
    <p data-outreach><a href="#gespraech">Wir haben schon einen Termin vereinbart.</a></p>
</section>
<section id="abschied" tabindex="-1">
    <h2>Ich würde mich gern persönlich verabschieden.</h2>
    <div class="pause" data-paused hidden>
        <p>Du hast angegeben, dass du schon auf eine Antwort wartest oder eine Kontaktgrenze besteht. Lass der anderen Person den Abstand. Du kannst dich auch für dich selbst verabschieden.</p>
        <a href="#nachrichten">Meine Angabe ansehen oder ändern</a>
    </div>
    <div class="invitation" data-outreach>
    <p>Ein „Können wir uns mal treffen?“ kann nach einem Neuanfang klingen. Wenn deine Entscheidung feststeht, sag schon bei der Einladung, worum es dir geht.</p>
    <p>Hat die Person dich um Abstand gebeten oder blockiert? Dann lass es dabei. Auch wenn du dich gern noch entschuldigen würdest.</p>
    <details>
        <summary>Wie frage ich nach einem Treffen?</summary>
        <p>„Es tut mir leid, dass ich dir so lange nicht geantwortet habe. Ich möchte die Freundschaft beenden. Mir liegt viel daran, mich persönlich von dir zu verabschieden. Wollen wir eine Runde spazieren gehen? Ich würde auch gern hören, wie die letzten Wochen für dich waren.“</p>
        <p>Vielleicht wäre der anderen Person ein Telefonat lieber. Wenn sie ablehnt oder keine Antwort kommt, bleibt es bei der Einladung. Ein unangekündigter Besuch nimmt ihr diese Wahl.</p>
    </details>
    <?php
    $messages = [
        'Wir möchten uns schriftlich verabschieden' => 'Es tut mir leid, dass ich dich so lange im Ungewissen gelassen habe. Ich möchte unsere Freundschaft beenden. Unsere gemeinsame Zeit war mir wichtig. Mach’s gut.',
    ];
    require __DIR__ . '/../messages.php';
    ?>
    <p><a href="#gespraech">Wie fange ich beim Treffen an?</a></p>
    </div>
</section>
<section id="gespraech" tabindex="-1">
    <h2>Und dann steht ihr voreinander.</h2>
    <p>Diese Beispiele sind für den Fall, dass ihr euch beide für ein Abschiedsgespräch entschieden habt. <a href="#gebeten">Du überlegst noch, ob du zusagen möchtest?</a></p>
    <?php
    $prompts = ['Wofür möchte ich mich entschuldigen?', 'Was würde ich gern von dir erfahren?', 'Was kann ich dir für die Zeit danach ehrlich zusagen?'];
    require __DIR__ . '/../notiz.php';
    ?>
    <p>Ihr redet fünf Minuten über die Baustelle vor dem Café. Irgendwann fällt dir auf, dass du schon wieder darauf wartest, dass die andere Person anfängt.</p>
    <p>„Ich weiß gerade nicht, wie ich anfangen kann. Du hast mich gefragt, ob alles okay ist, und ich hab dich einfach hängen lassen. Das tut mir leid.“</p>
    <p>Wie geht es weiter, wenn die Antwort wehtut?</p>
    <details>
        <summary>„Ich hab mir echt Sorgen um dich gemacht.“</summary>
        <p>Vielleicht liegt dir schon ein „Ich hatte so viel um die Ohren“ auf der Zunge. Lass die andere Person erst erzählen. „Wann hast du angefangen, dir Sorgen zu machen?“ Frag nur, wenn du die Antwort auch hören möchtest.</p>
    </details>
    <details>
        <summary>„Warum hast du denn nichts gesagt?“</summary>
        <p>Was hat dich damals abgehalten? Falls es Angst war, könnte das so klingen.</p>
        <p>„Ich hatte Angst, dass du weinst und ich dann doch wieder ein Treffen ausmache. Also hab ich das Gespräch immer weiter aufgeschoben. Damit hab ich dich wochenlang im Ungewissen gelassen.“</p>
    </details>
    <details>
        <summary>Die andere Person weint.</summary>
        <p>Ihr könnt einen Moment schweigen. „Magst du dich kurz mit mir hier hinsetzen?“ Wenn dir gerade selbst die Worte fehlen, kannst du auch das sagen.</p>
        <p>Ein „Wir können uns ja trotzdem ab und zu sehen“ weckt Hoffnungen. Passt das wirklich zu dem, was du willst?</p>
    </details>
    <details>
        <summary>„Können wir es noch mal versuchen?“</summary>
        <p>„Ich verstehe, dass du dir das wünschst. Für mich ist die Freundschaft vorbei. Mir fällt es auch schwer, das gerade so zu sagen.“</p>
        <p>Es kann sein, dass die andere Person dann gehen möchte. Sie entscheidet, wie viel sie noch hören will und ob sie deine Entschuldigung annimmt.</p>
    </details>
</section>
<section id="gehen" tabindex="-1">
    <h2>Was möchtest du beim Gehen noch sagen?</h2>
    <p>Woran denkst du gern zurück? Wenn dir etwas einfällt, erzähl es so, wie du es in Erinnerung hast.</p>
    <p>„Weißt du noch, als ich hier neu war? Die ersten Wochen kannte ich kaum jemanden. Ich hab mich immer so auf die Dienstage mit dir gefreut. Danke, dass du mich damals einfach mitgenommen hast.“</p>
    <p>Und wenn ihr am Ende verabredet, dass du am Freitag noch die Bücher vorbeibringst, bring sie am Freitag vorbei.</p>
</section>
