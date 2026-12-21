// Keine Nachrichtendaten speichern. Nur den jeweils gewählten Text kopieren.
for (const button of document.querySelectorAll('.copy')) {
    const path = button.dataset.path;
    const container = button.parentElement;
    const status = container.querySelector('[role="status"]');
    const quote = container.querySelector('blockquote');
    let editor;
    if (quote) {
        const edit = document.createElement('button');
        edit.type = 'button';
        edit.className = 'edit';
        edit.textContent = 'Text anpassen';
        const hint = document.createElement('small');
        hint.textContent = 'Dein Entwurf bleibt in diesem Tab. Beim Neuladen geht er verloren.';
        editor = document.createElement('textarea');
        editor.autocomplete = 'off';
        editor.rows = 7;
        editor.spellcheck = false;
        editor.setAttribute('aria-label', 'Entwurf · ' + container.querySelector('summary').textContent);
        editor.hidden = hint.hidden = true;
        quote.after(editor, hint, edit);
        edit.addEventListener('click', () => {
            const opening = editor.hidden;
            if (!opening && editor.value !== quote.textContent.trim() &&
                !window.confirm('Deine Änderungen verwerfen und zum Beispiel zurückkehren?')) return;
            status.textContent = '';
            editor.value = opening ? quote.textContent.trim() : '';
            editor.hidden = hint.hidden = !opening;
            quote.hidden = opening;
            edit.textContent = opening ? 'Entwurf verwerfen' : 'Text anpassen';
            button.textContent = opening ? 'Entwurf kopieren' : 'Text kopieren';
            button.disabled = false;
            if (opening) editor.focus();
        });
        editor.addEventListener('input', () => {
            status.textContent = '';
            button.disabled = !editor.value.trim();
        });
    }
    if (path) container.hidden = false;
    button.hidden = false;

    button.addEventListener('click', async () => {
        status.textContent = '';
        const topic = button.hasAttribute('data-topic') ?
            document.querySelector('.topics [aria-current]') : null;
        const text = path ? new URL(path + (topic?.hash || ''), location.origin).href :
            (editor.hidden ? quote.textContent.trim() : editor.value);
        try {
            await navigator.clipboard.writeText(text);
            status.textContent = topic ? 'Themenlink kopiert.' : path ? 'Seitenlink kopiert.' : 'Text kopiert.';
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

for (const clear of document.querySelectorAll('.clear-note')) {
    const fields = [...clear.parentElement.querySelectorAll('textarea')];
    const update = () => { clear.hidden = !fields.some(field => field.value); };
    for (const field of fields) field.addEventListener('input', update);
    clear.addEventListener('click', () => {
        if (!window.confirm('Alle Notizen in diesem Abschnitt löschen?')) return;
        for (const field of fields) field.value = '';
        update();
        fields[0].focus();
    });
}
