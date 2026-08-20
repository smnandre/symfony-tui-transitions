# Transition reference

Each transition page includes an animated example, a complete usage snippet and its available options.

| Transition | Effect | Directions | Size |
| --- | --- | --- | --- |
| [Slide](transitions/slide.md) | Pushes the outgoing screen while the incoming screen enters | Horizontal or vertical | No |
| [Wipe](transitions/wipe.md) | Reveals the incoming screen over the outgoing screen | Horizontal or vertical | No |
| [Slice](transitions/slice.md) | Reveals alternating rows or column bands | Horizontal or vertical | Vertical band width |
| [Shutters](transitions/shutters.md) | Reveals alternating slats | Horizontal or vertical | Slat thickness |
| [Diamond](transitions/diamond.md) | Reveals or removes a diamond around the center | Radial | No |
| [Spiral](transitions/spiral.md) | Reveals blocks along a spiral path | Radial | Block size |

Direction controls where the incoming screen enters. Duration is passed to `TransitionWidget::start()`. Easing is configured on the transition instance.
