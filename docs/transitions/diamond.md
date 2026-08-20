# Diamond transition

`DiamondTransition` reveals the incoming screen from the center or removes the outgoing screen toward the center.

![Diamond transition example](../images/diamond.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\DiamondTransition;
use SimonAndre\Tui\Transitions\Direction\RadialDirection;

$transition = new DiamondTransition(RadialDirection::Outward);

$stage->start(
    $currentWidget,
    $nextWidget,
    $transition,
    duration: 0.7,
);
```

## Options

### Direction

Accepts `RadialDirection`. `Outward` grows the incoming screen from the center. `Inward` shrinks the outgoing screen toward the center.

```php
RadialDirection::Outward; // Default
RadialDirection::Inward;
```

### Duration

Pass the duration to `TransitionWidget::start()` in seconds. It must be greater than zero and defaults to `1.0`.

```php
$stage->start($from, $to, $transition, duration: 0.7);
```

### Easing

The default easing is linear. Use `setEasing()` with a `callable(float): float` to change the pacing.

```php
$transition->setEasing(
    static fn (float $progress): float => $progress * $progress,
);
```
