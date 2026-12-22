<?php

declare(strict_types=1);

namespace App\Services\Landing;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Cleans an uploaded SVG so it is safe to serve from the public disk: it drops scripts, event handlers, external references, and
 * anything that can load another file, and keeps only the drawing. A file that is not a plain SVG (not XML, a different root, or a
 * DOCTYPE with entities) gives null.
 */
class SvgSanitizer
{
    /** Elements that can run code or load something else. */
    private const BLOCKED_ELEMENTS = ['script', 'foreignobject', 'iframe', 'object', 'embed', 'audio', 'video', 'animate', 'set', 'animatetransform', 'animatemotion', 'image', 'style'];

    public function sanitize(string $svg): ?string
    {
        if ($svg === '' || stripos($svg, '<!ENTITY') !== false || stripos($svg, '<!DOCTYPE') !== false) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument;
        $loaded = $document->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->documentElement;

        if (! $loaded || ! $root instanceof DOMElement || strtolower($root->localName ?? '') !== 'svg') {
            return null;
        }

        $xpath = new DOMXPath($document);

        foreach ($xpath->query('//*') ?: [] as $element) {
            if ($element instanceof DOMElement && in_array(strtolower($element->localName ?? ''), self::BLOCKED_ELEMENTS, true)) {
                $element->parentNode?->removeChild($element);
            }
        }

        foreach ($xpath->query('//*') ?: [] as $element) {
            if ($element instanceof DOMElement) {
                $this->cleanAttributes($element);
            }
        }

        $clean = $document->saveXML($root);

        return $clean === false ? null : $clean;
    }

    private function cleanAttributes(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes ?? []) as $attribute) {
            $name = strtolower($attribute->nodeName);
            $value = strtolower(trim($attribute->nodeValue ?? ''));

            $unsafe = str_starts_with($name, 'on')
                || (str_ends_with($name, 'href') && ! str_starts_with($value, '#'))
                || str_contains($value, 'javascript:')
                || str_contains($value, 'url(') && ! preg_match('/^url\(\s*[\'"]?#[^)]*\)$/', $value);

            if ($unsafe) {
                $element->removeAttributeNode($attribute);
            }
        }
    }
}
