# Ghostex

[Website](https://ghostex.fulgens.de/) · [Änderungen](CHANGELOG.md) · [Mitwirken](CONTRIBUTING.md) · [Sicherheit](SECURITY.md) · [MIT-Lizenz](LICENSE)

„Dienstag wieder Kaffee?“ Eine vertraute Verabredung bleibt plötzlich offen. Ghostex erzählt davon aus beiden Perspektiven und bietet kurze, direkt anwählbare Hilfen für Freundschaften und Dating.

| Einstieg | Themen |
| --- | --- |
| [Ghosting verstehen](https://ghostex.fulgens.de/) | Was unterscheidet eine Pause von einem Kontaktabbruch? |
| [Ich wurde geghostet](https://ghostex.fulgens.de/erleben) | Warten, Selbstzweifel, eigene Grenzen, ein Brief für sich selbst und unerwarteter Kontakt |
| [Ich habe jemanden geghostet](https://ghostex.fulgens.de/rueckzug) | Perspektivwechsel, Verantwortung, persönliche Verabschiedung und Schutz bei Grenzverletzungen |

Wer mag, kann [ein einzelnes Thema teilen](https://ghostex.fulgens.de/rueckzug#perspektive). Der Themenlink enthält die Auswahl. Eigene Entwürfe bleiben im Browser. Ein persönliches Gespräch setzt voraus, dass beide es möchten.

## Lokal ausprobieren

Für den Betrieb reicht ein Webserver mit PHP 8.3 oder neuer im Domain-Stamm. Die Anwendung kommt ohne Datenbank, Paketinstallation, Build und externe Schriftanbieter aus.

```sh
git clone https://github.com/tomtactom/ghostex.git
cd ghostex
php -S 127.0.0.1:8080
```

Öffne [localhost](http://127.0.0.1:8080/). Der PHP-Entwicklungsserver verwendet [die erste Perspektive](http://127.0.0.1:8080/?seite=betroffene) und [die zweite Perspektive](http://127.0.0.1:8080/?seite=kontaktabbruch) mit Query-Parametern. Er liest keine Apache-Regeln und ist nur für lokale Tests gedacht.

## Installation und Betreiberangaben

1. Sichere bei Updates die vorhandene `inc/settings.inc.php` außerhalb des Webroots. Das Release-Paket enthält nur die Vorlage. Ein Deployment mit Löschabgleich kann die lokale Datei entfernen. Nimm sie vom Abgleich aus oder stelle sie bei jedem Deployment wieder bereit.
2. Übertrage die Laufzeitdateien einschließlich der beiden `.htaccess`-Dateien. Aktiviere PHP, HTTPS und auf Apache 2.4 `mod_rewrite` mit passenden Freigaben für die Rewrite- und Zugriffsregeln. Serverfehler gehören ins private Fehlerprotokoll. Schalte Verzeichnisauflistung und öffentliche PHP-Fehlerausgabe aus.
3. Benenne bei der ersten Einrichtung **auf dem Server** `inc/settings.example.inc.php` in `inc/settings.inc.php` um. Bei einem automatischen Git-Deployment kannst du die Vorlage stattdessen unter dem neuen Namen kopieren. Änderungen an der Vorlage später einzeln übernehmen.
4. Bearbeite die Werte im PHP-Array. Nutze UTF-8 ohne BOM. Für eine mehrzeilige Adresse eignet sich beispielsweise `"Musterweg 1\n12345 Musterstadt\nDeutschland"`. Ein Apostroph in einer einfach zitierten Zeichenkette wird mit `\'` geschrieben. Die Ausgabe behandelt alle Angaben als Text. Keine Zugangsdaten eintragen.
5. Prüfe mit `php -l inc/settings.inc.php` die Syntax und öffne beide Seiten über die Fußzeile. Ein Hinweis auf fehlende Angaben kennzeichnet einen unvollständigen Stand. Sein Verschwinden bestätigt die technische Befüllung. Eine fachliche Prüfung der Angaben bleibt davon unabhängig.

| Felder | Was hier hineingehört |
| --- | --- |
| `origin` | Öffentliche HTTPS-Domain ohne Pfad. Bei Domainwechsel auch `robots.txt` und `sitemap.xml` ändern. |
| `name`, `address`, `email` | Vollständige Identität, zustellfähige Anschrift und erreichbare E-Mail-Adresse. Die Vorlage geht von derselben Stelle für Betrieb und Datenschutz aus. |
| `contact`, `represented_by`, `register`, `vat`, `editor`, `legal_extra` | Weitere Angaben je nach Rechtsform, Tätigkeit und redaktioneller Verantwortung. |
| `host`, `logs`, `log_retention`, `web_basis` | Tatsächliche Empfänger, Ort, Protokolldaten, Zwecke, Fristen, Rechtsgrundlage und ggf. Interessen. Angaben mit Hostingvertrag und Servereinstellungen abgleichen. |
| `mail_provider`, `mail_retention`, `mail_basis` | Entsprechende Angaben für die Bearbeitung von E-Mails. |
| `transfers`, `authority`, `updated` | Drittlandverarbeitung einschließlich Garantien oder zutreffende Negativangabe, zuständige Aufsicht mit Kontakt und aktueller Stand. |
| `dpo`, `privacy_extra` | Ggf. Kontakt für Datenschutzbeauftragte und weitere Verarbeitungen. |

Leere optionale Felder bleiben unsichtbar. Bei einem anderen Verantwortlichen, zusätzlichen Diensten, eingebundenen Statistiken, einem CDN oder abweichenden Abläufen passe auch [die Texte](inc/legal.php) an. Prüfe die für den konkreten Betrieb geltenden Angaben anhand von [§ 5 DDG](https://www.gesetze-im-internet.de/ddg/__5.html), [§ 18 MStV](https://www.die-medienanstalten.de/service/rechtsgrundlagen/) und [Art. 12, 13 und 21 DSGVO](https://eur-lex.europa.eu/legal-content/DE/TXT/?uri=CELEX:32016R0679).

## URLs, Datenschutz und Betrieb

- Apache liefert `/erleben` und `/rueckzug` über `index.php` aus. Bei anderen Webservern die beiden Pfade intern auf `/?seite=betroffene` und `/?seite=kontaktabbruch` abbilden und die Servervariable `GHOSTEX_ROUTES=1` für alle Inhaltsseiten setzen. Bei Betrieb mit Query-URLs die Sitemap entsprechend ändern.
- Sperre direkte HTTP-Zugriffe auf `inc/`, `.git/`, Sicherungskopien und Entwicklungsdateien auch auf Servern ohne Apache-Regeln. Überprüfe, dass `/inc/settings.inc.php` HTTP 403 oder 404 ergibt. Die Git-Ausschlussliste allein bietet keinen Zugriffsschutz.
- Die drei Inhaltsseiten haben eigene Titel, Beschreibungen, Canonicals, Open Graph, Social Cards und JSON-LD. Die Sitemap führt die drei Hauptadressen. Impressum und Datenschutz bleiben erreichbar und tragen `noindex`. Eine Referrer-Richtlinie begrenzt die Weitergabe der aufgerufenen URL.
- Ghostex setzt selbst keine Cookies, kein Tracking und keinen persistenten Browserspeicher ein. Wer einen Themenlink weitergibt, teilt damit das ausgewählte Thema. Browserchronik und Zwischenablage können Inhalte behalten. Die Anwendung verschickt keine Nachrichten.
- Ohne JavaScript bleiben Texte, Sprungmarken und aufklappbare Inhalte zugänglich. JavaScript ergänzt Filter, lokale Bearbeitung und Kopieren. Ohne Zugriff auf die Zwischenablage erscheint eine manuelle Auswahl.

## Aufbau und Pflege

| Ort | Inhalt |
| --- | --- |
| `index.php`, `impressum.php`, `datenschutz.php` | Öffentliche PHP-Einstiege |
| `inc/layout.php`, `inc/meta.php`, `inc/config.php`, `inc/legal.php` | Gemeinsames Layout, Metadaten, Konfiguration und Rechtstexte |
| `inc/pages/`, `inc/guide.php` | Texte und Themenzuordnung. Je Perspektive gibt es drei Gruppen mit je drei Einstiegen. Jeder Themenschlüssel entspricht der ID des ersten Abschnitts. Weitere IDs ergänzen ihn. |
| `inc/contact.php`, `inc/messages.php`, `inc/notiz.php` | Entscheidungshilfen und Schreibbereiche |
| `inc/notes.php` | Studien mit DOI, Einordnung der Forschung und Beratung |
| `assets/` | Lokale Schriften, SVGs, Vorschaubild, CSS und JavaScript |

Die Szenen und Gesprächsbeispiele sind erfunden. Viele Studien befassen sich mit Dating und kurzen Chatkontakten. Die Übertragung auf langjährige Freundschaften bleibt begrenzt. Ghostex ist ein Informationsangebot. Die Texte ersetzen keine individuelle Beratung.

## Tests und Release

Für die Prüfungen kommen zusätzlich Git, Bash, Node.js und Python 3 zum Einsatz. Im Projektstamm startet `bash tests/check.sh` die Syntax- und Seitentests. Die Seiten werden in einer temporären Kopie mit fiktiven Angaben geprüft.

Vor einer Veröffentlichung:

- [ ] CI und Links prüfen. Handy, Tastatur, Zurück-Navigation, Themenwechsel, Kontaktgrenzen, Brief und gesperrte Zwischenablage ausprobieren.
- [ ] HTTPS, öffentliche Dateien, Serverkonfiguration, Kontaktwege und Datenschutz am Zielsystem prüfen. Keine echten Betreiberdaten ins Repository aufnehmen.
- [ ] [Änderungen](CHANGELOG.md) mit Version und Datum versehen und den geprüften Commit als `vX.Y.Z` markieren.
- [ ] `bash scripts/package.sh vX.Y.Z` erzeugt aus dem Tag ein ZIP und eine SHA-256-Prüfsumme. Ohne Argument wird HEAD verwendet. Inhalt prüfen und beide Dateien zusammen mit den Versionshinweisen an das GitHub-Release hängen.
- [ ] Beim Update die vorherige Version und die private Konfiguration für einen Rückwechsel aufbewahren.

## Lizenz

Der Projektcode steht unter der [MIT-Lizenz](LICENSE). Für DM Sans, DM Mono und Fraunces gelten die mitgelieferten [Schriftlizenzen](assets/fonts/). Bei Weitergabe die Lizenztexte beibehalten.
