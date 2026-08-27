# Design System

`theme.json` is the source of truth for palette, typography, spacing, widths, borders, radii, shadows, and element defaults. Preserve semantic slugs such as `base`, `surface`, `contrast`, `muted`, `primary`, `accent`, `success`, `warning`, and `danger`. Child themes replace values without changing meaning. CSS consumes generated `--wp--preset--*` variables instead of duplicating token values.
