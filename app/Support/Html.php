<?php

namespace App\Support;

class Html
{
    /**
     * Turns <h1> tags inside editor content into <h2>, so the page title stays the only H1.
     * The "was-h1" class lets a stylesheet keep the look of the original heading.
     */
    public static function demoteH1(?string $html): string
    {
        $html = preg_replace_callback('/<h1(?=[\s\/>])([^>]*)>/i', function ($match) {
            $attributes = preg_replace('/(?<![-\w])class\s*=\s*(["\'])/i', 'class=$1was-h1 ', $match[1], 1, $found);

            return '<h2' . ($found ? $attributes : ' class="was-h1"' . $attributes) . '>';
        }, (string) $html);

        return preg_replace('/<\/h1\s*>/i', '</h2>', $html);
    }

    /**
     * True when rich-text HTML has no visible text.
     *
     * Editors save an "empty" paragraph as "<p>&nbsp;</p>". trim(strip_tags()) does not treat
     * that as empty (the &nbsp; entity survives), so sections built from empty fields were still
     * rendered, leaving large blank areas on the page.
     */
    public static function isBlank(?string $html): bool
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text)) === '';
    }
}
