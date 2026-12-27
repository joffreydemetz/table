<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

declare(strict_types=1);

namespace JDZ\Table;

/**
 * An HTML table: a header row and body rows.
 *
 * Cell values are raw HTML, rendered as given: escape text yourself.
 * A header that is not a Th becomes one, a row value that is not a cell becomes a Td
 * (a Th in a row is a row header, 2.0.0); an int or a float is
 * rendered as PHP writes it, null as an empty cell.
 */
class Table
{
    /** @var list<Th> */
    public protected(set) array $headers = [];

    /** @var list<list<Cell>> */
    public protected(set) array $rows = [];

    /** @var array<string, string> Attribute name => value. */
    protected array $attributes = [];

    protected bool $showHeader = true;

    /**
     * @param  array<Th|string|int|float|bool|\Stringable|null>  $headers  One per column.
     * @param  array<array<Cell|string|int|float|bool|\Stringable|null>>  $rows  Each one passed to addRow().
     */
    public function __construct(array $headers, array $rows = [])
    {
        foreach ($headers as $header) {
            if ($header instanceof Th) {
                $this->headers[] = $header;
            } else {
                $this->headers[] = new Th($header);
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
    public function hideHeaders(): static
    {
        $this->showHeader = false;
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
     * @param  array<Cell|string|int|float|bool|\Stringable|null>  $row  One value per cell; a Td with a colspan covers several columns.
     * @return $this
     */
    public function addRow(array $row): static
    {
        $cols = [];
        foreach ($row as $value) {
            if ($value instanceof Cell) {
                $cols[] = $value;
            } else {
                $cols[] = new Td($value);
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
    public function setColumnWidth(int $colNb, int $width): static
    {
        if (!isset($this->headers[$colNb])) {
            throw new \OutOfRangeException(sprintf('No column %d: the table has %d columns.', $colNb, count($this->headers)));
        }

        $this->headers[$colNb]->setWidth($width);
        return $this;
    }
}
