<?php

namespace Kiwi\Contao\DesignerBundle\Util;

use Contao\Model\Collection;
use Kiwi\Contao\DesignerBundle\Models\ColorModel;

class ColorHelper
{
    public static $arrHtmlColors = [
        "aliceblue"            => "#f0f8ff",
        "antiquewhite"         => "#faebd7",
        "aqua"                 => "#00ffff",
        "aquamarine"           => "#7fffd4",
        "azure"                => "#f0ffff",
        "beige"                => "#f5f5dc",
        "bisque"               => "#ffe4c4",
        "black"                => "#000000",
        "blanchedalmond"       => "#ffebcd",
        "blue"                 => "#0000ff",
        "blueviolet"           => "#8a2be2",
        "brown"                => "#a52a2a",
        "burlywood"            => "#deb887",
        "cadetblue"            => "#5f9ea0",
        "chartreuse"           => "#7fff00",
        "chocolate"            => "#d2691e",
        "coral"                => "#ff7f50",
        "cornflowerblue"       => "#6495ed",
        "cornsilk"             => "#fff8dc",
        "crimson"              => "#dc143c",
        "cyan"                 => "#00ffff",
        "darkblue"             => "#00008b",
        "darkcyan"             => "#008b8b",
        "darkgoldenrod"        => "#b8860b",
        "darkgray"             => "#a9a9a9",
        "darkgreen"            => "#006400",
        "darkgrey"             => "#a9a9a9",
        "darkkhaki"            => "#bdb76b",
        "darkmagenta"          => "#8b008b",
        "darkolivegreen"       => "#556b2f",
        "darkorange"           => "#ff8c00",
        "darkorchid"           => "#9932cc",
        "darkred"              => "#8b0000",
        "darksalmon"           => "#e9967a",
        "darkseagreen"         => "#8fbc8f",
        "darkslateblue"        => "#483d8b",
        "darkslategray"        => "#2f4f4f",
        "darkslategrey"        => "#2f4f4f",
        "darkturquoise"        => "#00ced1",
        "darkviolet"           => "#9400d3",
        "deeppink"             => "#ff1493",
        "deepskyblue"          => "#00bfff",
        "dimgray"              => "#696969",
        "dimgrey"              => "#696969",
        "dodgerblue"           => "#1e90ff",
        "firebrick"            => "#b22222",
        "floralwhite"          => "#fffaf0",
        "forestgreen"          => "#228b22",
        "fuchsia"              => "#ff00ff",
        "gainsboro"            => "#dcdcdc",
        "geilesgrau"           => "#363B3E",
        "ghostwhite"           => "#f8f8ff",
        "goldenrod"            => "#daa520",
        "gold"                 => "#ffd700",
        "gray"                 => "#808080",
        "green"                => "#008000",
        "greenyellow"          => "#adff2f",
        "grey"                 => "#808080",
        "honeydew"             => "#f0fff0",
        "hotpink"              => "#ff69b4",
        "indianred"            => "#cd5c5c",
        "indigo"               => "#4b0082",
        "ivory"                => "#fffff0",
        "khaki"                => "#f0e68c",
        "lavenderblush"        => "#fff0f5",
        "lavender"             => "#e6e6fa",
        "lawngreen"            => "#7cfc00",
        "lemonchiffon"         => "#fffacd",
        "lightblue"            => "#add8e6",
        "lightcoral"           => "#f08080",
        "lightcyan"            => "#e0ffff",
        "lightgoldenrodyellow" => "#fafad2",
        "lightgray"            => "#d3d3d3",
        "lightgreen"           => "#90ee90",
        "lightgrey"            => "#d3d3d3",
        "lightpink"            => "#ffb6c1",
        "lightsalmon"          => "#ffa07a",
        "lightseagreen"        => "#20b2aa",
        "lightskyblue"         => "#87cefa",
        "lightslategray"       => "#778899",
        "lightslategrey"       => "#778899",
        "lightsteelblue"       => "#b0c4de",
        "lightyellow"          => "#ffffe0",
        "lime"                 => "#00ff00",
        "limegreen"            => "#32cd32",
        "linen"                => "#faf0e6",
        "magenta"              => "#ff00ff",
        "maroon"               => "#800000",
        "mediumaquamarine"     => "#66cdaa",
        "mediumblue"           => "#0000cd",
        "mediumorchid"         => "#ba55d3",
        "mediumpurple"         => "#9370db",
        "mediumseagreen"       => "#3cb371",
        "mediumslateblue"      => "#7b68ee",
        "mediumspringgreen"    => "#00fa9a",
        "mediumturquoise"      => "#48d1cc",
        "mediumvioletred"      => "#c71585",
        "midnightblue"         => "#191970",
        "mintcream"            => "#f5fffa",
        "mistyrose"            => "#ffe4e1",
        "moccasin"             => "#ffe4b5",
        "navajowhite"          => "#ffdead",
        "navy"                 => "#000080",
        "oldlace"              => "#fdf5e6",
        "olive"                => "#808000",
        "olivedrab"            => "#6b8e23",
        "orange"               => "#ffa500",
        "orangered"            => "#ff4500",
        "orchid"               => "#da70d6",
        "palegoldenrod"        => "#eee8aa",
        "palegreen"            => "#98fb98",
        "paleturquoise"        => "#afeeee",
        "palevioletred"        => "#db7093",
        "papayawhip"           => "#ffefd5",
        "peachpuff"            => "#ffdab9",
        "peru"                 => "#cd853f",
        "pink"                 => "#ffc0cb",
        "plum"                 => "#dda0dd",
        "powderblue"           => "#b0e0e6",
        "purple"               => "#800080",
        "rebeccapurple"        => "#663399",
        "red"                  => "#ff0000",
        "rosybrown"            => "#bc8f8f",
        "royalblue"            => "#4169e1",
        "saddlebrown"          => "#8b4513",
        "salmon"               => "#fa8072",
        "sandybrown"           => "#f4a460",
        "seagreen"             => "#2e8b57",
        "seashell"             => "#fff5ee",
        "sienna"               => "#a0522d",
        "silver"               => "#c0c0c0",
        "skyblue"              => "#87ceeb",
        "slateblue"            => "#6a5acd",
        "slategray"            => "#708090",
        "slategrey"            => "#708090",
        "snow"                 => "#fffafa",
        "springgreen"          => "#00ff7f",
        "steelblue"            => "#4682b4",
        "tan"                  => "#d2b48c",
        "teal"                 => "#008080",
        "thistle"              => "#d8bfd8",
        "tomato"               => "#ff6347",
        "turquoise"            => "#40e0d0",
        "violet"               => "#ee82ee",
        "wheat"                => "#f5deb3",
        "white"                => "#ffffff",
        "whitesmoke"           => "#f5f5f5",
        "yellow"               => "#ffff00",
        "yellowgreen"          => "#9acd32",
    ];

    public static function getCssColorFromValue(string $value): string
    {
        $color = $value;

        if (preg_match('#^[A-Fa-f\d]{3,8}$#', $color)) {
            $color = '#' . $color;
        }

        return $color;
    }

    /**
     * Colour value (hex with 3, 4, 6 or 8 digits, with or without "#", rgb()/rgba() or an HTML colour name) as
     * "#rrggbb" (alpha dropped). Null if the value cannot be read.
     */
    public static function getHex(?string $value): ?string
    {
        if (null === ($rgba = static::getRgba($value))) {
            return null;
        }

        return vsprintf('#%02x%02x%02x', \array_slice($rgba, 0, 3));
    }

    /**
     * Colour value (see getHex()) as [red, green, blue, alpha] with the channels 0-255 and the alpha 0-1.
     * Null if the value cannot be read.
     *
     * @return array{0: int, 1: int, 2: int, 3: float}|null
     */
    private static function getRgba(?string $value): ?array
    {
        $color = strtolower(trim((string) $value));
        $hex = ltrim(static::$arrHtmlColors[$color] ?? $color, '#');

        if (preg_match('/^(?:[a-f\d]{3,4}|[a-f\d]{6}|[a-f\d]{8})$/', $hex)) {
            if (\strlen($hex) <= 4) {
                $hex = implode('', array_map(static fn (string $c): string => $c.$c, str_split($hex)));
            }

            $channels = array_map('hexdec', str_split($hex, 2));

            return [$channels[0], $channels[1], $channels[2], isset($channels[3]) ? $channels[3] / 255 : 1.0];
        }

        // rgb()/rgba() and hsl()/hsla(), comma or space separated, alpha after "," or "/"
        if (!preg_match('/^(rgb|hsl)a?\((.*)\)$/', $color, $matches)) {
            return null;
        }

        $args = preg_split('/\s*[,\/]\s*|\s+/', trim($matches[2]));

        if (\count($args) < 3 || \count($args) > 4) {
            return null;
        }

        $values = [];

        foreach ($args as $i => $arg) {
            // hue in degrees (with or without "deg"), the other values as number or percentage
            $pattern = 0 === $i && 'hsl' === $matches[1] ? '/^(-?\d*\.?\d+)(deg)?$/' : '/^(\d*\.?\d+)(%?)$/';

            if (!preg_match($pattern, $arg, $value)) {
                return null;
            }

            $values[] = [(float) $value[1], '%' === ($value[2] ?? '')];
        }

        $alpha = isset($values[3]) ? min(1.0, $values[3][1] ? $values[3][0] / 100 : $values[3][0]) : 1.0;

        if ('rgb' === $matches[1]) {
            $channels = array_map(
                static fn (array $v): float => min(255, $v[1] ? $v[0] * 2.55 : $v[0]),
                \array_slice($values, 0, 3),
            );
        } else {
            $channels = static::hslToRgb($values[0][0], min(100, $values[1][0]) / 100, min(100, $values[2][0]) / 100);
        }

        return [...array_map(static fn (float $c): int => (int) round($c), $channels), $alpha];
    }

    /**
     * HSL (hue in degrees, saturation and lightness 0-1) as [red, green, blue] 0-255.
     *
     * @return array{0: float, 1: float, 2: float}
     */
    private static function hslToRgb(float $hue, float $saturation, float $lightness): array
    {
        $hue = fmod(fmod($hue, 360) + 360, 360);
        $chroma = (1 - abs(2 * $lightness - 1)) * $saturation;
        $x = $chroma * (1 - abs(fmod($hue / 60, 2) - 1));
        $m = $lightness - $chroma / 2;

        [$r, $g, $b] = match (intdiv((int) $hue, 60)) {
            0 => [$chroma, $x, 0],
            1 => [$x, $chroma, 0],
            2 => [0, $chroma, $x],
            3 => [0, $x, $chroma],
            4 => [$x, 0, $chroma],
            default => [$chroma, 0, $x],
        };

        return [($r + $m) * 255, ($g + $m) * 255, ($b + $m) * 255];
    }

    /**
     * HSL lightness of a colour value (see getHex()) in percent, rounded - the scale of the brightness
     * fields of the colour schemes, which are written as change-color($color, $lightness: …%). Null if
     * the value cannot be read.
     */
    public static function getLightness(?string $value): ?int
    {
        if (null === ($hex = static::getHex($value))) {
            return null;
        }

        $channels = array_map(static fn (string $c): float => hexdec($c) / 255, str_split(substr($hex, 1), 2));

        return (int) round((max($channels) + min($channels)) / 2 * 100);
    }

    /**
     * Opacity of a colour value (see getHex(): the alpha of a hex value with 4 or 8 digits or of rgba()) in
     * percent, rounded - the scale of the opacity fields of the colour schemes, which are written as
     * change-color($color, $alpha: …). 100 without alpha, null if the value cannot be read.
     */
    public static function getOpacity(?string $value): ?int
    {
        if (null === ($rgba = static::getRgba($value))) {
            return null;
        }

        return (int) round($rgba[3] * 100);
    }

    /**
     * Every colour by its id with its hex value, lightness and opacity (see getHex(), getLightness(),
     * getOpacity()), e.g. for the brightness and opacity sliders of the colour schemes.
     *
     * @return array<int, array{0: string, 1: int, 2: int}>
     */
    public static function getColorMap(): array
    {
        $arrMap = [];

        foreach (ColorModel::findAll() ?? [] as $objColor) {
            $strHex = static::getHex($objColor->value);

            if (null !== $strHex) {
                $arrMap[(int) $objColor->id] = [$strHex, static::getLightness($strHex), static::getOpacity($objColor->value)];
            }
        }

        return $arrMap;
    }

    /**
     * @param iterable|ColorModel[] $colorCollection
     * @return string
     */
    public static function generateScssRules(iterable $colorCollection): string
    {
        $strScss = '';
        $strCssVars = [];

        foreach ($colorCollection as $objColor) {
            $color = static::getCssColorFromValue($objColor->value);
            $strScss .= '$' . $objColor->variable . ': ' . $color . ";\n";
            $strCssVars[] = '--color-' . $objColor->variable . ': ' . $color . ";";
        }

        $strScss .= "\n".'$colors: ('."\n";

        foreach ($colorCollection as $objColor) {
            $strScss .= '  "' . $objColor->variable . '": $' . $objColor->variable . ",\n";
        }

        $strCss = implode("\n", $strCssVars);

        $strScss .= ");\n\n:root{\n$strCss\n}";

        return $strScss;
    }
}
