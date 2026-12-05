<?php

namespace App\Support;

final class SjrBriefHtml
{
    private const ALLOWED = [
        'p', 'div', 'br', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'h3', 'blockquote', 'pre',
        'code', 'a', 'span', 'font', 's', 'strike',
    ];

    private const DROP_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'svg',
        'math', 'template', 'noscript', 'form',
        'input', 'button', 'textarea', 'select',
    ];

    public static function clean(string $html): string
    {
        if ($html === '') {
            return '';
        }

        if (!class_exists(\DOMDocument::class)) {
            throw new \RuntimeException(
                'DOMDocument extension is required.'
            );
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = true;

            $source = '<!DOCTYPE html><html><head>'
                . '<meta charset="UTF-8"></head><body>'
                . '<div id="sjr-brief-root">'
                . $html
                . '</div></body></html>';

            $loaded = $dom->loadHTML(
                $source,
                LIBXML_NONET |
                LIBXML_NOERROR |
                LIBXML_NOWARNING |
                LIBXML_COMPACT
            );

            if (!$loaded) {
                return htmlspecialchars(
                    $html,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                );
            }

            $xpath = new \DOMXPath($dom);
            $roots = $xpath->query(
                '//*[@id="sjr-brief-root"]'
            );

            $root = ($roots && $roots->length)
                ? $roots->item(0)
                : null;

            if (!$root instanceof \DOMElement) {
                return '';
            }

            $output = '';

            foreach (iterator_to_array($root->childNodes) as $child) {
                $output .= self::renderNode($child);
            }

            return $output;

        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private static function renderNode(\DOMNode $node): string
    {
        if ($node instanceof \DOMText) {
            return htmlspecialchars(
                $node->nodeValue ?? '',
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
        }

        if (!$node instanceof \DOMElement) {
            return '';
        }

        $tag = strtolower($node->tagName);

        if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
            return '';
        }

        if (!in_array($tag, self::ALLOWED, true)) {
            return self::renderChildren($node);
        }

        if ($tag === 'br') {
            return '<br>';
        }

        $outputTag = $tag;
        $attributes = '';

        if ($tag === 'a') {
            $url = trim($node->getAttribute('href'));

            if (
                strlen($url) <= 2048 &&
                preg_match(
                    '~^https?://[^\s<>"\x00-\x1f]+$~i',
                    $url
                )
            ) {
                $attributes =
                    ' href="' .
                    htmlspecialchars(
                        $url,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    ) .
                    '" target="_blank" rel="noopener noreferrer"';
            } else {
                $outputTag = 'span';
            }
        }

        if ($tag === 'span' || $tag === 'font') {
            $color = self::safeColor($node);
            $outputTag = 'span';

            if ($color !== null) {
                $attributes = ' style="color:' .
                    htmlspecialchars($color, ENT_QUOTES, 'UTF-8') .
                    '"';
            }
        }

        return '<' . $outputTag . $attributes . '>'
            . self::renderChildren($node)
            . '</' . $outputTag . '>';
    }

    private static function renderChildren(\DOMNode $node): string
    {
        $output = '';

        foreach (iterator_to_array($node->childNodes) as $child) {
            $output .= self::renderNode($child);
        }

        return $output;
    }

    private static function safeColor(\DOMElement $node): ?string
    {
        $color = trim($node->getAttribute('color'));
        $style = $node->getAttribute('style');

        if (preg_match(
            '~(?:^|;)\s*color\s*:\s*'
            . '(#[0-9a-f]{3}(?:[0-9a-f]{3})?'
            . '|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))~i',
            $style,
            $match
        )) {
            $color = $match[1];
        }

        if (preg_match('~^#[0-9a-f]{3}(?:[0-9a-f]{3})?$~i', $color)) {
            return strtolower($color);
        }

        if (preg_match(
            '~^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$~i',
            $color,
            $match
        )) {
            $rgb = [
                (int) $match[1],
                (int) $match[2],
                (int) $match[3],
            ];

            if (max($rgb) <= 255) {
                return 'rgb(' . implode(',', $rgb) . ')';
            }
        }

        return null;
    }
}
