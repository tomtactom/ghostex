<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section id="perspektive" tabindex="-1">
    <h2>Was kam bei der anderen Person an?</h2>
    <p>Was war das Letzte, das du der anderen Person gesagt hast? Wenn es „Bis Dienstag“ war, hat sie sich den Nachmittag womöglich freigehalten.</p>
    <p>Du weißt, was seitdem bei dir los war. Was davon wusste sie?</p>
    <details>
        <summary>Ich brauchte einfach eine Pause.</summary>
        <p>Als du das Handy weggelegt hast, warst du vielleicht erst mal erleichtert. Wer dir „Alles okay bei dir?“ geschrieben hat, hat sich womöglich genau in dem Moment Sorgen gemacht.</p>
        <p>Falls du wieder Kontakt möchtest, könntest du fragen „Wie war das für dich, als du so lange nichts von mir gehört hast?“ Lass dir erzählen, was du bisher nur vermuten kannst.</p>
    </details>
    <details>
        <summary>Für mich war es schon länger vorbei.</summary>
        <p>Du hattest Zeit, dich an den Gedanken zu gewöhnen. Woran hätte die andere Person erkennen können, dass du die Freundschaft beenden möchtest?</p>
        <p>Wenn ihr darüber sprecht, kann die Nachricht für sie ganz neu sein. Vielleicht fallen ihr die Fragen dazu erst auf dem Heimweg ein.</p>
    </details>
    <p>Hast du dich zurückgezogen, weil du dich unsicher fühlst? <a href="#schutz">Hier geht es um deinen Schutz.</a></p>
</section>
<section id="verantwortung" tabindex="-1">
    <h2>„Das ist mir inzwischen so peinlich.“</h2>
    <p>„Sorry, bei mir war so viel los.“ Das kann stimmen. Wenn du dich vor einem Abschied gedrückt hast, könntest du auch das aussprechen.</p>
    <p>„Du hast mich zweimal gefragt, ob wir uns noch sehen. Ich wusste schon, dass ich das nicht mehr möchte. Ich hab mich vor dem Gespräch gedrückt und dich warten lassen. Das tut mir leid.“</p>
    <p>Was davon trifft auf dich zu? Wenn du selbst noch unsicher bist, sag genau das. Und wenn du um Entschuldigung bittest, gib der anderen Person Zeit. Auch ein „Ich bin immer noch sauer“ kann die Antwort sein.</p>
</section>
<section id="abschied" tabindex="-1">
    <h2>Ich würde mich gern persönlich verabschieden.</h2>
    <div class="pause" hidden>
        <p>Du hast angegeben, dass du schon auf eine Antwort wartest oder eine Kontaktgrenze besteht. Lass der anderen Person den Abstand. Du kannst dich auch für dich selbst verabschieden.</p>
        <a href="#nachrichten">Meine Angabe ansehen oder ändern</a>
    </div>
    <div class="invitation">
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
    </div>
</section>
<section id="gespraech" tabindex="-1">
    <h2>Und dann steht ihr voreinander.</h2>
    <p>Ihr habt euch beide für ein Abschiedsgespräch entschieden.</p>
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
<section id="schutz" tabindex="-1">
    <h2>Ich brauche Abstand, um mich zu schützen.</h2>
    <p>Wenn dich jemand bedrängt, bedroht oder deine Grenzen wiederholt übergeht, hat deine Sicherheit Vorrang. Du kannst den Kontakt beendet lassen und die Person blockieren. Auch eine letzte Nachricht kann den Kontakt wieder öffnen.</p>
    <p>Bei wiederholter Belästigung findest du <a href="https://www.polizei-beratung.de/fileadmin/Medien/045-IB-Stalking.pdf">Hinweise und Anlaufstellen zum Thema Stalking (PDF)</a>.</p>
    <p>Wem vertraust du? Wenn du möchtest, bitte jemanden, bei dir zu bleiben, während du entscheidest, wie du mit weiteren Nachrichten umgehst.</p>
</section>
