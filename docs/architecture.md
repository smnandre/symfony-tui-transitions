# Architecture and extension points

The package has two layers:

1. `TransitionWidget` renders two Symfony TUI widgets, normalizes their output to the available terminal dimensions and advances progress using Symfony TUI's loop clock.
2. A `TransitionInterface` implementation blends the two lists of ANSI-formatted lines for the current progress value.

The implementation works on public Symfony TUI primitives such as `AnsiUtils`, `LoopClock`, scheduled widget ticks and child attachment. It does not maintain a parallel cell buffer or patch the renderer.

## Custom transitions

Extend `AbstractTransition` and implement `doBlend()`:

```php
use SimonAndre\Tui\Transitions\AbstractTransition;

final class CutTransition extends AbstractTransition
{
    protected function doBlend(
        array $fromLines,
        array $toLines,
        int $width,
        int $height,
        float $progress,
    ): array {
        return $progress < 0.5 ? $fromLines : $toLines;
    }
}
```

`$fromLines` and `$toLines` are lists of ANSI-formatted strings with one entry per terminal row. Progress is already eased and clamped. The base class handles exact start and end frames before calling `doBlend()`.

Use `AnsiUtils::sliceToWidth()` when cutting lines. Terminal columns do not map one-to-one to bytes or Unicode code points, and wide graphemes must remain intact.
