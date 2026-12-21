<?php if (!isset($links[$page])) { http_response_code(404); exit; } ?>
<section>
    <h2>„Jetzt ist es schon so lange her.“</h2>
    <p>An dem Abend hattest du keine Kraft mehr für eine Antwort. Plötzlich war eine Woche vorbei. Inzwischen fühlt sich selbst ein „Hey“ seltsam an. Vielleicht hast du schon dreimal angefangen zu schreiben und alles wieder gelöscht.</p>
    <p>Manchmal gibt es auch einen klaren Grund für den Abstand. Ein Streit hat dich verletzt. Die Treffen kosten dich zunehmend Kraft. Oder dein Wunsch nach Nähe hat sich verändert.</p>
    <details>
        <summary>Ich habe mich zurückgezogen, um mich zu schützen</summary>
        <p>Wenn dich jemand bedrängt, bedroht oder deine Grenzen wiederholt übergeht, hat deine Sicherheit Vorrang. Du kannst den Kontakt beendet lassen und die Person blockieren. Auch eine letzte Nachricht kann den Kontakt wieder öffnen.</p>
        <p>Bei wiederholter Belästigung findest du <a href="https://www.polizei-beratung.de/fileadmin/Medien/045-IB-Stalking.pdf">Hinweise und Anlaufstellen zum Thema Stalking (PDF)</a>.</p>
    </details>
</section>
<section>
    <h2>Wie fühlt sich die Stille auf der anderen Seite an?</h2>
    <p>Vielleicht wolltest du jemanden schonen. Auf der anderen Seite kann dieselbe Stille ganz andere Fragen auslösen. „Ist dir etwas passiert? Habe ich dich verletzt? Sehen wir uns noch?“</p>
    <p>Du kannst an deinem Wunsch nach Abstand festhalten und bedauern, dass du die andere Person im Ungewissen gelassen hast. Eine Entschuldigung für dein Schweigen ist kein Versprechen, den Kontakt wieder aufzunehmen.</p>
    <details>
        <summary>Wie kann ich Verantwortung übernehmen?</summary>
        <p>Du könntest damit anfangen, was du selbst getan hast. „Ich habe auf deine Nachrichten nicht mehr geantwortet.“ Dann ist Platz für das, was dir leidtut, und für das, was du heute möchtest.</p>
        <p>Vielleicht weißt du noch gar nicht, wie es der Person damit ging. Wenn du offen für ihre Antwort bist, kannst du fragen und zuhören. Sie entscheidet selbst, ob sie darüber sprechen möchte und ob sie dir verzeiht.</p>
    </details>
</section>
<section id="nachrichten" tabindex="-1">
    <h2>Was möchte ich jetzt sagen?</h2>
    <p>Du kannst die Beispiele kopieren und in deinem Chat umformulieren. Vielleicht passt nur ein einziger Satz zu dir. Wenn du einen Zeitpunkt für eine Antwort nennst, überlege, ob du ihn einhalten kannst.</p>
    <p>Hat die Person um Ruhe gebeten oder dich blockiert? Dann kann Verantwortung auch heißen, diesen Abstand zu achten.</p>
    <?php
    $messages = [
        'Ich möchte mich nach langer Zeit entschuldigen' => 'Ich habe mich damals einfach nicht mehr gemeldet und dich damit im Ungewissen gelassen. Das tut mir leid. Ich wollte dir das noch sagen. Ich erwarte keine Antwort.',
        'Ich möchte wieder Kontakt' => 'Hey, ich hab in letzter Zeit oft an dich gedacht. Es tut mir leid, dass ich deine Nachrichten unbeantwortet gelassen habe. Ich vermisse unsere Gespräche. Hättest du Lust, mal zu telefonieren?',
        'Mir ist gerade alles zu viel' => 'Ich habe gerade wenig Kraft und habe mich deshalb zurückgezogen. Es tut mir leid, dass ich dir das erst jetzt sage. Im Moment schaffe ich keine Treffen. Ich weiß noch nicht, wann sich das ändert.',
        'Ich wünsche mir weniger Kontakt' => 'Ich verbringe gern Zeit mit dir. Jede Woche ein Treffen ist mir im Moment zu viel. Es tut mir leid, dass ich mich deswegen einfach nicht mehr gemeldet habe. Wie wäre es, wenn wir uns ab und zu spontan verabreden?',
        'Ich bin noch unsicher' => 'Ich weiß gerade nicht, wie es mit uns weitergeht. Es tut mir leid, dass ich das so lange offengelassen habe. Ich brauche noch ein paar Tage zum Nachdenken. Am Sonntag melde ich mich bei dir, auch wenn ich dann noch unsicher bin.',
        'Ich möchte den Kontakt beenden' => 'Es tut mir leid, dass ich dir nicht mehr geantwortet habe. Ich möchte unseren Kontakt beenden. Mir war wichtig, dir das noch selbst zu sagen. Ich wünsche dir alles Gute.',
    ];
    require __DIR__ . '/../messages.php';
    ?>
</section>
<section>
    <h2>Nach dem Abschicken</h2>
    <p>Die andere Person kann erleichtert sein, wütend werden oder schweigen. Vielleicht braucht sie Zeit. Wenn sie dir erzählt, wie es für sie war, kannst du erst einmal zuhören. Manchmal ist „Ich wusste gar nicht, dass du so lange auf mich gewartet hast“ schon ein Anfang.</p>
    <p>Und wenn du angekündigt hast, dich am Sonntag zu melden? Ein Eintrag im Kalender kann dir helfen, genau das zu tun.</p>
</section>
