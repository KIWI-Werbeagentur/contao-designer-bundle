// Colours of the colour schemes with their brightness and opacity (ColorBrightnessWidget), one widget per
// colour: on top the colour as a dropdown, below it the sliders for brightness and opacity, below them the
// resulting colour and a reset button
// - choosing another colour in the dropdown or the reset button moves the sliders to the lightness and
//   opacity of the colour (the reset button is disabled while nothing is adjusted)
// - the swatch shows the colour in the selected brightness and opacity (hue and saturation of the colour,
//   lightness and alpha of the sliders - like change-color() in schemes.scss.twig) on a checkerboard; each
//   track is filled up to the thumb (--value), its value is shown below it
// - a marker on each slider shows the original value of the colour (--initial); while a slider differs
//   from it, it is marked as adjusted (.is-adjusted, see backend.css) - only then a value is stored
//   (ColorSchemeListener::saveColorBrightness())
// data-colors holds [hex, lightness, opacity] by colour id, data-index of a slider its index in there.
// Delegated on the document and initialised on every load, so it also works with Turbo in the back end.
(() => {
    const ROOT = '[data-designer-color]';

    // hue and saturation of a "#rrggbb" colour
    const hueSaturation = (hex) => {
        const [r, g, b] = [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255);
        const max = Math.max(r, g, b);
        const min = Math.min(r, g, b);
        const d = max - min;
        const l = (max + min) / 2;

        if (d === 0) {
            return [0, 0];
        }

        const s = d / (1 - Math.abs(2 * l - 1));
        let h;

        if (max === r) {
            h = ((g - b) / d) % 6;
        } else if (max === g) {
            h = (b - r) / d + 2;
        } else {
            h = (r - g) / d + 4;
        }

        return [(h * 60 + 360) % 360, s * 100];
    };

    const colorOf = (root) => JSON.parse(root.dataset.colors || '{}')[root.querySelector('.designer-color__select select')?.value];

    const sliders = (root) => [...root.querySelectorAll('.designer-color__slider')];

    const update = (root) => {
        const color = colorOf(root);
        const swatch = root.querySelector('.designer-color__swatch');
        const reset = root.querySelector('.designer-color__reset');
        let adjustedAny = false;

        sliders(root).forEach((slider) => {
            const track = slider.closest('.designer-color__track');
            const output = root.querySelector(`output[for="${CSS.escape(slider.id)}"]`);
            const number = output?.querySelector('.designer-color__number');
            const initial = color?.[Number(slider.dataset.index)];
            const adjusted = initial !== undefined && Number(slider.value) !== initial;
            adjustedAny ||= adjusted;

            track.style.setProperty('--value', `${slider.value}%`);
            track.classList.toggle('is-adjusted', adjusted);
            output?.classList.toggle('is-adjusted', adjusted);

            if (initial === undefined) {
                track.style.removeProperty('--initial');
            } else {
                track.style.setProperty('--initial', initial);
            }

            if (number) {
                number.textContent = color ? `${slider.value} %` : '';
            }
        });

        if (reset) {
            reset.disabled = !adjustedAny;
        }

        if (!color) {
            swatch?.style.removeProperty('--swatch-color');

            return;
        }

        const [h, s] = hueSaturation(color[0]);
        const value = (index) => Number(sliders(root).find((slider) => Number(slider.dataset.index) === index)?.value ?? color[index]);

        swatch?.style.setProperty('--swatch-color', `hsl(${h} ${s}% ${value(1)}% / ${value(2)}%)`);
    };

    document.addEventListener('input', (event) => {
        const root = event.target.closest?.(ROOT);

        if (root && event.target.matches('.designer-color__slider')) {
            update(root);
        }
    });

    // sliders back to the values of the colour
    const reset = (root) => {
        const color = colorOf(root);

        if (color) {
            sliders(root).forEach((slider) => {
                slider.value = color[Number(slider.dataset.index)];
            });
        }

        update(root);
    };

    document.addEventListener('change', (event) => {
        const root = event.target.closest?.(ROOT);

        if (root && event.target.matches('.designer-color__select select')) {
            reset(root);
        }
    });

    document.addEventListener('click', (event) => {
        const button = event.target.closest?.('.designer-color__reset');
        const root = button?.closest(ROOT);

        if (root) {
            reset(root);
        }
    });

    const init = () => document.querySelectorAll(ROOT).forEach(update);

    document.addEventListener('turbo:load', init);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
