<?php

declare(strict_types=1);

/*
 * This file is part of the "Symfony TUI Transitions" package.
 *
 * © 2026-present Simon André
 *
 * For full copyright and license information, please see
 * the LICENSE file distributed with this source code.
 */

namespace SimonAndre\Tui\Transitions\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use SimonAndre\Tui\Transitions\Direction\HorizontalDirection;
use SimonAndre\Tui\Transitions\Direction\VerticalDirection;
use SimonAndre\Tui\Transitions\WipeTransition;

#[CoversClass(WipeTransition::class)]
class WipeTransitionTest extends AbstractTransitionTestCase
{
    /**
     * @return iterable<string, array{HorizontalDirection|VerticalDirection, list<array{int, int, string}>}>
     */
    public static function directionProvider(): iterable
    {
        // At 0.5, split = (int) (10 * 0.5) = 5 horizontally, (int) (5 * 0.5) = 2 vertically.
        yield 'from left' => [HorizontalDirection::Left, [[0, 0, 'B'], [9, 0, 'A']]];
        yield 'from right' => [HorizontalDirection::Right, [[0, 0, 'A'], [9, 0, 'B']]];
        yield 'from top' => [VerticalDirection::Top, [[0, 0, 'B'], [0, 4, 'A']]];
        yield 'from bottom' => [VerticalDirection::Bottom, [[0, 0, 'A'], [0, 4, 'B']]];
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testBoundariesReturnExactScreens(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new WipeTransition($direction);

        $this->assertSame($this->fromLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.0));
        $this->assertSame($this->toLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 1.0));
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testControlPointsAtHalf(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new WipeTransition($direction);
        $res = $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.5);

        foreach ($cells as [$x, $y, $char]) {
            $this->assertCharAt($x, $y, $char, $res);
        }
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testCellsAreRevealedInPlace(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new WipeTransition($direction);

        foreach ([0.1, 0.25, 0.4, 0.5, 0.6, 0.75, 0.9] as $progress) {
            $lines = $transition->blend($this->fromCells, $this->toCells, $this->width, $this->height, $progress);

            $this->assertCellsKeepTheirCoordinates($lines, \sprintf('Progress %.2f moved a cell away from its own coordinates.', $progress));
        }
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testWideGraphemesKeepTheLineWidth(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $this->assertWideGraphemesKeepTheLineWidth(new WipeTransition($direction));
    }

    public function testWideGraphemesAreNotCutInHalf(): void
    {
        $emoji = "\u{1F600}";
        $from = ['AAAAAA' . $emoji . 'AA'];
        $to = ['BB' . $emoji . 'BBBBBB'];

        $res = (new WipeTransition(HorizontalDirection::Left))->blend($from, $to, 10, 1, 0.5);

        $this->assertSame(2, substr_count($res[0], $emoji), 'Both wide graphemes must survive intact, none half-cut.');
    }
}
