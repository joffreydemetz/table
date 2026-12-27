# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5**. Until you move, stay on `^1.1`: 1.1.0 runs on PHP 8.2 to 8.6 without a deprecation and keeps receiving fixes on the `1.1` branch.

Code that builds a `Table`, adds rows and renders it needs no change.

### Requirements

- PHP 8.5 or later.

### Strict types

Every file declares `strict_types=1`. Cell values are typed `string|int|float|bool|\Stringable|null` (`Td::__construct()`, `Th::__construct()`, `setValue()`), rendered with `(string)`, `null` as an empty cell: a table of numbers keeps working.

### Changed

- `setAttribute()` and `setStyle()` take the same types instead of `mixed`: an array or an object without `__toString()` throws a `TypeError`.
- The fluent methods declare `: static` (`setValue()`, `setAttribute()`, `setStyle()`, `Td::setColspan()`, `Th::setWidth()`, `Table::setAttribute()`, `addRow()`, `setColumnWidth()`, `hideHeaders()`). A subclass that overrides one must declare `: static` too, and an override of `setValue()` must take `string|int|float|bool|\Stringable|null`.
- The properties can be read but not written from outside: `Cell::$value`, `$tag`, `$attributes`, `$styles`, `Table::$headers`, `$rows`. Replace `$cell->value = $x` by `$cell->setValue($x)`, `$cell->styles['color'] = $x` by `$cell->setStyle('color', $x)`, `$table->rows[] = $row` by `$table->addRow($row)`. A subclass that redeclares `$tag` can keep `public string $tag`.
- `Cell` is abstract: use `Td` or `Th`, or extend it with a `$tag`.
- A `Th` given to `addRow()` is rendered as a `<th>` of the row, no longer inside a `<td>`.
