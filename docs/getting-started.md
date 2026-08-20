# Getting started

`TransitionWidget` blends the rendered output of an outgoing widget and an incoming widget over a fixed duration.

## Create a stage

```php
use SimonAndre\Tui\Transitions\TransitionWidget;

$stage = new TransitionWidget();
$stage->expandVertically(true);
$tui->add($stage);
```

The stage can be the root widget for a full-screen change or a child of a container when only one panel should animate.

## Start a transition

```php
use SimonAndre\Tui\Transitions\Direction\VerticalDirection;
use SimonAndre\Tui\Transitions\WipeTransition;

$stage->start(
    $currentWidget,
    $nextWidget,
    new WipeTransition(VerticalDirection::Top),
    duration: 0.4,
);
```

The duration is expressed in seconds and must be greater than zero. The stage uses elapsed wall-clock time, schedules frames while attached and stops scheduling when the transition completes or the widget is detached.

## Chain transitions

The destination remains available after completion:

```php
$stage->start(
    $stage->getTo(),
    $thirdWidget,
    new WipeTransition(VerticalDirection::Bottom),
    duration: 0.4,
);
```

The package keeps the widget instances passed to `start()`. Reuse an instance to preserve its state, or pass a new instance to reset it.
