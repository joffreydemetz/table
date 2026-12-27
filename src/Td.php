<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

declare(strict_types=1);

namespace JDZ\Table;

/**
 * A body cell (`<td>`).
 */
class Td extends Cell
{
    public protected(set) string $tag = 'td';

    /**
     * @param  string|int|float|bool|\Stringable|null  $value  The content, raw HTML.
     * @param  int  $colspan  The number of columns it spans; 0 for no `colspan` attribute.
     */
    public function __construct(string|int|float|bool|\Stringable|null $value = '', int $colspan = 0)
    {
        parent::__construct($value);

        if ($colspan) {
            $this->setAttribute('colspan', $colspan);
        }
    }

    /**
     * @param  int  $colspan  The number of columns it spans.
     * @return $this
     */
    public function setColspan(int $colspan): static
    {
        $this->setAttribute('colspan', $colspan);
        return $this;
    }
}
