<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Table;

use JDZ\Table\Cell;

/**
 * A header cell (`<th>`): a non-empty value is wrapped in `<strong>`.
 */
class Th extends Cell
{
    public string $tag = 'th';

    /**
     * @param  string  $value  The content, raw HTML; wrapped in `<strong>` unless empty.
     * @return $this
     */
    public function setValue(string $value)
    {
        if ($value !== '') {
            $value = '<strong>' . $value . '</strong>';
        }

        return parent::setValue($value);
    }

    /**
     * @param  int  $width  The column width, in percent.
     * @return $this
     */
    public function setWidth(int $width)
    {
        $this->setStyle('width', $width . '%');
        return $this;
    }
}
