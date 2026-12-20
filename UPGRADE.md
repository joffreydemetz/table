# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5**. Until you move, stay on `^1.1`: 1.1.0 runs on PHP 8.2 to 8.6 without a deprecation and keeps receiving fixes on the `1.1` branch.

### Requirements

- PHP 8.5 or later.

### Strict types

Every file declares `strict_types=1`. Cell values are typed `string|int|float|null` (`Cell::__construct()`, `Cell::setValue()`, `Td::__construct()`, `Th::setValue()`), rendered with `(string)`, `null` as an empty cell: a table of numbers keeps working.

### Changed

- The fluent methods declare `: static` (`Cell::setValue()`, `setAttribute()`, `setStyle()`, `Td::setColspan()`, `Th::setValue()`, `Th::setWidth()`, `Table::setAttribute()`, `addRow()`, `setColumnWidth()`, `hideHeaders()`). A subclass that overrides one must declare `: static` too, and an override of `setValue()` must take `string|int|float|null`.
