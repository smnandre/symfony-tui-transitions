# Spiral transition

`SpiralTransition` reveals the incoming screen block by block along a spiral path.

![Spiral transition example](../images/spiral.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\RadialDirection;
use SimonAndre\Tui\Transitions\SpiralTransition;

$transition = new SpiralTransition(
    RadialDirection::Outward,
    size: 3,
);

$stage->start(
    $currentWidget,
    $nextWidget,
    $transition,
    duration: 0.8,
);
```

## Options

### Direction

Accepts `RadialDirection`. `Inward` starts at the outer edge. `Outward` starts around the center.

```php
RadialDirection::Inward; // Default
RadialDirection::Outward;
```

### Size

A positive integer that controls the width and height of each spiral block in terminal cells. The default is `1`.

```php
new SpiralTransition(RadialDirection::Outward, size: 3);
```

### Duration

Pass the duration to `TransitionWidget::start()` in seconds. It must be greater than zero and defaults to `1.0`.

```php
$stage->start($from, $to, $transition, duration: 0.8);
```

### Easing

The default easing is linear. Use `setEasing()` with a `callable(float): float` to change the pacing.

```php
$transition->setEasing(
    static fn (float $progress): float => $progress * $progress,
);
```
