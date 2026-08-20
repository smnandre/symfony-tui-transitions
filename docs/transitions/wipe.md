# Wipe transition

`WipeTransition` reveals the incoming screen over the outgoing screen without moving it.

![Wipe transition example](../images/wipe.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\HorizontalDirection;
use SimonAndre\Tui\Transitions\WipeTransition;

$transition = new WipeTransition(HorizontalDirection::Left);

$stage->start(
    $currentWidget,
    $nextWidget,
    $transition,
    duration: 0.4,
);
```

## Options

### Direction

Accepts `HorizontalDirection` or `VerticalDirection`. The direction identifies the edge where the reveal starts.

```php
HorizontalDirection::Left; // Default
HorizontalDirection::Right;
VerticalDirection::Top;
VerticalDirection::Bottom;
```

### Duration

Pass the duration to `TransitionWidget::start()` in seconds. It must be greater than zero and defaults to `1.0`.

```php
$stage->start($from, $to, $transition, duration: 0.4);
```

### Easing

The default easing is linear. Use `setEasing()` with a `callable(float): float` to change the pacing.

```php
$transition->setEasing(
    static fn (float $progress): float => $progress * $progress,
);
```
