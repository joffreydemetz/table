<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Table;

use JDZ\Table\Attributes;
use JDZ\Table\Th;
use JDZ\Table\Td;

/**
 * An HTML table: a header row and body rows.
 *
 * Cell values are raw HTML, rendered as given: escape text yourself.
 * A value that is not a Th or a Td becomes one; an int or a float is
 * rendered as PHP writes it, null as an empty cell.
 */
class Table
{
    /** @var list<Th> */
    public array $headers = [];

    /** @var list<list<Td>> */
    public array $rows = [];

    /** @var array<string, string> Attribute name => value. */
    protected array $attributes = [];

    protected bool $showHeader = true;

    /**
     * @param  array<Th|string|int|float|null>         $headers  One per column.
     * @param  array<array<Td|string|int|float|null>>  $rows     Each one passed to addRow().
     */
    public function __construct(array $headers, array $rows = [])
    {
        foreach ($headers as $header) {
            if ($header instanceof Th) {
                $this->headers[] = $header;
            } else {
                $this->headers[] = new Th($header ?? '');
            }
        }

        foreach ($rows as $row) {
            $this->addRow($row);
        }
    }

    /**
     * Same as render().
     */
    public function __toString(): string
    {
        return $this->render();
    }

    /**
     * Leaves the `<thead>` out of the output.
     */
    public function hideHeaders(): self
    {
        $this->showHeader = false;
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
     * The table as HTML, one line per row and per cell, ending with a newline.
     */
    public function render(): string
    {
        $html = '';
        $html .= '<table';
        $html .= Attributes::render($this->attributes);
        $html .= '>' . "\n";

        if ($this->showHeader) {
            $html .= ' <thead>' . "\n";
            $html .= '  <tr>' . "\n";
            foreach ($this->headers as $th) {
                $html .= '   ' . (string) $th . "\n";
            }
            $html .= '  </tr>' . "\n";
            $html .= ' </thead>' . "\n";
        }

        $html .= ' <tbody>' . "\n";
        foreach ($this->rows as $row) {
            $html .= '  <tr>' . "\n";
            foreach ($row as $td) {
                $html .= '   ' . (string) $td . "\n";
            }
            $html .= '  </tr>' . "\n";
        }
        $html .= ' </tbody>' . "\n";

        $html .= '</table>' . "\n";

        return $html;
    }

    /**
     * @param  array<Td|string|int|float|null>  $row  One value per cell; a Td with a colspan covers several columns.
     * @return $this
     */
    public function addRow(array $row)
    {
        $cols = [];
        foreach ($row as $value) {
            if ($value instanceof Td) {
                $cols[] = $value;
            } else {
                $cols[] = new Td($value ?? '');
            }
        }

        $this->rows[] = $cols;
        return $this;
    }

    /**
     * @param  int  $colNb  The column index, from 0.
     * @param  int  $width  The width, in percent.
     * @return $this
     *
     * @throws \OutOfRangeException  When the table has no such column.
     */
    public function setColumnWidth(int $colNb, int $width)
    {
        if (!isset($this->headers[$colNb])) {
            throw new \OutOfRangeException(sprintf('No column %d: the table has %d columns.', $colNb, count($this->headers)));
        }

        $this->headers[$colNb]->setWidth($width);
        return $this;
    }
}
