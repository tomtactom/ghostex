// Keine Nachrichtendaten speichern. Nur den jeweils gewählten Text kopieren.
for (const button of document.querySelectorAll('.copy')) {
    const path = button.dataset.path;
    const container = button.parentElement;
    const status = container.querySelector('[role="status"]');
    const quote = container.querySelector('blockquote');
    const text = path ? new URL(path, location.origin).href : quote.textContent.trim();
    if (path) container.hidden = false;
    button.hidden = false;

    button.addEventListener('click', async () => {
        status.textContent = '';
        try {
            await navigator.clipboard.writeText(text);
            status.textContent = path ? 'Link kopiert.' : 'Text kopiert.';
        } catch {
            // Auch ohne Zwischenablage-Zugriff kann der Text ausgewählt werden.
            const field = document.createElement('textarea');
            field.readOnly = true;
            field.value = text;
            field.rows = path ? 2 : 5;
            field.setAttribute('aria-label', path ? 'Seitenlink' : 'Nachricht');
            status.textContent = 'Bitte von Hand kopieren.';
            status.append(field);
            field.focus();
            field.select();
        }
    });
}
