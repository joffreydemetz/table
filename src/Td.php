<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Table;

use JDZ\Table\Cell;

/**
 * A body cell (`<td>`).
 */
class Td extends Cell
{
    public string $tag = 'td';

    /**
     * @param  string  $value    The content, raw HTML.
     * @param  int     $colspan  The number of columns it spans; 0 for no `colspan` attribute.
     */
    public function __construct(string $value = '', int $colspan = 0)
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
    public function setColspan(int $colspan)
    {
        $this->setAttribute('colspan', $colspan);
        return $this;
    }
}
