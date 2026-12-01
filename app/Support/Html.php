<?php

namespace App\Support;

class Html
{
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
