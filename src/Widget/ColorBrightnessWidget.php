<?php

declare(strict_types=1);

namespace Kiwi\Contao\DesignerBundle\Widget;

use Contao\Input;
use Contao\StringUtil;
use Kiwi\Contao\CmxBundle\Widget\Backend\IconedSelectMenuWidget;
use Kiwi\Contao\DesignerBundle\Util\ColorHelper;

/**
 * Colour of a colour scheme together with its brightness (HSL lightness 0-100 %) and opacity (0-100 %) in one
 * widget: on top the colour as a dropdown with colour icons (cmx iconedSelect, as before), below it the
 * sliders for brightness and opacity, each with a marker at the original value of the colour, below them a
 * swatch with the resulting colour and a button resetting the sliders to the values of the colour. Behaviour
 * in public/backend-brightness.js.
 *
 * The widget belongs to the colour field; brightness and opacity go to the fields "{colour field}Brightness"
 * and "{colour field}Opacity" (posted as such, stored by ColorSchemeListener::saveColorBrightness()).
 * Without a value of their own, the sliders start at the lightness and opacity of the colour and follow it
 * when another colour is chosen; a value equal to the one of the colour is not stored.
 */
class ColorBrightnessWidget extends IconedSelectMenuWidget
{
    /** suffix of the field => [language key, index in ColorHelper::getColorMap()] */
    private const SLIDERS = ['Brightness' => ['brightness', 1], 'Opacity' => ['opacity', 2]];

    /** @var array<string, string> posted brightness and opacity (form with errors) */
    private array $arrSliderInput = [];

    public function validate(): void
    {
        parent::validate();

        foreach (array_keys(self::SLIDERS) as $strSuffix) {
            $strInput = trim((string) Input::post($this->strName.$strSuffix));
            $this->arrSliderInput[$strSuffix] = $strInput;

            if ('' !== $strInput && (!preg_match('/^\d+$/', $strInput) || (int) $strInput > 100)) {
                $this->addError(sprintf($GLOBALS['TL_LANG']['ERR']['natural'] ?? 'Invalid value', $this->strLabel));
            }
        }
    }

    public function generate(): string
    {
        $arrColors = ColorHelper::getColorMap();
        $strColor = (string) $this->varValue;
        $arrRecord = $this->objDca?->getCurrentRecord() ?? [];
        $strSliders = '';

        foreach (self::SLIDERS as $strSuffix => [$strKey, $intIndex]) {
            // posted (form with errors), stored, or the value of the colour
            $strValue = $this->arrSliderInput[$strSuffix] ?? (string) ($arrRecord[$this->strName.$strSuffix] ?? '');

            if ('' === $strValue && isset($arrColors[$strColor])) {
                $strValue = (string) $arrColors[$strColor][$intIndex];
            }

            $strValue = '' === $strValue ? '' : (string) (int) $strValue;
            $strCaption = $GLOBALS['TL_LANG']['tl_color_scheme'][$strKey][0] ?? ucfirst($strKey);

            $strSliders .= sprintf(
                '<span class="designer-color__track">'
                .'<input type="range" name="%s" id="ctrl_%s" class="designer-color__slider" min="0" max="100" step="1" value="%s" data-index="%s" aria-label="%s">'
                .'<span class="designer-color__marker" aria-hidden="true"></span>'
                .'</span>'
                .'<output class="designer-color__value" for="ctrl_%s"><span class="designer-color__caption">%s</span><span class="designer-color__number">%s</span></output>',
                $this->strName.$strSuffix,
                $this->strId.$strSuffix,
                StringUtil::specialchars($strValue),
                $intIndex,
                StringUtil::specialchars(sprintf('%s – %s', $this->strLabel, $strCaption)),
                $this->strId.$strSuffix,
                StringUtil::specialchars($strCaption),
                '' === $strValue ? '' : $strValue.' %',
            );
        }

        return sprintf(
            '<div class="designer-color" data-designer-color data-colors="%s">'
            .'<div class="designer-color__select">%s</div>'
            .'<div class="designer-color__adjust">%s</div>'
            .'<div class="designer-color__result"><span class="designer-color__swatch" aria-hidden="true"></span><button type="button" class="designer-color__reset">%s</button></div>'
            .'</div>',
            StringUtil::specialchars(json_encode($arrColors, JSON_THROW_ON_ERROR)),
            parent::generate(),
            $strSliders,
            StringUtil::specialchars($GLOBALS['TL_LANG']['tl_color_scheme']['resetColor'] ?? 'Reset'),
        );
    }
}
