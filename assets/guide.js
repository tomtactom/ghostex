(() => {
    const menu = document.querySelector('.topics');
    const reading = document.querySelector('#lesen');
    const sections = [...reading.querySelectorAll('section')];
    const choices = new Map([...menu.querySelectorAll('a')].map(a => [a.hash, a]));
    const bar = reading.querySelector('.current');
    const follow = reading.querySelector('.follow');
    const next = follow.querySelector('[data-next]');

    function render(hash, move) {
        bar.querySelector('[role="status"]').replaceChildren();
        if (hash === "#oben" || hash === "#inhalt") return;
        const choice = choices.get(hash);
        reading.setAttribute('aria-label', choice?.textContent.trim() || 'Lesebereich');
        const filtered = choice && hash !== '#lesen';
        for (const [key, link] of choices) {
            if (choice && key === hash) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }
        const ids = filtered ? [hash.slice(1), ...choice.dataset.more.split(' ')] : [];
        for (const section of sections) section.hidden = filtered && !ids.includes(section.id);
        bar.hidden = follow.hidden = !filtered;
        if (filtered) {
            bar.querySelector('span').textContent = choice.textContent.trim();
            const suggestion = choices.get('#' + choice.dataset.next);
            next.hidden = !suggestion;
            if (suggestion) {
                next.href = suggestion.hash;
                next.textContent = suggestion.textContent.trim() + ' →';
            }
        }
        if (!move) return;
        const target = choice ? reading : document.getElementById(hash.slice(1));
        if (target) {
            target.focus({preventScroll:true});
            target.scrollIntoView({block:'start'});
        }
    }

    // Keep fragment links usable in a new tab, with Back and without scripts.
    document.querySelector('.guide').addEventListener('click', event => {
        const link = event.target.closest('a[href^="#"]');
        if (!link || event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        if (!choices.has(link.hash) && link.hash !== '#auswahl') return;
        event.preventDefault();
        if (location.hash !== link.hash) history.pushState(null, '', link.hash);
        render(link.hash, true);
    });
    window.addEventListener('hashchange', () => render(location.hash, !!location.hash));
    render(location.hash, choices.has(location.hash));
})();


// Keep the selected boundary when its explanation is collapsed.
// A new choice or an explicit reset changes it. Nothing is persisted.
for (const contact of document.querySelectorAll('.contact')) {
    const examples = contact.parentElement.querySelector('.messages');
    const choices = [...contact.querySelectorAll('details')];
    const reset = document.createElement('button');
    reset.type = 'button';
    reset.className = 'reset-contact';
    reset.textContent = 'Kontaktangabe zurücksetzen';
    contact.append(reset);
    function select(choice) {
        const rest = !!choice?.hasAttribute('data-rest');
        examples.hidden = rest;
        reset.hidden = !rest;
        for (const other of choices) {
            if (other !== choice) other.open = false;
            other.classList.toggle('selected', rest && other === choice);
        }
        for (const el of document.querySelectorAll('[data-outreach]')) el.hidden = rest;
        for (const el of document.querySelectorAll('[data-paused]')) el.hidden = !rest;
    }
    reset.addEventListener('click', () => {
        select(null);
        choices[0].querySelector('summary').focus();
    });
    for (const choice of choices) {
        choice.addEventListener('toggle', () => { if (choice.open) select(choice); });
    }
    select(contact.querySelector('[open]'));
}
