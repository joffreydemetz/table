# Changelog

## 1.1.0 — 2026-12-20

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 2.0.0 changes.

- Attribute and style values are escaped when rendered (`"` became the end of the attribute); an entity already in a value is kept. Output is the same for values without `"`, `'`, `<`, `>` or a bare `&`.
- An attribute with an invalid name (a space, a quote, `=`, `>`, `/`) is skipped.
- `Table`: a `null` header or cell is an empty cell (it was a `TypeError`).
- `Table::setColumnWidth()` on a column the table does not have throws an `\OutOfRangeException` naming it (it was an `Error` on `null`).
- `Th`: a `'0'` header is bold like any other non-empty value.
- Docblocks on every class and method; the license header in every file.
- composer.json: description and keywords. README: values and escaping, column widths, table attributes and hidden header, the `<th>` output, the example; the changelog moved to this file. PHPUnit fails on a deprecation.

## 1.0.3 — 2026-10-10

- `Th` renders a `<th>` (it rendered a `<td>`).

## 1.0.2 — 2026-04-10

- PHPUnit 11.

## 1.0.1 — 2026-01-08

- `Table::hideHeaders()` and `Table::setAttribute()`.

## 1.0.0 — 2026-01-06

- First release.
