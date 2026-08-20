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
use SimonAndre\Tui\Transitions\Direction\RadialDirection;
use SimonAndre\Tui\Transitions\SpiralTransition;
use Symfony\Component\Tui\Exception\InvalidArgumentException;

#[CoversClass(SpiralTransition::class)]
class SpiralTransitionTest extends AbstractTransitionTestCase
{
    /**
     * @return iterable<string, array{RadialDirection, list<array{int, int, string}>}>
     */
    public static function directionProvider(): iterable
    {
        // size 1, @0.5 half the blocks are revealed following the spiral path.
        // Inward starts from the outer edge: top row is "to", the center stays "from".
        yield 'inward' => [RadialDirection::Inward, [[0, 0, 'B'], [5, 2, 'A']]];
        // Outward starts from the center: center is "to", the corners stay "from".
        yield 'outward' => [RadialDirection::Outward, [[5, 2, 'B'], [0, 0, 'A']]];
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testBoundariesReturnExactScreens(RadialDirection $direction, array $cells): void
    {
        $transition = new SpiralTransition($direction, 1);

        $this->assertSame($this->fromLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.0));
        $this->assertSame($this->toLines, $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 1.0));
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testControlPointsAtHalf(RadialDirection $direction, array $cells): void
    {
        $transition = new SpiralTransition($direction, 1);
        $res = $transition->blend($this->fromLines, $this->toLines, $this->width, $this->height, 0.5);

        foreach ($cells as [$x, $y, $char]) {
            $this->assertCharAt($x, $y, $char, $res);
        }
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testCellsAreRevealedInPlace(RadialDirection $direction, array $cells): void
    {
        $transition = new SpiralTransition($direction);

        foreach ([0.1, 0.25, 0.4, 0.5, 0.6, 0.75, 0.9] as $progress) {
            $lines = $transition->blend($this->fromCells, $this->toCells, $this->width, $this->height, $progress);

            $this->assertCellsKeepTheirCoordinates($lines, \sprintf('Progress %.2f moved a cell away from its own coordinates.', $progress));
        }
    }

    /**
     * @param list<array{int, int, string}> $cells
     */
    #[DataProvider('directionProvider')]
    public function testWideGraphemesKeepTheLineWidth(RadialDirection $direction, array $cells): void
    {
        $this->assertWideGraphemesKeepTheLineWidth(new SpiralTransition($direction, 3));
    }

    public function testZeroSizeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be greater than 0, got 0.');

        new SpiralTransition(size: 0);
    }

    public function testNegativeSizeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Size must be greater than 0, got -1.');

        new SpiralTransition(size: -1);
    }
}
