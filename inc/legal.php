<?php
if (!defined('GHOSTEX') || empty($legal)) { http_response_code(404); exit; }
$privacy = $page === 'datenschutz';
$show = static function (array $labels) use ($config): void {
    echo '<dl>';
    foreach ($labels as $key => $label) {
        if (isset($config[$key])) {
            echo '<dt>', gxEscape($label), '</dt><dd>', nl2br(gxEscape($config[$key])), '</dd>';
        }
    }
    echo '</dl>';
};
?>
<article class="reading legal">
    <h1><?= $title ?></h1>
    <?php if ($privacy): ?>
        <p>Du kannst hier lesen, ohne dich anzumelden. Die Texte, die du im Brief, in den Gesprächsnotizen oder in einer Nachricht schreibst, bleiben im Browser. Ghostex sendet sie an keinen Server.</p>
        <h2>Was bleibt auf meinem Gerät?</h2>
        <p>Beim Wechsel zwischen Themen bleibt dein Entwurf im offenen Tab. Ghostex legt keine dauerhafte Kopie an. Beim Neuladen kann dein Text verloren gehen. Auf einem geteilten Gerät kannst du deine Notizen vor dem Schließen löschen.</p>
        <p>Ein Themenlink enthält das ausgewählte Thema. Deine Notizen und Antworten bleiben außen vor. Kopierst du einen Text, landet er in der Zwischenablage. Je nach Geräteeinstellung kann sie sich mit anderen Geräten synchronisieren.</p>
        <p>Ghostex setzt selbst keine Cookies ein und verwendet keine Analyse- oder Werbedienste. Schriften und Bilder kommen von dieser Website. Externe Seiten öffnen sich erst, wenn du ihren Link auswählst.</p>
    <?php else: ?>
        <p>Du hast eine Frage zu Ghostex oder eine Stelle entdeckt, die wir verständlicher formulieren könnten? Für einen Hinweis reicht der Abschnitt, um den es geht. Persönliche Details kannst du für dich behalten.</p>
    <?php endif; ?>
    <h2><?= $privacy ? 'Wer ist für meine Daten verantwortlich?' : 'Wer betreibt Ghostex?' ?></h2>
    <?php if (!$identified): ?>
        <p>Die Angaben zu Betrieb und Kontakt sind noch unvollständig.</p>
    <?php endif; ?>
    <?php $show(['name' => 'Name', 'address' => 'Anschrift']); ?>
    <?php if (isset($config['email'])): ?>
        <p><a href="mailto:<?= gxEscape($config['email']) ?>"><?= gxEscape($config['email']) ?></a></p>
    <?php endif; ?>
    <?php if (!$privacy): ?>
        <?php $show(['contact' => 'Weiterer Kontakt', 'represented_by' => 'Vertreten durch',
            'register' => 'Registereintrag', 'vat' => 'Umsatzsteuer-ID', 'editor' => 'Redaktionell verantwortlich',
            'legal_extra' => 'Weitere Angaben']); ?>
        <p><a href="/datenschutz.php">Was passiert mit meinen Daten?</a></p>
    <?php else: ?>
        <?php $show(['dpo' => 'Kontakt für Datenschutzfragen']); ?>
        <h2>Was passiert beim Aufruf?</h2>
        <p>Damit die Seite bei dir ankommt, erhält der Webserver deine IP-Adresse und die angefragte Adresse. Dein Browser übermittelt dabei auch technische Angaben, etwa den Browsertyp.</p>
        <?php if (!$documented): ?>
            <p>Die Angaben zu Hosting, Kontakt und Datenverarbeitung sind noch unvollständig.</p>
        <?php endif; ?>
        <?php $show(['host' => 'Hosting und Empfänger', 'logs' => 'Protokolle und ihr Zweck',
            'log_retention' => 'Speicherdauer', 'web_basis' => 'Rechtsgrundlage']); ?>
        <h2>Wenn du eine E-Mail schreibst</h2>
        <p>Deine Nachricht ist freiwillig. Um dir zu antworten, verwenden wir deine E-Mail-Adresse, den Inhalt deiner Nachricht und die Angaben, die du uns mitschickst. Namen anderer Menschen kannst du weglassen.</p>
        <?php $show(['mail_provider' => 'E-Mail-Dienst und Empfänger', 'mail_retention' => 'Speicherdauer',
            'mail_basis' => 'Rechtsgrundlage', 'transfers' => 'Verarbeitung außerhalb des Europäischen Wirtschaftsraums',
            'privacy_extra' => 'Weitere Hinweise']); ?>
        <h2>Was kann ich selbst entscheiden?</h2>
        <p>Du kannst nachfragen, welche Daten wir über dich haben, und um eine Kopie bitten. Je nach Situation kannst du sie berichtigen, löschen, ihre Verarbeitung einschränken oder sie übertragen lassen. Eine Einwilligung kannst du jederzeit für die Zukunft widerrufen.</p>
        <p><strong>Dein Widerspruch</strong></p>
        <p>Wenn wir Daten auf Grundlage berechtigter Interessen verarbeiten, kannst du aus Gründen deiner persönlichen Situation jederzeit widersprechen. Schreib uns dazu über den Kontakt oben.</p>
        <p>Du kannst dich auch direkt bei einer Datenschutzaufsicht beschweren, etwa an deinem Wohnort.</p>
        <?php $show(['authority' => 'Kontakt zur Aufsicht', 'updated' => 'Stand']); ?>
    <?php endif; ?>
    <a href="/">Zur Startseite</a>
</article>
