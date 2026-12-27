<?php

declare(strict_types=1);

namespace JDZ\Table\Tests;

use JDZ\Table\Cell;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class CellTest extends TestCase
{
    /**
     * A cell of its own: Cell is abstract.
     */
    private function cell(string|int|float|bool|\Stringable|null $value = ''): Cell
    {
        return new class ($value) extends Cell {
            public protected(set) string $tag = 'td';
        };
    }

    public function testConstructorWithEmptyValue(): void
    {
        $cell = $this->cell();
        $this->assertEquals('', $cell->value);
    }

    public function testRenderWithoutAttributesOrStyles(): void
    {
        $cell = $this->cell('content');

        $this->assertEquals('<td>content</td>', $cell->render());
    }

    public function testRenderWithAttributes(): void
    {
        $cell = $this->cell('content');
        $cell->setAttribute('class', 'my-class');

        $this->assertEquals('<td class="my-class">content</td>', $cell->render());
    }

    public function testRenderWithMultipleAttributes(): void
    {
        $cell = $this->cell('content');
        $cell->setAttribute('class', 'my-class')
            ->setAttribute('id', 'my-id');

        $html = $cell->render();
        $this->assertStringContainsString('class="my-class"', $html);
        $this->assertStringContainsString('id="my-id"', $html);
        $this->assertStringStartsWith('<td ', $html);
        $this->assertStringEndsWith('>content</td>', $html);
    }

    public function testRenderWithStyles(): void
    {
        $cell = $this->cell('content');
        $cell->setStyle('color', 'red');

        $this->assertEquals('<td style="color:red">content</td>', $cell->render());
    }

    public function testRenderWithMultipleStyles(): void
    {
        $cell = $this->cell('content');
        $cell->setStyle('color', 'red')
            ->setStyle('width', '100px');

        $html = $cell->render();
        $this->assertStringContainsString('style="color:red;width:100px"', $html);
    }

    public function testRenderWithAttributesAndStyles(): void
    {
        $cell = $this->cell('content');
        $cell->setAttribute('class', 'my-class')
            ->setStyle('color', 'red');

        $html = $cell->render();
        $this->assertStringContainsString('class="my-class"', $html);
        $this->assertStringContainsString('style="color:red"', $html);
        $this->assertEquals('<td class="my-class" style="color:red">content</td>', $html);
    }

    public function testToString(): void
    {
        $cell = $this->cell('test');

        $this->assertEquals('<td>test</td>', (string) $cell);
    }

    // 2.0.0

    #[TestWith(['text', 'text'])]
    #[TestWith([0, '0'])]
    #[TestWith([2.5, '2.5'])]
    #[TestWith([1.0, '1'])]
    #[TestWith([true, '1'])]
    #[TestWith([false, ''])]
    #[TestWith([null, ''])]
    public function testAValueIsRenderedAsPhpWritesIt(string|int|float|bool|null $value, string $expected): void
    {
        $this->assertSame($expected, $this->cell($value)->value);
        $this->assertSame($expected, $this->cell()->setValue($value)->value);
        $this->assertSame(['class' => $expected], $this->cell()->setAttribute('class', $value)->attributes);
        $this->assertSame(['width' => $expected], $this->cell()->setStyle('width', $value)->styles);
    }

    public function testAStringableValue(): void
    {
        $value = new class {
            public function __toString(): string
            {
                return 'an object';
            }
        };

        $this->assertSame('<td title="an object" style="content:an object">an object</td>', $this->cell($value)->setAttribute('title', $value)->setStyle('content', $value)->render());
    }

    #[TestWith(['tag'])]
    #[TestWith(['value'])]
    #[TestWith(['attributes'])]
    #[TestWith(['styles'])]
    public function testThePropertiesAreReadOnlyFromOutside(string $name): void
    {
        $cell = $this->cell('kept');
        $before = $cell->render();

        try {
            $cell->{$name} = $cell->{$name};
            $this->fail($name . ' cannot be written');
        } catch (\Error $e) {
            $this->assertStringContainsString('Cannot modify protected(set) property', $e->getMessage());
        }
        $this->assertSame($before, $cell->render());
    }
}
