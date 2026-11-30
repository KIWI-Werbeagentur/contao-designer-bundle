<?php

declare(strict_types=1);

namespace Kiwi\Contao\DesignerBundle\Widget;

use Contao\PageModel;
use Contao\StringUtil;
use Contao\Widget;
use Kiwi\Contao\DesignerBundle\Models\ColorModel;
use Kiwi\Contao\DesignerBundle\Util\ColorHelper;

/**
 * Colours of the palette (tl_color) overridden for a page: one row per colour with a colour field (picker)
 * and the hex value; empty keeps the colour inherited from the parent pages or else the one of the global
 * palette (shown as placeholder and in the swatch).
 * Stored as [variable => "#hex"] of the overridden colours only; hex with 3, 4, 6 or 8 digits (with alpha).
 * Behaviour in public/backend-color-overrides.js.
 */
class ColorOverridesWidget extends Widget
{
    protected $blnSubmitInput = true;

    protected $strTemplate = 'be_widget';

    protected function validator($varInput)
    {
        $arrValues = [];

        foreach (\is_array($varInput) ? $varInput : [] as $strVariable => $strValue) {
            // Contao encodes "#" in the input (&#35;)
            $strValue = strtolower(trim(StringUtil::decodeEntities((string) $strValue)));

            if ('' === $strValue) {
                continue;
            }

            $strValue = '#'.ltrim($strValue, '#');

            if (!preg_match('/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/', $strValue)) {
                $this->addError(sprintf($GLOBALS['TL_LANG']['tl_page']['colorOverridesInvalid'] ?? 'Invalid colour: %s', $strValue));
            }

            $arrValues[(string) $strVariable] = $strValue;
        }

        return $arrValues ? serialize($arrValues) : null;
    }

    public function generate(): string
    {
        $arrValues = \is_array($this->varValue) ? $this->varValue : StringUtil::deserialize($this->varValue, true);
        $arrInherited = $this->getInherited();
        $strRows = '';

        foreach (ColorModel::findAll(['order' => 'id']) ?? [] as $objColor) {
            $strVariable = (string) $objColor->variable;
            $strGlobal = $arrInherited[(string) $objColor->variable] ?? ColorHelper::getCssColorFromValue($objColor->value);
            $strValue = (string) ($arrValues[$strVariable] ?? '');
            $strId = $this->strId.'_'.preg_replace('/[^a-z0-9_-]/i', '', $strVariable);

            $strRows .= sprintf(
                '<div class="designer-overrides__row%s" data-global="%s" style="--override-color:%s">'
                .'<span class="designer-overrides__swatch"><input type="color" value="%s" tabindex="-1" aria-hidden="true"></span>'
                .'<label class="designer-overrides__label" for="%s">%s [%s]</label>'
                .'<input type="text" class="tl_text designer-overrides__input" name="%s[%s]" id="%s" value="%s" placeholder="%s" maxlength="9" autocomplete="off" spellcheck="false">'
                .'</div>',
                '' !== $strValue ? ' is-set' : '',
                StringUtil::specialchars($strGlobal),
                StringUtil::specialchars('' !== $strValue ? $strValue : $strGlobal),
                StringUtil::specialchars(ColorHelper::getHex('' !== $strValue ? $strValue : $strGlobal) ?? '#000000'),
                $strId,
                StringUtil::specialchars((string) $objColor->title),
                StringUtil::specialchars($strVariable),
                $this->strName,
                StringUtil::specialchars($strVariable),
                $strId,
                StringUtil::specialchars($strValue),
                StringUtil::specialchars($strGlobal),
            );
        }

        return '<div class="designer-overrides" data-designer-overrides>'.$strRows.'</div>';
    }

    /**
     * Colours overridden by the parent pages, the nearest page first (the same as in the front end).
     *
     * @return array<string, string>
     */
    private function getInherited(): array
    {
        $intPid = (int) ($this->objDca?->getCurrentRecord()['pid'] ?? 0);
        $arrInherited = [];

        foreach ($intPid ? (PageModel::findParentsById($intPid) ?? []) : [] as $objParent) {
            if ($objParent->overrideColors) {
                $arrInherited += StringUtil::deserialize($objParent->colorOverrides, true);
            }
        }

        return $arrInherited;
    }
}
