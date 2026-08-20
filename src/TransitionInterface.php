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

/**
 * Interface for cinematic screen transitions using raw ANSI strings.
 *
 * @experimental
 *
 * @author Simon André <smn.andre@gmail.com>
 */
interface TransitionInterface
{
    /**
     * Blend two screens represented as arrays of ANSI-formatted strings.
     *
     * @param list<string> $fromLines ANSI strings of the starting screen
     * @param list<string> $toLines   ANSI strings of the destination screen
     * @param int          $width     The width of the screen
     * @param int          $height    The height of the screen
     * @param float        $progress  Normalized progress from 0.0 to 1.0
     *
     * @return list<string> The blended ANSI strings
     */
    public function blend(array $fromLines, array $toLines, int $width, int $height, float $progress): array;
}
