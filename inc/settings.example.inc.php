<?php
// Auf dem Server als inc/settings.inc.php ablegen. UTF-8 ohne BOM.
// Alle Texte hier sind für die Öffentlichkeit bestimmt. Keine Zugangsdaten.
// Mehrere Zeilen mit "Erste Zeile\nZweite Zeile" oder echten Umbrüchen.
if (!defined('GHOSTEX')) { http_response_code(404); exit; }
return [
    'origin' => 'https://ghostex.fulgens.de', // HTTPS, ohne Pfad
    'name' => '',        // Person oder vollständiger Name inkl. Rechtsform
    'address' => '',     // Straße, Hausnummer, PLZ, Ort, Land
    'email' => '',
    'contact' => '',     // z. B. Telefon oder weiterer direkter Kontakt
    'represented_by' => '',
    'register' => '',    // Register, Gericht, Nummer
    'vat' => '',         // USt-IdNr., keine persönliche Steuernummer
    'editor' => '',      // ggf. Name und Anschrift nach § 18 Abs. 2 MStV
    'legal_extra' => '', // z. B. Aufsicht, Berufsangaben, Wirtschafts-ID
    // Datenschutz: Name, Anschrift und E-Mail oben bezeichnen auch die verantwortliche Stelle.
    'dpo' => '',         // Datenschutzbeauftragte, sofern benannt
    'host' => '',        // Anbieter, Ort der Verarbeitung, weitere Empfänger
    'logs' => '',        // welche Daten im Protokoll stehen, ggf. keine Speicherung
    'log_retention' => '', // konkrete Dauer oder Kriterien
    'web_basis' => '',   // z. B. Art. 6 Abs. 1 lit. f DSGVO inkl. konkretem Interesse
    'mail_provider' => '', // Empfänger und Ort der Verarbeitung
    'mail_retention' => '',
    'mail_basis' => '',  // Rechtsgrundlage inkl. ggf. berechtigtem Interesse
    'transfers' => '',   // ggf. Drittland, Garantien und Bezugsweg, sonst zutreffende Negativangabe
    'authority' => '',   // Name und Kontakt der Datenschutzaufsicht
    'privacy_extra' => '', // zusätzliche Verarbeitung samt Zweck, Grundlage, Empfängern und Frist
    'updated' => '',     // Stand der Datenschutzhinweise
];
