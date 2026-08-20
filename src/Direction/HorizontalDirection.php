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

namespace SimonAndre\Tui\Transitions\Direction;

/**
 * Horizontal entrance direction for transitions.
 *
 * @experimental
 *
 * @author Simon André <smn.andre@gmail.com>
 */
enum HorizontalDirection
{
    /**
     * The incoming screen enters from the left edge.
     */
    case Left;

    /**
     * The incoming screen enters from the right edge.
     */
    case Right;
}
