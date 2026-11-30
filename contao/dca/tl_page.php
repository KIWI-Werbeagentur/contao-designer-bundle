<?php

use Contao\CoreBundle\DataContainer\PaletteManipulator;

// Colours of the palette (tl_color) overridden for a page and its subpages: with "overrideColors" set, a colour
// field with picker per colour appears (ColorOverridesWidget); empty fields keep the colour of the global
// palette. Output as CSS variables (--color-*, --bs-*) by GeneratePageListener; the nearest page up the trail
// that sets a colour wins.
$GLOBALS['TL_DCA']['tl_page']['palettes']['__selector__'][] = 'overrideColors';
$GLOBALS['TL_DCA']['tl_page']['subpalettes']['overrideColors'] = 'colorOverrides';

$GLOBALS['TL_DCA']['tl_page']['fields']['overrideColors'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => ['submitOnChange' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'boolean', 'default' => false],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['colorOverrides'] = [
    'exclude' => true,
    'inputType' => 'designerColorOverrides',
    'eval' => ['tl_class' => 'clr'],
    'sql' => 'blob NULL',
];

$objManipulator = PaletteManipulator::create()
    ->addField('overrideColors', 'layout_legend', PaletteManipulator::POSITION_APPEND);

foreach ($GLOBALS['TL_DCA']['tl_page']['palettes'] as $strPalette => $strFields) {
    if ('__selector__' !== $strPalette && \is_string($strFields) && str_contains($strFields, '{layout_legend')) {
        $objManipulator->applyToPalette($strPalette, 'tl_page');
    }
}
