<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Table;

use JDZ\Table\Attributes;

/**
 * A table cell: a tag, a value, attributes and inline styles.
 *
 * The value is raw HTML, rendered as given: escape text yourself.
 * Attribute and style values are escaped when rendered.
 */
class Cell
{
    /** The tag name (`td`, `th`). */
    public string $tag = '';

    /** The content, raw HTML. */
    public string $value;

    /** @var array<string, string> Attribute name => value. */
    public array $attributes = [];

    /** @var array<string, string> CSS property => value. */
    public array $styles = [];

    /**
     * @param  string  $value  The content, raw HTML.
     */
    public function __construct(string $value = '')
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
     * @param  string  $value  The content, raw HTML.
     * @return $this
     */
    public function setValue(string $value)
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @param  string  $key    The attribute name; an invalid name is skipped when rendered.
     * @param  mixed   $value  Cast to string, escaped when rendered.
     * @return $this
     */
    public function setAttribute(string $key, mixed $value)
    {
        $this->attributes[$key] = (string) $value;
        return $this;
    }

    /**
     * @param  string  $key    The CSS property.
     * @param  mixed   $value  Cast to string, escaped when rendered.
     * @return $this
     */
    public function setStyle(string $key, mixed $value)
    {
        $this->styles[$key] = (string) $value;
        return $this;
    }
}
