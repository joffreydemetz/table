<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

declare(strict_types=1);

namespace JDZ\Table;

/**
 * A header cell (`<th>`): a non-empty value is wrapped in `<strong>`.
 */
class Th extends Cell
{
    public protected(set) string $tag = 'th';

    /**
     * @param  string|int|float|bool|\Stringable|null  $value  The content, raw HTML; wrapped in `<strong>` unless empty.
     * @return $this
     */
    public function setValue(string|int|float|bool|\Stringable|null $value): static
    {
        $value = (string) $value;

        if ($value !== '') {
            $value = '<strong>' . $value . '</strong>';
        }

        return parent::setValue($value);
    }

    /**
     * @param  int  $width  The column width, in percent.
     * @return $this
     */
    public function setWidth(int $width): static
    {
        $this->setStyle('width', $width . '%');
        return $this;
    }
}
