<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

declare(strict_types=1);

namespace JDZ\Table;

/**
 * Renders the attributes of a table or a cell.
 *
 * @internal
 */
final class Attributes
{
    /**
     * The attributes and the styles as ` name="value"`, escaped.
     *
     * An attribute whose name is not a valid HTML attribute name is skipped.
     * Values are escaped, an entity already in a value is kept (`&amp;` stays `&amp;`).
     *
     * @param  array<array-key, string>  $attributes  Name => value.
     * @param  array<array-key, string>  $styles      CSS property => value, rendered as a `style` attribute.
     * @return string  Empty when there is nothing to render, else starts with a space.
     */
    public static function render(array $attributes, array $styles = []): string
    {
        $attrs = [];

        foreach ($attributes as $key => $value) {
            if (!self::isValidName((string) $key)) {
                continue;
            }
            $attrs[] = $key . '="' . self::escape($value) . '"';
        }

        if ($styles) {
            $parts = [];
            foreach ($styles as $key => $value) {
                $parts[] = $key . ':' . $value;
            }
            $attrs[] = 'style="' . self::escape(implode(';', $parts)) . '"';
        }

        return $attrs ? ' ' . implode(' ', $attrs) : '';
    }

    private static function isValidName(string $name): bool
    {
        return 1 === preg_match('/\A[^\s"\'>\/=\x00-\x1F\x7F]+\z/', $name);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
    }
}
