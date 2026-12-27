<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

declare(strict_types=1);

namespace JDZ\Table;

/**
 * A table cell: a tag, a value, attributes and inline styles.
 *
 * The value is raw HTML, rendered as given: escape text yourself. An int or a float
 * is rendered as PHP writes it, null as an empty cell (2.0.0).
 * Attribute and style values are escaped when rendered.
 */
abstract class Cell
{
    /** The tag name (`td`, `th`). */
    public protected(set) string $tag = '';

    /** The content, raw HTML. */
    public protected(set) string $value;

    /** @var array<string, string> Attribute name => value. */
    public protected(set) array $attributes = [];

    /** @var array<string, string> CSS property => value. */
    public protected(set) array $styles = [];

    /**
     * @param  string|int|float|bool|\Stringable|null  $value  The content, raw HTML.
     */
    public function __construct(string|int|float|bool|\Stringable|null $value = '')
    {
        $this->setValue($value);
    }

    /**
     * Same as render().
     */
    public function __toString(): string
    {
        return $this->render();
    }

    /**
     * The cell as HTML, on one line.
     */
    public function render(): string
    {
        $html = '<' . $this->tag;
        $html .= Attributes::render($this->attributes, $this->styles);
        $html .= '>' . $this->value . '</' . $this->tag . '>';

        return $html;
    }

    /**
     * @param  string|int|float|bool|\Stringable|null  $value  The content, raw HTML.
     * @return $this
     */
    public function setValue(string|int|float|bool|\Stringable|null $value): static
    {
        $this->value = (string) $value;
        return $this;
    }

    /**
     * @param  string  $key    The attribute name; an invalid name is skipped when rendered.
     * @param  string|int|float|bool|\Stringable|null  $value  Cast to string, escaped when rendered.
     * @return $this
     */
    public function setAttribute(string $key, string|int|float|bool|\Stringable|null $value): static
    {
        $this->attributes[$key] = (string) $value;
        return $this;
    }

    /**
     * @param  string  $key    The CSS property.
     * @param  string|int|float|bool|\Stringable|null  $value  Cast to string, escaped when rendered.
     * @return $this
     */
    public function setStyle(string $key, string|int|float|bool|\Stringable|null $value): static
    {
        $this->styles[$key] = (string) $value;
        return $this;
    }
}
