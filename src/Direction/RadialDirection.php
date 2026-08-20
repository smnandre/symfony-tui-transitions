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
 * Radial reveal direction for transitions.
 *
 * @experimental
 *
 * @author Simon André <smn.andre@gmail.com>
 */
enum RadialDirection
{
    /**
     * The reveal travels from the outer edge towards the center.
     */
    case Inward;

    /**
     * The reveal travels from the center towards the outer edge.
     */
    case Outward;
}
