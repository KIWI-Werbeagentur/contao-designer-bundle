// Colours of the palette overridden for a page (ColorOverridesWidget): the colour field (native picker) and
// the hex field of a row stay in sync; the swatch shows the overridden colour, or the inherited/global one
// (data-global, also the placeholder) while the hex field is empty (.is-set marks overridden rows). The
// picker has no alpha: picking keeps an alpha typed into the hex field. Delegated on the document, so it
// also works with Turbo in the back end.
(() => {
    const ROW = '.designer-overrides__row';

    // "#rgb", "#rgba", "#rrggbb", "#rrggbbaa" -> [ "#rrggbb", "aa" | "" ], null if invalid
    const parse = (value) => {
        const hex = value.trim().toLowerCase().replace(/^#/, '');

        if (!/^(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/.test(hex)) {
            return null;
        }

        const long = hex.length <= 4 ? [...hex].map((c) => c + c).join('') : hex;

        return [`#${long.slice(0, 6)}`, long.slice(6)];
    };

    const update = (row) => {
        const text = row.querySelector('.designer-overrides__input');
        const set = '' !== text.value.trim();
        const color = parse(set ? text.value : row.dataset.global);

        row.classList.toggle('is-set', set);
        row.classList.toggle('is-invalid', set && !color);
        row.style.setProperty('--override-color', color ? color[0] + color[1] : 'transparent');

        if (color) {
            row.querySelector('input[type="color"]').value = color[0];
        }
    };

    document.addEventListener('input', (event) => {
        const row = event.target.closest?.(ROW);

        if (!row) {
            return;
        }

        if (event.target.matches('input[type="color"]')) {
            const text = row.querySelector('.designer-overrides__input');
            const alpha = parse(text.value)?.[1] ?? '';

            text.value = event.target.value + alpha;
        }

        update(row);
    });

    const init = () => document.querySelectorAll(ROW).forEach(update);

    document.addEventListener('turbo:load', init);
    document.addEventListener('turbo:render', init);
    document.addEventListener('turbo:frame-load', init);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
