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
use SimonAndre\Tui\Transitions\ShuttersTransition;
use Symfony\Component\Tui\Exception\InvalidArgumentException;

#[CoversClass(ShuttersTransition::class)]
class ShuttersTransitionTest extends AbstractTransitionTestCase
{
    /**
     * @return iterable<string, array{HorizontalDirection|VerticalDirection, list<array{int, int, string}>}>
     */
    public static function directionProvider(): iterable
    {
        // Default size 4, @0.5 reveals half of each shutter from its entrance edge.
        yield 'from left' => [HorizontalDirection::Left, [[0, 0, 'B'], [2, 0, 'A'], [4, 0, 'B']]];
        yield 'from right' => [HorizontalDirection::Right, [[0, 0, 'A'], [2, 0, 'B'], [4, 0, 'A']]];
        yield 'from top' => [VerticalDirection::Top, [[0, 0, 'B'], [0, 2, 'A'], [0, 4, 'B'], [9, 4, 'A']]];
        yield 'from bottom' => [VerticalDirection::Bottom, [[0, 0, 'A'], [0, 2, 'B'], [0, 4, 'B'], [9, 4, 'A']]];
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testBoundariesReturnExactScreens(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new ShuttersTransition($direction);

        $this->assertSame($this->fromLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.0));
        $this->assertSame($this->toLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 1.0));
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testControlPointsAtHalf(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new ShuttersTransition($direction);
        $res = $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.5);

        foreach ($cells as [$x, $y, $char]) {
            $this->assertCharAt($x, $y, $char, $res);
        }
    }

    public function testVerticalEntranceWipesTheBoundaryRowInsteadOfJumping(): void
    {
        // Default size 4, @0.375 reveal = 1.5: row 0 fully "to", row 1 mid-wipe, rows 2-3 "from".
        // A hard row-count reveal (the old behavior) could only ever land on revealSize 0-3 here;
        // this progress falls *between* two of those steps, which is exactly the point.
        $transition = new ShuttersTransition(VerticalDirection::Top);
        $res = $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.375);

        $this->assertCharAt(0, 0, 'B', $res);
        $this->assertCharAt(0, 1, 'B', $res);
        $this->assertCharAt(4, 1, 'B', $res);
        $this->assertCharAt(5, 1, 'A', $res);
        $this->assertCharAt(9, 1, 'A', $res);
        $this->assertCharAt(0, 2, 'A', $res);
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testCellsAreRevealedInPlace(HorizontalDirection|VerticalDirection $direction, array $cells): void
    {
        $transition = new ShuttersTransition($direction);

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
        $this->assertWideGraphemesKeepTheLineWidth(new ShuttersTransition($direction, 3));
    }

    public function testZeroSizeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be greater than 0, got 0.');

        new ShuttersTransition(size: 0);
    }

    public function testNegativeSizeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be greater than 0, got -1.');

        new ShuttersTransition(size: -1);
    }
}
