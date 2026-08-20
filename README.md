# Symfony TUI Transitions

Cinematic transitions between screens and individual widgets
for [Symfony TUI](https://symfony.com/doc/current/components/tui.html).

[![Six Symfony TUI transitions](docs/images/transitions.gif)](docs/transitions.md)

The package provides a `TransitionWidget` and six transition strategies. It
animates a full screen or one panel without changing Symfony TUI internals.

## Installation

```bash
composer require smnandre/symfony-tui-transitions
```

Requirements:

- PHP 8.4.1 or later
- Symfony TUI 8.2 or later

## Usage

```php
use SimonAndre\Tui\Transitions\Direction\HorizontalDirection;
use SimonAndre\Tui\Transitions\SlideTransition;
use SimonAndre\Tui\Transitions\TransitionWidget;
use Symfony\Component\Tui\Widget\TextWidget;

$stage = new TransitionWidget();
$stage->expandVertically(true);

$tui->add($stage);

$stage->start(
    new TextWidget('Current screen'),
    new TextWidget('Next screen'),
    new SlideTransition(HorizontalDirection::Left),
    duration: 0.5,
);
```

Once attached to a running TUI, the widget schedules its own ticks. Calling
`start()` again begins another transition. Use `$stage->getTo()` as the next
source widget when you want to preserve its state.

## Included transitions

| Preview                                                                      | Transition                               | Description                            | Directions               |
|------------------------------------------------------------------------------|------------------------------------------|----------------------------------------|--------------------------|
| ![Slide transition](docs/images/slide.gif)       | [Slide](docs/transitions/slide.md)       | Pushes one screen into the next.       | Left, right, top, bottom |
| ![Wipe transition](docs/images/wipe.gif)         | [Wipe](docs/transitions/wipe.md)         | Reveals the next screen from one edge. | Left, right, top, bottom |
| ![Slice transition](docs/images/slice.gif)       | [Slice](docs/transitions/slice.md)       | Alternates the reveal across strips.   | Left, right, top, bottom |
| ![Shutters transition](docs/images/shutters.gif) | [Shutters](docs/transitions/shutters.md) | Opens the next screen through slats.   | Left, right, top, bottom |
| ![Diamond transition](docs/images/diamond.gif)   | [Diamond](docs/transitions/diamond.md)   | Reveals the next screen as a diamond.  | Inward, outward          |
| ![Spiral transition](docs/images/spiral.gif)     | [Spiral](docs/transitions/spiral.md)     | Reveals blocks along a spiral path.    | Inward, outward          |

See the [transition reference](docs/transitions.md) for animated examples,
directions, sizing and easing.

## Documentation

- [Getting started](docs/getting-started.md)
- [Transition reference](docs/transitions.md)
- [Architecture and extension points](docs/architecture.md)

## Development

```bash
composer install
composer qa
```

`composer qa` runs PHP CS Fixer in check mode, PHPStan and PHPUnit.

## License

Symfony TUI Transitions is released by [Simon André](https://smnandre.dev) under
the [MIT License](LICENSE).
