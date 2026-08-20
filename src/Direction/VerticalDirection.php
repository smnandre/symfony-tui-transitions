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
 * Vertical entrance direction for transitions.
 *
 * @experimental
 *
 * @author Simon André <smn.andre@gmail.com>
 */
enum VerticalDirection
{
    /**
     * The incoming screen enters from the top edge.
     */
    case Top;

    /**
     * The incoming screen enters from the bottom edge.
     */
    case Bottom;
}
