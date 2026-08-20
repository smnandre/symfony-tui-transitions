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

namespace SimonAndre\Tui\Transitions;

use SimonAndre\Tui\Transitions\Direction\HorizontalDirection;
use SimonAndre\Tui\Transitions\Direction\VerticalDirection;
use Symfony\Component\Tui\Ansi\AnsiUtils;

/**
 * Wiping transition.
 *
 * @experimental
 *
 * @author Simon André <smn.andre@gmail.com>
 * @author Nicolas Grekas <nicolas.grekas@gmail.com>
 */
final class WipeTransition extends AbstractTransition
{
    /**
     * @param HorizontalDirection|VerticalDirection $direction Edge the incoming screen is revealed from
     */
    public function __construct(
        private readonly HorizontalDirection|VerticalDirection $direction = HorizontalDirection::Left,
    ) {}

    protected function doBlend(array $fromLines, array $toLines, int $width, int $height, float $progress): array
    {
        if ($this->direction instanceof HorizontalDirection) {
            $result = [];
            $split = (int) ($width * $progress);

            if (HorizontalDirection::Right === $this->direction) {
                for ($i = 0; $i < $height; ++$i) {
                    $fromPart = AnsiUtils::sliceToWidth($fromLines[$i] ?? '', 0, $width - $split);
                    $toPart = AnsiUtils::sliceToWidth($toLines[$i] ?? '', $width - $split, $split);
                    $result[] = $fromPart . $toPart;
                }

                return $result;
            }

            // HorizontalDirection::Left
            for ($i = 0; $i < $height; ++$i) {
                $toPart = AnsiUtils::sliceToWidth($toLines[$i] ?? '', 0, $split);
                $fromPart = AnsiUtils::sliceToWidth($fromLines[$i] ?? '', $split, $width - $split);
                $result[] = $toPart . $fromPart;
            }

            return $result;
        }

        $split = (int) ($height * $progress);

        if (VerticalDirection::Bottom === $this->direction) {
            return array_merge(
                \array_slice($fromLines, 0, $height - $split),
                \array_slice($toLines, $height - $split),
            );
        }

        // VerticalDirection::Top
        return array_merge(
            \array_slice($toLines, 0, $split),
            \array_slice($fromLines, $split),
        );
    }
}
