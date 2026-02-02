# Complete Token Reference

All Codex design tokens organized by category. Reference this document when searching for specific tokens.

## Text Colors

Text and content colors for various contexts and states.

| Token                         | Value   | Use Case                                      |
| ----------------------------- | ------- | --------------------------------------------- |
| `--color-base`                | #202122 | Default text color                            |
| `--color-base-fixed`          | #202122 | Text that stays dark in both light/dark modes |
| `--color-emphasized`          | #101418 | Emphasized/strong text                        |
| `--color-subtle`              | #54595d | Secondary/muted text                          |
| `--color-placeholder`         | #72777d | Placeholder text in inputs                    |
| `--color-disabled`            | #a2a9b1 | Text in disabled elements                     |
| `--color-disabled-emphasized` | #a2a9b1 | Emphasized disabled text                      |
| `--color-inverted`            | #fff    | Text on dark backgrounds                      |
| `--color-inverted-fixed`      | #fff    | Text that stays white in both modes           |

## Interactive Colors

Colors for interactive elements with state variants.

### Progressive (Primary Action - Blue)

| Token                         | Value   | Context                   |
| ----------------------------- | ------- | ------------------------- |
| `--color-progressive`         | #36c    | Default interactive color |
| `--color-progressive--hover`  | #3056a9 | Hover state               |
| `--color-progressive--active` | #233566 | Active/pressed state      |
| `--color-progressive--focus`  | #36c    | Focus indicator           |

### Destructive (Dangerous Action - Red)

| Token                         | Value   | Context                                 |
| ----------------------------- | ------- | --------------------------------------- |
| `--color-destructive`         | #bf3c2c | Default destructive action              |
| `--color-destructive--hover`  | #9f3526 | Hover state                             |
| `--color-destructive--active` | #612419 | Active/pressed state                    |
| `--color-destructive--focus`  | #36c    | Focus indicator (uses progressive blue) |

### Visited Links

| Token                                  | Value   | Use Case                     |
| -------------------------------------- | ------- | ---------------------------- |
| `--color-visited`                      | #6a60b0 | Visited link color           |
| `--color-visited--hover`               | #534fa3 | Visited link hover           |
| `--color-visited--active`              | #353262 | Visited link active          |
| `--color-destructive--visited`         | #9f5555 | Visited red/destructive link |
| `--color-destructive--visited--hover`  | #854848 | Visited red link hover       |
| `--color-destructive--visited--active` | #512e2e | Visited red link active      |

## Status Colors

Colors for status indicators and messages.

| Token                   | Value   | Use Case                          |
| ----------------------- | ------- | --------------------------------- |
| `--color-error`         | #bf3c2c | Error state (same as destructive) |
| `--color-error--hover`  | #9f3526 | Error hover                       |
| `--color-error--active` | #612419 | Error active                      |
| `--color-warning`       | #886425 | Warning state (orange)            |
| `--color-success`       | #177860 | Success state (green)             |
| `--color-notice`        | #404244 | Notice/info state (gray)          |

## Icon Colors

Semantic colors for icon usage.

| Token                  | Value   | Use Case          |
| ---------------------- | ------- | ----------------- |
| `--color-icon-error`   | #f54739 | Error icons       |
| `--color-icon-warning` | #ab7f2a | Warning icons     |
| `--color-icon-success` | #099979 | Success icons     |
| `--color-icon-notice`  | #72777d | Notice/info icons |

## Content State Colors

Colors for highlighting content changes.

| Token                     | Value   | Use Case                           |
| ------------------------- | ------- | ---------------------------------- |
| `--color-content-added`   | #006400 | Added/new content (green)          |
| `--color-content-removed` | #8b0000 | Removed/deleted content (dark red) |

## Link Colors

Semantic link color tokens (computed from interactive colors).

| Token                               | References                             | Use Case                   |
| ----------------------------------- | -------------------------------------- | -------------------------- |
| `--color-link`                      | `--color-progressive`                  | Default link color         |
| `--color-link--hover`               | `--color-progressive--hover`           | Link hover                 |
| `--color-link--active`              | `--color-progressive--active`          | Link active                |
| `--color-link--focus`               | `--color-progressive--focus`           | Link focus                 |
| `--color-link--visited`             | `--color-visited`                      | Visited link               |
| `--color-link--visited--hover`      | `--color-visited--hover`               | Visited link hover         |
| `--color-link--visited--active`     | `--color-visited--active`              | Visited link active        |
| `--color-link-red`                  | `--color-destructive`                  | Destructive link           |
| `--color-link-red--hover`           | `--color-destructive--hover`           | Destructive link hover     |
| `--color-link-red--active`          | `--color-destructive--active`          | Destructive link active    |
| `--color-link-red--focus`           | `--color-destructive--focus`           | Destructive link focus     |
| `--color-link-red--visited`         | `--color-destructive--visited`         | Visited destructive link   |
| `--color-link-red--visited--hover`  | `--color-destructive--visited--hover`  | Visited destructive hover  |
| `--color-link-red--visited--active` | `--color-destructive--visited--active` | Visited destructive active |

## Background Colors

Colors for container backgrounds and surfaces.

### Base Backgrounds

| Token                               | Value   | Use Case                                  |
| ----------------------------------- | ------- | ----------------------------------------- |
| `--background-color-base`           | #fff    | Main page background                      |
| `--background-color-base-fixed`     | #fff    | Background that stays white in both modes |
| `--background-color-neutral`        | #eaecf0 | Neutral background surfaces               |
| `--background-color-neutral-subtle` | #f8f9fa | Subtle neutral background                 |

### Interactive Backgrounds

| Token                                           | Value   | Use Case                           |
| ----------------------------------------------- | ------- | ---------------------------------- |
| `--background-color-interactive`                | #eaecf0 | Interactive element background     |
| `--background-color-interactive--hover`         | #dadde3 | Interactive element hover          |
| `--background-color-interactive--active`        | #c8ccd1 | Interactive element active/pressed |
| `--background-color-interactive-subtle`         | #f8f9fa | Subtle interactive background      |
| `--background-color-interactive-subtle--hover`  | #eaecf0 | Subtle interactive hover           |
| `--background-color-interactive-subtle--active` | #dadde3 | Subtle interactive active          |

### Disabled State Backgrounds

| Token                                | Value   | Use Case                             |
| ------------------------------------ | ------- | ------------------------------------ |
| `--background-color-disabled`        | #dadde3 | Disabled button/component background |
| `--background-color-disabled-subtle` | #eaecf0 | Disabled form input background       |

### Progressive (Blue) Backgrounds

| Token                                           | Value   | Use Case                         |
| ----------------------------------------------- | ------- | -------------------------------- |
| `--background-color-progressive`                | #36c    | Primary action button background |
| `--background-color-progressive--hover`         | #3056a9 | Progressive hover                |
| `--background-color-progressive--active`        | #233566 | Progressive active               |
| `--background-color-progressive--focus`         | #36c    | Progressive focus                |
| `--background-color-progressive-subtle`         | #e8eeff | Subtle progressive background    |
| `--background-color-progressive-subtle--hover`  | #d9e2ff | Subtle progressive hover         |
| `--background-color-progressive-subtle--active` | #b6d4fb | Subtle progressive active        |

### Destructive (Red) Backgrounds

| Token                                           | Value   | Use Case                                  |
| ----------------------------------------------- | ------- | ----------------------------------------- |
| `--background-color-destructive`                | #bf3c2c | Destructive action button                 |
| `--background-color-destructive--hover`         | #9f3526 | Destructive hover                         |
| `--background-color-destructive--active`        | #612419 | Destructive active                        |
| `--background-color-destructive--focus`         | #36c    | Destructive focus (uses progressive blue) |
| `--background-color-destructive-subtle`         | #ffe9e5 | Subtle destructive background             |
| `--background-color-destructive-subtle--hover`  | #ffdad3 | Subtle destructive hover                  |
| `--background-color-destructive-subtle--active` | #ffc8bd | Subtle destructive active                 |

### Status Backgrounds

| Token                                     | Value   | Use Case                  |
| ----------------------------------------- | ------- | ------------------------- |
| `--background-color-error`                | #f54739 | Error state background    |
| `--background-color-error--hover`         | #d74032 | Error hover               |
| `--background-color-error--active`        | #bf3c2c | Error active              |
| `--background-color-error-subtle`         | #ffe9e5 | Subtle error background   |
| `--background-color-error-subtle--hover`  | #ffdad3 | Subtle error hover        |
| `--background-color-error-subtle--active` | #ffc8bd | Subtle error active       |
| `--background-color-warning-subtle`       | #fdf2d5 | Subtle warning background |
| `--background-color-success-subtle`       | #dff2eb | Subtle success background |
| `--background-color-notice-subtle`        | #eaecf0 | Subtle notice background  |

### Special Backgrounds

| Token                                | Value                     | Use Case                           |
| ------------------------------------ | ------------------------- | ---------------------------------- |
| `--background-color-inverted`        | #101418                   | Dark background (inverse of base)  |
| `--background-color-transparent`     | transparent               | Transparent background             |
| `--background-color-backdrop-light`  | rgba(255, 255, 255, 0.65) | Modal backdrop in light mode       |
| `--background-color-backdrop-dark`   | rgba(0, 0, 0, 0.65)       | Modal backdrop in dark mode        |
| `--background-color-content-added`   | #a3d3ff                   | Added content background           |
| `--background-color-content-removed` | #ffe49c                   | Removed content background         |
| `--background-color-target-text`     | #ffead4                   | Highlighted/target text background |

### Special Purpose Backgrounds

| Token                                             | Value                     | Use Case                          |
| ------------------------------------------------- | ------------------------- | --------------------------------- |
| `--background-color-button-quiet--hover`          | rgba(0, 24, 73, 0.027)    | Quiet button hover                |
| `--background-color-button-quiet--active`         | rgba(0, 24, 73, 0.082)    | Quiet button active               |
| `--background-color-input-binary--checked`        | #36c                      | Checked checkbox/radio background |
| `--background-color-tab-list-item-framed--hover`  | rgba(255, 255, 255, 0.3)  | Tab hover                         |
| `--background-color-tab-list-item-framed--active` | rgba(255, 255, 255, 0.65) | Tab active                        |

## Border Colors

Colors for borders, dividers, and outlines.

### Base Borders

| Token                           | Value       | Use Case                              |
| ------------------------------- | ----------- | ------------------------------------- |
| `--border-color-base`           | #a2a9b1     | Default border color                  |
| `--border-color-emphasized`     | #202122     | Strong/emphasized border              |
| `--border-color-subtle`         | #c8ccd1     | Light border color                    |
| `--border-color-muted`          | #dadde3     | Very light border                     |
| `--border-color-inverted`       | #fff        | Border on dark backgrounds            |
| `--border-color-inverted-fixed` | #fff        | Border that stays white in both modes |
| `--border-color-transparent`    | transparent | Transparent border                    |
| `--border-color-divider`        | #a2a9b1     | Dividing line between elements        |

### Interactive Borders

| Token                                | Value   | Use Case                   |
| ------------------------------------ | ------- | -------------------------- |
| `--border-color-interactive`         | #72777d | Interactive element border |
| `--border-color-interactive--hover`  | #27292d | Interactive border hover   |
| `--border-color-interactive--active` | #202122 | Interactive border active  |

### Progressive Borders

| Token                                | Value   | Use Case                  |
| ------------------------------------ | ------- | ------------------------- |
| `--border-color-progressive`         | #6485d1 | Primary action border     |
| `--border-color-progressive--hover`  | #3056a9 | Progressive border hover  |
| `--border-color-progressive--active` | #233566 | Progressive border active |
| `--border-color-progressive--focus`  | #36c    | Progressive border focus  |

### Destructive Borders

| Token                                | Value   | Use Case                  |
| ------------------------------------ | ------- | ------------------------- |
| `--border-color-destructive`         | #f54739 | Destructive action border |
| `--border-color-destructive--hover`  | #9f3526 | Destructive border hover  |
| `--border-color-destructive--active` | #612419 | Destructive border active |
| `--border-color-destructive--focus`  | #36c    | Destructive border focus  |

### Status Borders

| Token                            | Value   | Use Case                |
| -------------------------------- | ------- | ----------------------- |
| `--border-color-disabled`        | #c8ccd1 | Disabled element border |
| `--border-color-error`           | #f54739 | Error state border      |
| `--border-color-error--hover`    | #9f3526 | Error border hover      |
| `--border-color-error--active`   | #612419 | Error border active     |
| `--border-color-warning`         | #ab7f2a | Warning state border    |
| `--border-color-warning--hover`  | #735421 | Warning border hover    |
| `--border-color-warning--active` | #453217 | Warning border active   |
| `--border-color-success`         | #099979 | Success state border    |
| `--border-color-notice`          | #72777d | Notice state border     |
| `--border-color-content-added`   | #a3d3ff | Added content border    |
| `--border-color-content-removed` | #ffe49c | Removed content border  |

### Input-Specific Borders

| Token                                  | References                           | Use Case                      |
| -------------------------------------- | ------------------------------------ | ----------------------------- |
| `--border-color-input--hover`          | `--border-color-interactive`         | Input hover border            |
| `--border-color-input-binary`          | `--border-color-interactive`         | Checkbox/radio default border |
| `--border-color-input-binary--hover`   | `--border-color-progressive--hover`  | Checkbox/radio hover border   |
| `--border-color-input-binary--active`  | `--border-color-progressive--active` | Checkbox/radio active border  |
| `--border-color-input-binary--focus`   | `--border-color-progressive--focus`  | Checkbox/radio focus border   |
| `--border-color-input-binary--checked` | `--border-color-progressive`         | Checkbox/radio checked border |

## Typography Tokens

Font sizing and line-height scale. Sizes are pre-paired with appropriate line heights.

### Font Sizes

| Token                   | Value           | Use Case                  |
| ----------------------- | --------------- | ------------------------- |
| `--font-size-x-small`   | 0.75rem (12px)  | Small labels, captions    |
| `--font-size-small`     | 0.875rem (14px) | Secondary text, help text |
| `--font-size-medium`    | 1rem (16px)     | Body text, default        |
| `--font-size-large`     | 1.125rem (18px) | Larger body text          |
| `--font-size-x-large`   | 1.25rem (20px)  | Small headings            |
| `--font-size-xx-large`  | 1.5rem (24px)   | Medium headings           |
| `--font-size-xxx-large` | 1.75rem (28px)  | Large headings            |

### Line Heights

| Token                     | Value    | Pairs With          | Use Case            |
| ------------------------- | -------- | ------------------- | ------------------- |
| `--line-height-x-small`   | 1.25rem  | font-size-x-small   | Small text          |
| `--line-height-small`     | 1.375rem | font-size-small     | Compact text        |
| `--line-height-medium`    | 1.625rem | font-size-medium    | Normal body text    |
| `--line-height-large`     | 1.75rem  | font-size-large     | Larger body text    |
| `--line-height-x-large`   | 1.875rem | font-size-x-large   | Heading text        |
| `--line-height-xx-large`  | 2.125rem | font-size-xx-large  | Large heading       |
| `--line-height-xxx-large` | 2.375rem | font-size-xxx-large | Extra large heading |

### Special Typography

| Token                   | Value | Use Case                        |
| ----------------------- | ----- | ------------------------------- |
| `--line-height-content` | 1.625 | User-generated/external content |

## Box Shadow Colors

Colors used for box shadows in different states.

| Token                                             | Value               | Use Case                    |
| ------------------------------------------------- | ------------------- | --------------------------- |
| `--box-shadow-color-base`                         | #a2a9b1             | Default shadow color        |
| `--box-shadow-color-alpha-base`                   | rgba(0, 0, 0, 0.06) | Subtle drop shadow          |
| `--box-shadow-color-transparent`                  | transparent         | No shadow                   |
| `--box-shadow-color-inverted`                     | #fff                | Shadow on dark backgrounds  |
| `--box-shadow-color-progressive--focus`           | #36c                | Focus shadow (blue)         |
| `--box-shadow-color-progressive--active`          | #233566             | Active shadow (dark blue)   |
| `--box-shadow-color-progressive-selected`         | #36c                | Selected item shadow (blue) |
| `--box-shadow-color-progressive-selected--hover`  | #3056a9             | Selected hover shadow       |
| `--box-shadow-color-progressive-selected--active` | #233566             | Selected active shadow      |
| `--box-shadow-color-destructive--focus`           | #36c                | Destructive focus shadow    |

## Opacity Tokens

Opacity levels for icons and elements.

| Token                           | Value | Use Case             |
| ------------------------------- | ----- | -------------------- |
| `--opacity-icon-base`           | 0.87  | Default icon opacity |
| `--opacity-icon-base--hover`    | 0.74  | Icon hover opacity   |
| `--opacity-icon-base--selected` | 1     | Selected/active icon |
| `--opacity-icon-base--disabled` | 0.51  | Disabled icon        |
| `--opacity-icon-placeholder`    | 0.51  | Placeholder icon     |
| `--opacity-icon-subtle`         | 0.67  | Secondary/muted icon |

## Visual Effects

### Filters

| Token                                 | Value | Use Case                      |
| ------------------------------------- | ----- | ----------------------------- |
| `--filter-invert-icon`                | 0     | No icon inversion             |
| `--filter-invert-primary-button-icon` | 1     | Invert icon on primary button |

### Mix Blend Modes

| Token                    | Value    | Use Case            |
| ------------------------ | -------- | ------------------- |
| `--mix-blend-mode-base`  | normal   | Normal blending     |
| `--mix-blend-mode-blend` | multiply | Multiply blend mode |

## Outline & Accent

| Token                                | Value | Use Case                          |
| ------------------------------------ | ----- | --------------------------------- |
| `--outline-color-progressive--focus` | #36c  | Focus outline on generic elements |
| `--accent-color-base`                | #36c  | Accent/primary emphasis color     |

## Deprecated Tokens

These tokens are deprecated and should not be used for new work.

| Token                     | Replacement             | Reason                      |
| ------------------------- | ----------------------- | --------------------------- |
| `--color-base--subtle`    | `--color-subtle`        | Use newer naming convention |
| `--line-height-xxx-small` | `--line-height-x-small` | Old font system             |
| `--line-height-xx-small`  | `--line-height-small`   | Old font system             |

---

## Token Naming Conventions

All tokens follow consistent naming patterns:

**Pattern 1: Property-Semantics**

- `--background-color-progressive` (property-semantics)
- Applies to: colors, backgrounds, borders

**Pattern 2: Property-Semantics--State**

- `--background-color-progressive--hover`
- States: hover, active, focus, disabled

**Pattern 3: Property-Scale**

- `--font-size-x-small` (property-scale)
- Applies to: typography (sizing, line-height)

**Pattern 4: Property-Type-Category**

- `--box-shadow-color-base`
- Applies to: shadows, opacity, filters

## Quick Lookup Guide

**Need a blue color?** → Look for `progressive` tokens
**Need a red color?** → Look for `destructive` or `error` tokens
**Need a gray?** → Look for `base`, `subtle`, `neutral` tokens
**Need a dark color?** → Look for `emphasized` token
**Need a light color?** → Look for `neutral-subtle` or `neutral` tokens
**Need white?** → Use `--color-inverted` or `--background-color-base`
**Need to style text?** → Start with `--color-*` tokens
**Need a button?** → Use `--background-color-*` with interactive variants
**Need a form input?** → Use `--background-color-interactive-subtle` + `--border-color-input-*`
**Need a heading?** → Use `--font-size-*` with matching `--line-height-*`
**Need dark mode support?** → All tokens automatically change; no extra work needed

---

**Note**: For complete details on token usage in specific components, see `references/component-patterns.md` and `references/color-tokens.md`.
