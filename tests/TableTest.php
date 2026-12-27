<?php

declare(strict_types=1);

namespace JDZ\Table\Tests;

use JDZ\Table\Table;
use JDZ\Table\Th;
use JDZ\Table\Td;
use PHPUnit\Framework\TestCase;

class TableTest extends TestCase
{
    public function testConstructorWithStringHeaders(): void
    {
        $table = new Table(['Name', 'Age', 'City']);

        $this->assertCount(3, $table->headers);
        $this->assertInstanceOf(Th::class, $table->headers[0]);
        $this->assertInstanceOf(Th::class, $table->headers[1]);
        $this->assertInstanceOf(Th::class, $table->headers[2]);
    }

    public function testConstructorWithThObjects(): void
    {
        $th1 = new Th('Name');
        $th2 = new Th('Age');

        $table = new Table([$th1, $th2]);

        $this->assertCount(2, $table->headers);
        $this->assertSame($th1, $table->headers[0]);
        $this->assertSame($th2, $table->headers[1]);
    }

    public function testConstructorWithMixedHeaders(): void
    {
        $th = new Th('Name');
        $table = new Table([$th, 'Age', 'City']);

        $this->assertCount(3, $table->headers);
        $this->assertSame($th, $table->headers[0]);
        $this->assertInstanceOf(Th::class, $table->headers[1]);
        $this->assertInstanceOf(Th::class, $table->headers[2]);
    }

    public function testAddRowWithStrings(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->addRow(['John', '30']);

        $this->assertCount(1, $table->rows);
        $this->assertCount(2, $table->rows[0]);
        $this->assertInstanceOf(Td::class, $table->rows[0][0]);
        $this->assertInstanceOf(Td::class, $table->rows[0][1]);
    }

    public function testAddRowWithTdObjects(): void
    {
        $table = new Table(['Name', 'Age']);
        $td1 = new Td('John');
        $td2 = new Td('30');

        $table->addRow([$td1, $td2]);

        $this->assertCount(1, $table->rows);
        $this->assertSame($td1, $table->rows[0][0]);
        $this->assertSame($td2, $table->rows[0][1]);
    }

    public function testAddRowWithMixedValues(): void
    {
        $table = new Table(['Name', 'Age']);
        $td = new Td('John');

        $table->addRow([$td, '30']);

        $this->assertCount(1, $table->rows);
        $this->assertSame($td, $table->rows[0][0]);
        $this->assertInstanceOf(Td::class, $table->rows[0][1]);
    }

    public function testAddMultipleRows(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->addRow(['John', '30'])
            ->addRow(['Jane', '25'])
            ->addRow(['Bob', '35']);

        $this->assertCount(3, $table->rows);
    }

    public function testSetColumnWidth(): void
    {
        $table = new Table(['Name', 'Age', 'City']);
        $table->setColumnWidth(0, 50);

        // The width should be set on the first header
        $this->assertEquals(['width' => '50%'], $table->headers[0]->styles);
    }

    public function testSetMultipleColumnWidths(): void
    {
        $table = new Table(['Name', 'Age', 'City']);
        $table->setColumnWidth(0, 40)
            ->setColumnWidth(1, 30)
            ->setColumnWidth(2, 30);

        $this->assertEquals(['width' => '40%'], $table->headers[0]->styles);
        $this->assertEquals(['width' => '30%'], $table->headers[1]->styles);
        $this->assertEquals(['width' => '30%'], $table->headers[2]->styles);
    }

    public function testRenderEmptyTable(): void
    {
        $table = new Table(['Name', 'Age']);
        $html = $table->render();

        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('</table>', $html);
        $this->assertStringContainsString('<thead>', $html);
        $this->assertStringContainsString('</thead>', $html);
        $this->assertStringContainsString('<tbody>', $html);
        $this->assertStringContainsString('</tbody>', $html);
        $this->assertStringContainsString('<strong>Name</strong>', $html);
        $this->assertStringContainsString('<strong>Age</strong>', $html);
    }

    public function testRenderTableWithRows(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->addRow(['John', '30'])
            ->addRow(['Jane', '25']);

        $html = $table->render();

        $this->assertStringContainsString('John', $html);
        $this->assertStringContainsString('30', $html);
        $this->assertStringContainsString('Jane', $html);
        $this->assertStringContainsString('25', $html);
    }

    public function testRenderTableStructure(): void
    {
        $table = new Table(['Header']);
        $table->addRow(['Data']);

        $html = $table->render();

        // Check structure order
        $this->assertMatchesRegularExpression('/<table>.*<thead>.*<tbody>.*<\/table>/s', $html);
        $this->assertMatchesRegularExpression('/<thead>.*<tr>.*<\/tr>.*<\/thead>/s', $html);
        $this->assertMatchesRegularExpression('/<tbody>.*<tr>.*<\/tr>.*<\/tbody>/s', $html);
    }

    public function testRenderTableWithMultipleRows(): void
    {
        $table = new Table(['Col1', 'Col2']);
        $table->addRow(['A', 'B'])
            ->addRow(['C', 'D'])
            ->addRow(['E', 'F']);

        $html = $table->render();

        // Count TR elements in tbody (should be 3)
        $tbodySection = preg_match('/<tbody>(.*?)<\/tbody>/s', $html, $matches);
        $this->assertEquals(1, $tbodySection);
        $trCount = substr_count($matches[1], '<tr>');
        $this->assertEquals(3, $trCount);
    }

    public function testRenderTableWithColumnWidths(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->setColumnWidth(0, 70)
            ->setColumnWidth(1, 30);

        $html = $table->render();

        $this->assertStringContainsString('style="width:70%"', $html);
        $this->assertStringContainsString('style="width:30%"', $html);
    }

    public function testRenderTableWithStyledCells(): void
    {
        $table = new Table(['Name']);

        $td = new Td('John');
        $td->setAttribute('class', 'highlight');

        $table->addRow([$td]);

        $html = $table->render();
        $this->assertStringContainsString('class="highlight"', $html);
    }

    public function testToString(): void
    {
        $table = new Table(['Header']);
        $table->addRow(['Data']);

        $this->assertEquals($table->render(), (string) $table);
    }

    public function testComplexTableScenario(): void
    {
        $table = new Table(['Name', 'Age', 'City']);
        $table->setColumnWidth(0, 40)
            ->setColumnWidth(1, 20)
            ->setColumnWidth(2, 40);

        $table->addRow(['John Doe', '30', 'New York'])
            ->addRow(['Jane Smith', '25', 'Los Angeles'])
            ->addRow(['Bob Johnson', '35', 'Chicago']);

        $html = $table->render();

        // Verify all headers
        $this->assertStringContainsString('<strong>Name</strong>', $html);
        $this->assertStringContainsString('<strong>Age</strong>', $html);
        $this->assertStringContainsString('<strong>City</strong>', $html);

        // Verify all data
        $this->assertStringContainsString('John Doe', $html);
        $this->assertStringContainsString('30', $html);
        $this->assertStringContainsString('New York', $html);
        $this->assertStringContainsString('Jane Smith', $html);
        $this->assertStringContainsString('25', $html);
        $this->assertStringContainsString('Los Angeles', $html);
        $this->assertStringContainsString('Bob Johnson', $html);
        $this->assertStringContainsString('35', $html);
        $this->assertStringContainsString('Chicago', $html);

        // Verify widths
        $this->assertStringContainsString('width:40%', $html);
        $this->assertStringContainsString('width:20%', $html);
    }

    public function testRenderTableWithColspan(): void
    {
        $table = new Table(['Col1', 'Col2', 'Col3']);

        $td = new Td('Spanning', 2);
        $table->addRow([$td, 'Normal']);

        $html = $table->render();

        $this->assertStringContainsString('colspan="2"', $html);
        $this->assertStringContainsString('Spanning', $html);
    }

    public function testFluentInterface(): void
    {
        $result = (new Table(['Name', 'Age']))
            ->setColumnWidth(0, 70)
            ->setColumnWidth(1, 30)
            ->addRow(['John', '30'])
            ->addRow(['Jane', '25']);

        $this->assertInstanceOf(Table::class, $result);
        $this->assertCount(2, $result->rows);
    }

    public function testHideHeaders(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->addRow(['John', '30']);
        $table->hideHeaders();

        $html = $table->render();

        $this->assertStringNotContainsString('<thead>', $html);
        $this->assertStringNotContainsString('</thead>', $html);
        $this->assertStringNotContainsString('<strong>Name</strong>', $html);
        $this->assertStringNotContainsString('<strong>Age</strong>', $html);
        $this->assertStringContainsString('<tbody>', $html);
        $this->assertStringContainsString('John', $html);
        $this->assertStringContainsString('30', $html);
    }

    public function testHideHeadersInFluentInterface(): void
    {
        $table = (new Table(['Name', 'Age']))
            ->hideHeaders()
            ->addRow(['John', '30'])
            ->addRow(['Jane', '25']);

        $html = $table->render();

        $this->assertStringNotContainsString('<thead>', $html);
        $this->assertStringContainsString('John', $html);
        $this->assertStringContainsString('Jane', $html);
    }

    public function testSetSingleAttribute(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->setAttribute('id', 'my-table');

        $html = $table->render();

        $this->assertStringContainsString('<table id="my-table">', $html);
    }

    public function testSetMultipleAttributes(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->setAttribute('id', 'my-table')
            ->setAttribute('class', 'table-striped')
            ->setAttribute('data-test', 'value');

        $html = $table->render();

        $this->assertStringContainsString('id="my-table"', $html);
        $this->assertStringContainsString('class="table-striped"', $html);
        $this->assertStringContainsString('data-test="value"', $html);
    }

    public function testSetAttributeWithNumericValue(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->setAttribute('data-index', 123);

        $html = $table->render();

        $this->assertStringContainsString('data-index="123"', $html);
    }

    public function testTableWithoutAttributes(): void
    {
        $table = new Table(['Name', 'Age']);
        $html = $table->render();

        // Table tag should not have extra space after 'table' if no attributes
        $this->assertStringContainsString('<table>', $html);
    }

    public function testCompleteTableWithAttributesAndHiddenHeaders(): void
    {
        $table = new Table(['Name', 'Age', 'City']);
        $table->setAttribute('id', 'users-table')
            ->setAttribute('class', 'table table-bordered')
            ->hideHeaders()
            ->addRow(['John', '30', 'NYC'])
            ->addRow(['Jane', '25', 'LA']);

        $html = $table->render();

        // Check attributes are present
        $this->assertStringContainsString('id="users-table"', $html);
        $this->assertStringContainsString('class="table table-bordered"', $html);

        // Check headers are hidden
        $this->assertStringNotContainsString('<thead>', $html);

        // Check data is present
        $this->assertStringContainsString('John', $html);
        $this->assertStringContainsString('Jane', $html);
        $this->assertStringContainsString('NYC', $html);
        $this->assertStringContainsString('LA', $html);
    }

    public function testAttributeEscaping(): void
    {
        $table = new Table(['Name']);
        $table->setAttribute('data-value', 'test"quote');

        $html = $table->render();

        $this->assertStringContainsString('data-value="test&quot;quote"', $html);
    }

    public function testMultipleAttributesInOrder(): void
    {
        $table = new Table(['Col']);
        $table->setAttribute('id', 'first')
            ->setAttribute('class', 'second')
            ->setAttribute('style', 'third');

        $html = $table->render();

        $pattern = '/<table\s+id="first"\s+class="second"\s+style="third">/';
        $this->assertMatchesRegularExpression($pattern, $html);
    }

    public function testTableAttributeValuesAreEscaped(): void
    {
        $table = new Table(['A']);
        $table->hideHeaders()->setAttribute('summary', 'a "b"');

        $this->assertStringStartsWith('<table summary="a &quot;b&quot;">' . "\n", $table->render());
    }

    public function testAnInvalidTableAttributeNameIsSkipped(): void
    {
        $table = new Table(['A']);
        $table->hideHeaders()->setAttribute('a b', 'c');

        $this->assertStringStartsWith('<table>' . "\n", $table->render());
    }

    public function testANullCellIsAnEmptyCell(): void
    {
        $table = new Table(['A', null]);
        $table->addRow(['x', null]);

        $html = $table->render();
        $this->assertStringContainsString('   <th></th>' . "\n", $html);
        $this->assertStringContainsString('   <td>x</td>' . "\n" . '   <td></td>' . "\n", $html);
    }

    public function testNumbersAreRenderedAsBefore(): void
    {
        $table = new Table([1, 2]);
        $table->addRow([0, 2.5]);

        $html = $table->render();
        $this->assertStringContainsString('<th><strong>1</strong></th>', $html);
        $this->assertStringContainsString('<td>0</td>', $html);
        $this->assertStringContainsString('<td>2.5</td>', $html);
    }

    public function testSetColumnWidthOnAMissingColumnIsAnError(): void
    {
        $table = new Table(['A', 'B']);

        $this->expectException(\OutOfRangeException::class);
        $this->expectExceptionMessage('No column 2: the table has 2 columns.');
        $table->setColumnWidth(2, 10);
    }

    public function testAFullTableRendersAsBefore(): void
    {
        $table = new Table(['Name', 'Age']);
        $table->setAttribute('class', 't')->setColumnWidth(0, 60);
        $td = new Td('Total', 2);
        $td->setStyle('text-align', 'right');
        $table->addRow(['Jane', '25'])->addRow([$td]);

        $expected = '<table class="t">' . "\n"
            . ' <thead>' . "\n"
            . '  <tr>' . "\n"
            . '   <th style="width:60%"><strong>Name</strong></th>' . "\n"
            . '   <th><strong>Age</strong></th>' . "\n"
            . '  </tr>' . "\n"
            . ' </thead>' . "\n"
            . ' <tbody>' . "\n"
            . '  <tr>' . "\n"
            . '   <td>Jane</td>' . "\n"
            . '   <td>25</td>' . "\n"
            . '  </tr>' . "\n"
            . '  <tr>' . "\n"
            . '   <td colspan="2" style="text-align:right">Total</td>' . "\n"
            . '  </tr>' . "\n"
            . ' </tbody>' . "\n"
            . '</table>' . "\n";
        $this->assertSame($expected, $table->render());
    }

    // 2.0.0

    public function testAHeaderCellInARowIsARowHeader(): void
    {
        $table = (new Table(['', 'A']))->addRow([new Th('Total'), 3]);

        $this->assertStringContainsString("   <th><strong>Total</strong></th>\n   <td>3</td>\n", $table->render());
    }

    public function testATableOfNumbers(): void
    {
        $table = new Table([1, 2.5, null, '0'], [['a' => 0, 'b' => 1.5, 'c' => null, 'd' => true]]);

        $this->assertSame(['<strong>1</strong>', '<strong>2.5</strong>', '', '<strong>0</strong>'], array_map(static fn(Th $th): string => $th->value, $table->headers));
        $this->assertSame(['0', '1.5', '', '1'], array_map(static fn($td): string => $td->value, $table->rows[0]));
    }

    public function testTheFluentMethodsKeepTheSubclass(): void
    {
        $table = new class (['A']) extends Table {
            public function last(): string
            {
                return 'last';
            }
        };

        $this->assertSame('last', $table->hideHeaders()->setAttribute('class', 'x')->addRow([1])->setColumnWidth(0, 10)->last());
    }

    public function testThePropertiesAreReadOnlyFromOutside(): void
    {
        $table = new Table(['A'], [[1]]);

        foreach (['headers', 'rows'] as $name) {
            try {
                $table->{$name} = [];
                $this->fail($name . ' cannot be written');
            } catch (\Error $e) {
                $this->assertStringContainsString('Cannot modify protected(set) property', $e->getMessage());
            }
        }
        $this->assertCount(1, $table->headers);
        $this->assertCount(1, $table->rows);
    }
}
