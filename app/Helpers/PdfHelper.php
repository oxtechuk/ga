<?php

namespace App\Helpers;

class PdfHelper
{
    // Glyph mappings: [Isolated, Final, Initial, Medial]
    private static array $glyphs = [
        'ء' => ["\u{FE80}", "\u{FE80}", "\u{FE80}", "\u{FE80}"],
        'آ' => ["\u{FE81}", "\u{FE82}", "\u{FE81}", "\u{FE82}"],
        'أ' => ["\u{FE83}", "\u{FE84}", "\u{FE83}", "\u{FE84}"],
        'ؤ' => ["\u{FE85}", "\u{FE86}", "\u{FE85}", "\u{FE86}"],
        'إ' => ["\u{FE87}", "\u{FE88}", "\u{FE87}", "\u{FE88}"],
        'ئ' => ["\u{FE89}", "\u{FE8A}", "\u{FE8B}", "\u{FE8C}"],
        'ا' => ["\u{FE8D}", "\u{FE8E}", "\u{FE8D}", "\u{FE8E}"],
        'ب' => ["\u{FE8F}", "\u{FE90}", "\u{FE91}", "\u{FE92}"],
        'ة' => ["\u{FE93}", "\u{FE94}", "\u{FE93}", "\u{FE94}"],
        'ت' => ["\u{FE95}", "\u{FE96}", "\u{FE97}", "\u{FE98}"],
        'ث' => ["\u{FE99}", "\u{FE9A}", "\u{FE9B}", "\u{FE9C}"],
        'ج' => ["\u{FE9D}", "\u{FE9E}", "\u{FE9F}", "\u{FEA0}"],
        'ح' => ["\u{FEA1}", "\u{FEA2}", "\u{FEA3}", "\u{FEA4}"],
        'خ' => ["\u{FEA5}", "\u{FEA6}", "\u{FEA7}", "\u{FEA8}"],
        'د' => ["\u{FEA9}", "\u{FEAA}", "\u{FEA9}", "\u{FEAA}"],
        'ذ' => ["\u{FEAB}", "\u{FEAC}", "\u{FEAB}", "\u{FEAC}"],
        'ر' => ["\u{FEAD}", "\u{FEAE}", "\u{FEAD}", "\u{FEAE}"],
        'ز' => ["\u{FEAF}", "\u{FEB0}", "\u{FEAF}", "\u{FEB0}"],
        'س' => ["\u{FEB1}", "\u{FEB2}", "\u{FEB3}", "\u{FEB4}"],
        'ش' => ["\u{FEB5}", "\u{FEB6}", "\u{FEB7}", "\u{FEB8}"],
        'ص' => ["\u{FEB9}", "\u{FEBA}", "\u{FEBB}", "\u{FEBC}"],
        'ض' => ["\u{FEBD}", "\u{FEBE}", "\u{FEBF}", "\u{FEC0}"],
        'ط' => ["\u{FEC1}", "\u{FEC2}", "\u{FEC3}", "\u{FEC4}"],
        'ظ' => ["\u{FEC5}", "\u{FEC6}", "\u{FEC7}", "\u{FEC8}"],
        'ع' => ["\u{FEC9}", "\u{FECA}", "\u{FECB}", "\u{FECC}"],
        'غ' => ["\u{FECD}", "\u{FECE}", "\u{FECF}", "\u{FED0}"],
        'ف' => ["\u{FED1}", "\u{FED2}", "\u{FED3}", "\u{FED4}"],
        'ق' => ["\u{FED5}", "\u{FED6}", "\u{FED7}", "\u{FED8}"],
        'ك' => ["\u{FED9}", "\u{FEDA}", "\u{FEDB}", "\u{FEDC}"],
        'ل' => ["\u{FEDD}", "\u{FEDE}", "\u{FEDF}", "\u{FEE0}"],
        'م' => ["\u{FEE1}", "\u{FEE2}", "\u{FEE3}", "\u{FEE4}"],
        'ن' => ["\u{FEE5}", "\u{FEE6}", "\u{FEE7}", "\u{FEE8}"],
        'ه' => ["\u{FEE9}", "\u{FEEA}", "\u{FEEB}", "\u{FEEC}"],
        'و' => ["\u{FEED}", "\u{FEEE}", "\u{FEED}", "\u{FEEE}"],
        'ى' => ["\u{FEEF}", "\u{FEF0}", "\u{FEEF}", "\u{FEF0}"],
        'ي' => ["\u{FEF1}", "\u{FEF2}", "\u{FEF3}", "\u{FEF4}"],
        // Additional Extended Arabic
        'پ' => ["\u{FB56}", "\u{FB57}", "\u{FB58}", "\u{FB59}"],
        'چ' => ["\u{FB7A}", "\u{FB7B}", "\u{FB7C}", "\u{FB7D}"],
        'ژ' => ["\u{FB8A}", "\u{FB8B}", "\u{FB8A}", "\u{FB8B}"],
        'گ' => ["\u{FB92}", "\u{FB93}", "\u{FB94}", "\u{FB95}"],
    ];

    // Lam-Alef ligatures: [Isolated, Final]
    private static array $lamAlef = [
        'آ' => ["\u{FEF5}", "\u{FEF6}"],
        'أ' => ["\u{FEF7}", "\u{FEF8}"],
        'إ' => ["\u{FEF9}", "\u{FEFA}"],
        'ا' => ["\u{FEFB}", "\u{FEFC}"],
    ];

    // Characters that do not connect to the following letter (right-joining only)
    private static array $nonConnectingToLeft = [
        'ء', 'آ', 'أ', 'ؤ', 'إ', 'ا', 'د', 'ذ', 'ر', 'ز', 'و', 'ى', 'ة', 'ژ'
    ];

    private static array $bracketMirror = [
        '(' => ')',
        ')' => '(',
        '[' => ']',
        ']' => '[',
        '{' => '}',
        '}' => '{',
        '<' => '>',
        '>' => '<',
        '«' => '»',
        '»' => '«',
    ];

    private static function connectsBefore(string $char): bool
    {
        return isset(self::$glyphs[$char]) && $char !== 'ء';
    }

    private static function connectsAfter(string $char): bool
    {
        return isset(self::$glyphs[$char]) && !in_array($char, self::$nonConnectingToLeft, true);
    }

    public static function shape(string $text): string
    {
        $chars = mb_str_split($text);
        $len = count($chars);
        $output = [];

        for ($i = 0; $i < $len; $i++) {
            $curr = $chars[$i];

            // Handle Lam-Alef ligatures
            if ($curr === 'ل' && $i + 1 < $len && isset(self::$lamAlef[$chars[$i + 1]])) {
                $alef = $chars[$i + 1];
                $prev = $i > 0 ? $chars[$i - 1] : null;
                $connectsBefore = $prev !== null && self::connectsAfter($prev);

                $output[] = $connectsBefore ? self::$lamAlef[$alef][1] : self::$lamAlef[$alef][0];
                $i++;
                continue;
            }

            if (!isset(self::$glyphs[$curr])) {
                $output[] = $curr;
                continue;
            }

            $prev = $i > 0 ? $chars[$i - 1] : null;
            $next = $i + 1 < $len ? $chars[$i + 1] : null;

            $prevConnects = $prev !== null && self::connectsAfter($prev);
            $nextConnects = $next !== null && self::connectsBefore($next);

            if ($prevConnects && $nextConnects) {
                $output[] = self::$glyphs[$curr][3]; // Medial
            } elseif ($prevConnects) {
                $output[] = self::$glyphs[$curr][1]; // Final
            } elseif ($nextConnects) {
                $output[] = self::$glyphs[$curr][2]; // Initial
            } else {
                $output[] = self::$glyphs[$curr][0]; // Isolated
            }
        }

        return implode('', $output);
    }

    /**
     * Reshape and reorder Arabic string for DomPDF LTR engine
     */
    public static function ar(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // If string contains no Arabic characters, return as is
        if (!preg_match('/[\x{0600}-\x{06FF}\x{0750}-\x{077F}]/u', $text)) {
            return $text;
        }

        // Tokenize into Arabic words, English words, numbers, and symbols
        preg_match_all('/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]+|[a-zA-Z0-9\.\,\:\-\/\%\$\@\+\#]+|\s+|[^\s\w]/u', $text, $matches);

        $tokens = $matches[0] ?? [$text];
        $shapedTokens = [];

        foreach ($tokens as $token) {
            if (preg_match('/[\x{0600}-\x{06FF}]/u', $token)) {
                $shaped = self::shape($token);
                $chars = mb_str_split($shaped);
                $shapedTokens[] = implode('', array_reverse($chars));
            } elseif (isset(self::$bracketMirror[$token])) {
                $shapedTokens[] = self::$bracketMirror[$token];
            } else {
                $shapedTokens[] = $token;
            }
        }

        return implode('', array_reverse($shapedTokens));
    }
}
