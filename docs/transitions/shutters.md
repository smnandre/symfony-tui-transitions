# Shutters transition

`ShuttersTransition` reveals the incoming screen through evenly spaced alternating slats.

![Shutters transition example](../images/shutters.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\VerticalDirection;
use SimonAndre\Tui\Transitions\ShuttersTransition;

$transition = new ShuttersTransition(
    VerticalDirection::Top,
    size: 4,
);

$stage->start(
    $currentWidget,
    $nextWidget,
    $transition,
    duration: 0.6,
);
```

## Options

### Direction

Accepts `HorizontalDirection` or `VerticalDirection`. The direction identifies the edge where each slat starts revealing the incoming screen.

```php
HorizontalDirection::Left;
HorizontalDirection::Right;
VerticalDirection::Top; // Default
VerticalDirection::Bottom;
```

### Size

A positive integer that controls slat thickness in terminal cells. The default is `4`.

```php
new ShuttersTransition(VerticalDirection::Bottom, size: 2);
```

### Duration

Pass the duration to `TransitionWidget::start()` in seconds. It must be greater than zero and defaults to `1.0`.

```php
$stage->start($from, $to, $transition, duration: 0.6);
```

### Easing

The default easing is linear. Use `setEasing()` with a `callable(float): float` to change the pacing.

```php
$transition->setEasing(
    static fn (float $progress): float => $progress * $progress,
);
```
