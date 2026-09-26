<?php

namespace App\Support;

class RichTextSanitizer
{
    /**
     * Tags that may appear in rich text content managed from the CMS.
     */
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><s><ul><ol><li><h2><h3><h4><blockquote><a><code><pre>';

    /**
     * Tags whose attributes are dropped entirely; only `<a>` keeps curated attributes.
     */
    private const PLAIN_TAGS = 'p|br|strong|b|em|i|u|s|ul|ol|li|h2|h3|h4|blockquote|code|pre';

    /**
     * Elements whose content must be dropped instead of being unescaped as text.
     */
    private const STRIPPED_BLOCKS = '#<(script|style|iframe|object|embed|form|svg|math)\b[^>]*>.*?</\1\s*>#is';

    private const UNSAFE_URL = '#^\s*(javascript|vbscript|data)\s*:#i';

    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $html = preg_replace(self::STRIPPED_BLOCKS, '', $html) ?? $html;
        $html = preg_replace('#</?(script|style|iframe|object|embed|form|svg|math)\b[^>]*>#i', '', $html) ?? $html;
        $html = self::sanitizeLinks($html);
        $html = preg_replace('#<('.self::PLAIN_TAGS.')\b[^>]*>#i', '<$1>', $html) ?? $html;

        return trim(strip_tags($html, self::ALLOWED_TAGS));
    }

    private static function sanitizeLinks(string $html): string
    {
        return preg_replace_callback('#<a\b([^>]*)>#i', function (array $matches): string {
            $attributes = self::safeLinkAttributes($matches[1]);

            if ($attributes === []) {
                return '<a>';
            }

            $rendered = collect($attributes)
                ->map(fn (string $value, string $name): string => $name.'="'.htmlspecialchars($value, ENT_QUOTES).'"')
                ->implode(' ');

            return '<a '.$rendered.'>';
        }, $html) ?? $html;
    }

    /**
     * @return array<string, string>
     */
    private static function safeLinkAttributes(string $raw): array
    {
        $attributes = [];

        $url = self::attributeValue($raw, 'href');

        if ($url !== null && $url !== '' && preg_match(self::UNSAFE_URL, $url) !== 1) {
            $attributes['href'] = $url;
        }

        $title = self::attributeValue($raw, 'title');

        if ($title !== null && $title !== '') {
            $attributes['title'] = $title;
        }

        $target = self::attributeValue($raw, 'target');

        if ($target !== null && in_array(strtolower($target), ['_blank', '_self'], true)) {
            $attributes['target'] = $target;
            $attributes['rel'] = 'noopener noreferrer';
        }

        return $attributes;
    }

    private static function attributeValue(string $raw, string $attribute): ?string
    {
        $pattern = '#\b'.preg_quote($attribute, '#').'\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))#i';

        if (preg_match($pattern, $raw, $matches) !== 1) {
            return null;
        }

        foreach ([1, 2, 3] as $group) {
            if (($matches[$group] ?? '') !== '') {
                return trim($matches[$group]);
            }
        }

        return null;
    }
}
