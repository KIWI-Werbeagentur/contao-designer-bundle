<?php

namespace Kiwi\Contao\DesignerBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Routing\ResponseContext\Csp\CspHandler;
use Contao\LayoutModel;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use Kiwi\Contao\DesignerBundle\Util\ColorHelper;

#[AsHook('generatePage')]
class GeneratePageListener
{
    public function __invoke(PageModel $objPage, LayoutModel $objLayout)
    {
        $arrFramework = StringUtil::deserialize($objLayout->framework, true);

        foreach ($arrFramework as $strFile) {
            switch ($strFile) {
                case 'color_styles':
                    //In normales CSS?
                    $GLOBALS['TL_FRAMEWORK_CSS'][] = '/bundles/kiwidesigner/colors.scss';
                    break;
                case 'background_styles':
                    $GLOBALS['TL_FRAMEWORK_CSS'][] = '/bundles/kiwidesigner/background.scss';
                    break;
                default:
                    break;
            }
        }

        $arrFramework = array_filter($arrFramework, function($v) {
            return !in_array($v,['color_styles']);
        });
        // remove styles from array, so files do not get added twice
        $objLayout->framework = serialize($arrFramework);

        $this->addColorOverrides($objPage);
    }

    /**
     * Colours of the palette overridden for the page or a parent page (tl_page.overrideColors, nearest page
     * first): output as CSS variables after the style sheets - --color-* (theme, colour schemes) and
     * --bs-* / --bs-*-rgb (Bootstrap).
     */
    private function addColorOverrides(PageModel $objPage): void
    {
        $arrTrail = array_reverse(array_map('intval', (array) ($objPage->trail ?? [$objPage->id])));
        $arrColors = [];

        foreach ($arrTrail as $intId) {
            $objTrailPage = $intId === (int) $objPage->id ? $objPage : PageModel::findById($intId);

            if ($objTrailPage?->overrideColors) {
                $arrColors += StringUtil::deserialize($objTrailPage->colorOverrides, true);
            }
        }

        $arrVars = [];

        foreach ($arrColors as $strVariable => $strValue) {
            $strVariable = preg_replace('/[^a-z0-9_-]/i', '', (string) $strVariable);

            if ('' === $strVariable || !preg_match('/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', (string) $strValue)) {
                continue;
            }

            $arrVars[] = "--color-$strVariable: $strValue";
            $arrVars[] = "--bs-$strVariable: $strValue";

            if (null !== ($strHex = ColorHelper::getHex($strValue))) {
                $arrVars[] = "--bs-$strVariable-rgb: ".implode(', ', array_map('hexdec', str_split(substr($strHex, 1), 2)));
            }
        }

        if (!$arrVars) {
            return;
        }

        $strCss = ':root{'.implode(';', $arrVars).'}';

        // allow the inline style if a content security policy is active
        $objContainer = System::getContainer();
        $objResponseContext = $objContainer->has('contao.routing.response_context_accessor')
            ? $objContainer->get('contao.routing.response_context_accessor')->getResponseContext()
            : null;

        if ($objResponseContext?->has(CspHandler::class)) {
            $objResponseContext->get(CspHandler::class)->addHash('style-src', $strCss);
        }

        $GLOBALS['TL_HEAD'][] = '<style>'.$strCss.'</style>';
    }
}
