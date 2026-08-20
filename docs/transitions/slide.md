# Slide transition

`SlideTransition` pushes the outgoing screen while the incoming screen slides in.

![Slide transition example](../images/slide.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\HorizontalDirection;
use SimonAndre\Tui\Transitions\SlideTransition;

$transition = new SlideTransition(HorizontalDirection::Left);

$stage->start(
    $currentWidget,
    $nextWidget,
    $transition,
    duration: 0.5,
);
```

## Options

### Direction

Accepts `HorizontalDirection` or `VerticalDirection`. The direction identifies the edge where the incoming screen enters.

```php
HorizontalDirection::Left;
HorizontalDirection::Right; // Default
VerticalDirection::Top;
VerticalDirection::Bottom;
```

### Duration

Pass the duration to `TransitionWidget::start()` in seconds. It must be greater than zero and defaults to `1.0`.

```php
$stage->start($from, $to, $transition, duration: 0.5);
```

### Easing

The default easing is linear. Use `setEasing()` with a `callable(float): float` to change the pacing.

```php
$transition->setEasing(
    static fn (float $progress): float => $progress * $progress,
);
```
