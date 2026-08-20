# Slice transition

`SliceTransition` reveals alternating rows from opposite horizontal edges or alternating column bands from opposite vertical edges.

![Slice transition example](../images/slice.gif)

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\VerticalDirection;
use SimonAndre\Tui\Transitions\SliceTransition;

$transition = new SliceTransition(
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

Accepts `HorizontalDirection` or `VerticalDirection`. Horizontal directions alternate the entrance edge by row. Vertical directions alternate it by column band.

```php
HorizontalDirection::Left; // Default
HorizontalDirection::Right;
VerticalDirection::Top;
VerticalDirection::Bottom;
```

### Size

A positive integer that defaults to `4`. It controls column-band width for vertical directions. Horizontal directions always alternate by row.

```php
new SliceTransition(VerticalDirection::Top, size: 2);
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
