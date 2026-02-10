# Complete Token Reference

All Codex design tokens organized by category. Reference this document when searching for specific tokens.

## Text Colors

Text and content colors for various contexts and states.

| Token                         | Value   | Use Case                                      |
| ----------------------------- | ------- | --------------------------------------------- |
| `--color-base`                | #202122 | Default text color                            |
| `--color-base-fixed`          | #202122 | Text that stays dark in both light/dark modes |
| `--color-base--hover`         | #404244 | Hover state for base text color               |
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

### Font Families

System font stacks for different text styles.

| Token                              | Value                                                                                     | Use Case                           |
| ---------------------------------- | ----------------------------------------------------------------------------------------- | ---------------------------------- |
| `--font-family-base`               | sans-serif                                                                                | Generic fallback                   |
| `--font-family-system-sans`        | -apple-system, 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Inter', 'Helvetica', 'Arial' | Modern system sans-serif stack     |
| `--font-family-sans--fallback`     | sans-serif                                                                                | Sans-serif fallback                |
| `--font-family-serif`              | 'Linux Libertine', 'Georgia', 'Times', 'Source Serif 4'                                  | Serif font stack                   |
| `--font-family-serif--fallback`    | serif                                                                                     | Serif fallback                     |
| `--font-family-monospace`          | 'Menlo', 'Consolas', 'Liberation Mono', 'Fira Code', 'Courier New'                       | Monospace/code font stack          |
| `--font-family-monospace--fallback | monospace, monospace                                                                      | Monospace fallback                 |
| `--font-family-heading-main`       | 'Linux Libertine', 'Georgia', 'Times', 'Source Serif 4'                                  | Main heading special treatment     |
| `--font-family-sans`               | 'Helvetica Neue', 'Helvetica', 'Liberation Sans', 'Arial'                                | DEPRECATED: use sans--fallback     |

### Font Weights

Font weight scale from thin to bold.

| Token                    | Value | Use Case                          |
| ------------------------ | ----- | --------------------------------- |
| `--font-weight-hairline` | 100   | Thinnest weight (rarely used)     |
| `--font-weight-light`    | 300   | Light text                        |
| `--font-weight-normal`   | 400   | Regular body text                 |
| `--font-weight-semi-bold | 600   | Semi-bold text (headings, labels) |
| `--font-weight-bold`     | 700   | Bold text (emphasis, headings)    |

## Layout & Stacking

Z-index tokens for managing element layering and stacking contexts.

### Layout Z-Index

Tokens for defining the stacking order of major layout elements.

| Token                    | Value | Use Case                                |
| ------------------------ | ----- | --------------------------------------- |
| `--z-index-bottom`       | -100  | Elements that need to be behind content |
| `--z-index-base`         | 0     | Default layer for most content          |
| `--z-index-above-content | 1     | Elements slightly above content         |
| `--z-index-toolbar`      | 2     | Toolbars and sticky navigation          |
| `--z-index-dropdown`     | 50    | Dropdown menus                          |
| `--z-index-sticky`       | 100   | Sticky headers/footers                  |
| `--z-index-fixed`        | 200   | Fixed position elements                 |

### Overlay Z-Index

Tokens for overlays, modals, and popover elements.

| Token                         | Value | Use Case                                   |
| ----------------------------- | ----- | ------------------------------------------ |
| `--z-index-off-canvas-backdrop` | 300   | Off-canvas menu backdrop                   |
| `--z-index-off-canvas`        | 350   | Off-canvas/drawer menus                    |
| `--z-index-overlay-backdrop`  | 400   | Modal overlay backdrop (dim background)    |
| `--z-index-overlay`           | 450   | Modal dialogs and overlays                 |
| `--z-index-popover`           | 700   | Popovers and floating UI elements          |
| `--z-index-tooltip`           | 800   | Tooltips                                   |
| `--z-index-toast-notification | 900   | Toast notifications                        |
| `--z-index-top`               | 9999  | Absolute topmost layer (use sparingly)     |

### Component Stacking

Tokens for layering elements within a single component.

| Token                   | Value | Use Case                              |
| ----------------------- | ----- | ------------------------------------- |
| `--z-index-stacking-0`  | 0     | Component base layer                  |
| `--z-index-stacking-1`  | 1     | First layer above base                |
| `--z-index-stacking-2`  | 2     | Second layer (e.g., pseudo-elements)  |
| `--z-index-stacking-3`  | 3     | Third layer (highest internal layer)  |

## Spacing & Sizing

### Spacing Scale

Systematic spacing scale for margins, padding, and gaps.

| Token            | Value  | Pixels | Use Case                                 |
| ---------------- | ------ | ------ | ---------------------------------------- |
| `--spacing-0`    | 0      | 0px    | No spacing                               |
| `--spacing-6`    | 1px    | 1px    | Absolute minimum spacing                 |
| `--spacing-12`   | 2px    | 2px    | Hairline spacing                         |
| `--spacing-25`   | 4px    | 4px    | Very tight spacing                       |
| `--spacing-30`   | 5px    | 5px    | Exception: vertical input padding        |
| `--spacing-35`   | 6px    | 6px    | Exception: toggle switch padding         |
| `--spacing-50`   | 8px    | 8px    | Tight spacing                            |
| `--spacing-65`   | 10px   | 10px   | Small spacing                            |
| `--spacing-75`   | 12px   | 12px   | Compact spacing                          |
| `--spacing-100`  | 16px   | 16px   | Default spacing (most common)            |
| `--spacing-125`  | 20px   | 20px   | Medium spacing                           |
| `--spacing-150`  | 24px   | 24px   | Comfortable spacing                      |
| `--spacing-200`  | 32px   | 32px   | Large spacing                            |
| `--spacing-250`  | 40px   | 40px   | Extra large spacing                      |
| `--spacing-300`  | 48px   | 48px   | Section spacing                          |
| `--spacing-400`  | 64px   | 64px   | Major section spacing                    |
| `--spacing-half` | 50%    | 50%    | Half of container (positioning)          |
| `--spacing-full` | 100%   | 100%   | Full container (positioning)             |

### Size Scale

Comprehensive sizing scale for widths, heights, and other dimensions.

| Token                          | Value   | Pixels  | Use Case                     |
| ------------------------------ | ------- | ------- | ---------------------------- |
| `--size-0`                     | 0       | 0px     | No size                      |
| `--size-6`                     | 0.0625rem | 1px   | Hairline size                |
| `--size-12`                    | 0.125rem  | 2px   | Very small size              |
| `--size-25`                    | 0.25rem   | 4px   | Tiny size                    |
| `--size-50`                    | 0.5rem    | 8px   | Extra small size             |
| `--size-75`                    | 0.75rem   | 12px  | Small size                   |
| `--size-100`                   | 1rem      | 16px  | Default/base size            |
| `--size-125`                   | 1.25rem   | 20px  | Medium-small size            |
| `--size-150`                   | 1.5rem    | 24px  | Medium size                  |
| `--size-200`                   | 2rem      | 32px  | Large size                   |
| `--size-250`                   | 2.5rem    | 40px  | Extra large size             |
| `--size-275`                   | 2.75rem   | 44px  | Touch target size            |
| `--size-300`                   | 3rem      | 48px  | Double extra large           |
| `--size-400`                   | 4rem      | 64px  | Huge size                    |
| `--size-800`                   | 8rem      | 128px | Very large container         |
| `--size-1200`                  | 12rem     | 192px | Large container              |
| `--size-1600`                  | 16rem     | 256px | Extra large container        |
| `--size-2400`                  | 24rem     | 384px | Major container              |
| `--size-2800`                  | 28rem     | 448px | Wide container               |
| `--size-3200`                  | 32rem     | 512px | Very wide container          |
| `--size-4000`                  | 40rem     | 640px | Maximum container            |
| `--size-5600`                  | 56rem     | 896px | Extra wide container         |

### Viewport & Relative Sizes

| Token                       | Value        | Use Case                            |
| --------------------------- | ------------ | ----------------------------------- |
| `--size-viewport-width-full | 100vw        | Full viewport width                 |
| `--size-viewport-height-full` | 100vh      | Full viewport height                |
| `--size-absolute-1`         | 1px          | Absolute pixel value                |
| `--size-absolute-9999`      | 9999px       | Very large absolute value           |
| `--size-content-min`        | min-content  | Minimum content width               |
| `--size-content-fit`        | fit-content  | Fit to content                      |
| `--size-content-max`        | max-content  | Maximum content width               |
| `--size-third`              | 33.33%       | One-third of container              |
| `--size-half`               | 50%          | Half of container                   |
| `--size-full`               | 100%         | Full container                      |
| `--size-double`             | 200%         | Double container size               |

### Component-Specific Sizes

| Token                    | Value   | Use Case                                   |
| ------------------------ | ------- | ------------------------------------------ |
| `--size-search-figure`   | 2.5rem  | TypeaheadSearch and Thumbnail size         |
| `--size-icon-x-small`    | calc()  | Extra small icon (computed)                |
| `--size-icon-small`      | 1rem    | Small icon (font-size-medium)              |
| `--size-icon-medium`     | calc()  | Medium icon (computed)                     |
| `--size-toggle-switch-grip` | calc() | Toggle switch grip size (computed)      |

### Minimum Sizes

Minimum dimensions for interactive elements and components.

| Token                          | Value  | Pixels | Use Case                                |
| ------------------------------ | ------ | ------ | --------------------------------------- |
| `--min-size-interactive-pointer` | 32px | 32px   | Minimum pointer target size (WCAG)      |
| `--min-size-interactive-touch` | 44px   | 44px   | Minimum touch target size (mobile)      |
| `--min-size-search-figure`     | 40px   | 40px   | TypeaheadSearch figure minimum          |
| `--min-size-icon-x-small`      | 10px   | 10px   | Extra small icon minimum                |
| `--min-size-icon-small`        | 14px   | 14px   | Small icon minimum                      |
| `--min-size-icon-medium`       | 18px   | 18px   | Medium icon minimum                     |
| `--min-size-input-binary`      | 20px   | 20px   | Checkbox/radio minimum size             |
| `--min-size-input-chip-clear-button` | 20px | 20px | Chip clear button minimum           |
| `--min-size-toggle-switch-grip` | 18px  | 18px   | Toggle switch grip minimum              |

### Minimum Widths

| Token                             | Value  | Pixels | Use Case                          |
| --------------------------------- | ------ | ------ | --------------------------------- |
| `--min-width-medium`              | 256px  | 256px  | Medium element minimum width      |
| `--min-width-breakpoint-mobile`   | 320px  | 320px  | Mobile breakpoint minimum         |
| `--min-width-breakpoint-tablet`   | 640px  | 640px  | Tablet breakpoint minimum         |
| `--min-width-breakpoint-desktop`  | 1120px | 1120px | Desktop breakpoint minimum        |
| `--min-width-breakpoint-desktop-wide` | 1680px | 1680px | Wide desktop breakpoint     |
| `--min-width-toggle-switch`       | 42px   | 42px   | Toggle switch minimum width       |

### Minimum Heights

| Token                         | Value | Pixels | Use Case                        |
| ----------------------------- | ----- | ------ | ------------------------------- |
| `--min-height-text-area`      | 64px  | 64px   | Textarea minimum height         |
| `--min-height-table-header`   | 40px  | 40px   | Table header minimum height     |
| `--min-height-table-footer`   | 40px  | 40px   | Table footer minimum height     |
| `--min-height-toggle-switch`  | 28px  | 28px   | Toggle switch minimum height    |

### Maximum Widths

| Token                                | Value               | Use Case                            |
| ------------------------------------ | ------------------- | ----------------------------------- |
| `--max-width-base`                   | none                | No maximum width                    |
| `--max-width-breakpoint-mobile`      | 639px               | Mobile maximum (tablet - 1px)       |
| `--max-width-breakpoint-tablet`      | 1119px              | Tablet maximum (desktop - 1px)      |
| `--max-width-breakpoint-desktop`     | 1679px              | Desktop maximum (wide - 1px)        |
| `--max-width-button`                 | 28rem (448px)       | Button maximum width                |

### Maximum Heights

| Token                | Value      | Use Case           |
| -------------------- | ---------- | ------------------ |
| `--max-height-chip`  | 1.375rem   | Chip maximum height |

## Border System

Comprehensive border tokens including widths, styles, radius, and composite borders.

### Border Widths

| Token                             | Value | Use Case                              |
| --------------------------------- | ----- | ------------------------------------- |
| `--border-width-base`             | 1px   | Standard border width                 |
| `--border-width-thick`            | 2px   | Thick border (emphasis)               |
| `--border-width-input-radio--checked` | 6px | Radio button checked inner circle |

### Border Styles

| Token                   | Value  | Use Case           |
| ----------------------- | ------ | ------------------ |
| `--border-style-base`   | solid  | Standard border    |
| `--border-style-dashed` | dashed | Dashed border line |

### Border Radius

Consistent corner rounding for elements.

| Token                   | Value   | Use Case                                 |
| ----------------------- | ------- | ---------------------------------------- |
| `--border-radius-base`  | 2px     | Standard corner radius                   |
| `--border-radius-sharp` | 0       | No rounding (sharp corners)              |
| `--border-radius-pill`  | 9999px  | Fully rounded ends (pill shape)          |
| `--border-radius-circle | 50%     | Perfect circle/ellipse                   |

### Composite Borders

Pre-combined border tokens (width + style + color).

| Token                    | Value                             | Use Case                    |
| ------------------------ | --------------------------------- | --------------------------- |
| `--border-base`          | 1px solid #a2a9b1                 | Standard border             |
| `--border-subtle`        | 1px solid #c8ccd1                 | Subtle/light border         |
| `--border-progressive`   | 1px solid (progressive color)     | Primary action border       |
| `--border-destructive`   | 1px solid (destructive color)     | Destructive action border   |
| `--border-transparent`   | 1px solid transparent             | Invisible border (spacing)  |

### Outline

| Token                         | Value                      | Use Case                                  |
| ----------------------------- | -------------------------- | ----------------------------------------- |
| `--outline-base--focus`       | 1px solid transparent      | Enable Windows high contrast mode on widgets |

## Box Shadow System

Comprehensive shadow system with directional variants and composite shadows.

### Shadow Foundations

Basic shadow building blocks.

| Token                                | Value            | Use Case                    |
| ------------------------------------ | ---------------- | --------------------------- |
| `--box-shadow-inset-small`           | inset 0 0 0 1px  | Small inset shadow          |
| `--box-shadow-inset-medium`          | inset 0 0 0 2px  | Medium inset shadow         |
| `--box-shadow-inset-medium-vertical` | inset 0 -2px 0 0 | Vertical inset shadow       |
| `--box-shadow-outset-small`          | 0 0 0 1px        | Small outset shadow         |
| `--box-shadow-outset-small-top`      | 0 -1px 0 0       | Top-only outset shadow      |
| `--box-shadow-outset-small-bottom`   | 0 1px 0 0        | Bottom-only outset shadow   |
| `--box-shadow-outset-small-start`    | -1px 0 0 0       | Start-side outset shadow    |
| `--box-shadow-outset-medium-below`   | 0 4px 4px 0      | Medium shadow below element |
| `--box-shadow-outset-medium-around`  | 0 0 8px 0        | Medium shadow around element|
| `--box-shadow-outset-large-below`    | 0 4px 8px 0      | Large shadow below element  |
| `--box-shadow-outset-large-around`   | 0 0 16px 0       | Large shadow around element |

### Composite Shadows

Ready-to-use shadow combinations (includes color).

| Token                         | Value                        | Use Case                          |
| ----------------------------- | ---------------------------- | --------------------------------- |
| `--box-shadow-small`          | Small shadow + base color    | Subtle element elevation          |
| `--box-shadow-small-top`      | Small top shadow + color     | Top border shadow                 |
| `--box-shadow-small-bottom`   | Small bottom shadow + color  | Bottom border shadow              |
| `--box-shadow-medium`         | Medium shadow (below+around) | Card/panel elevation              |
| `--box-shadow-large`          | Large shadow (below+around)  | Modal/overlay elevation           |

### Deprecated Shadows

| Token                         | Replacement         | Reason                                  |
| ----------------------------- | ------------------- | --------------------------------------- |
| `--box-shadow-drop-small`     | `--box-shadow-small | Use composite shadow shorthand          |
| `--box-shadow-drop-medium`    | `--box-shadow-medium` | Use composite shadow shorthand        |
| `--box-shadow-drop-xx-large`  | `--box-shadow-large` | For xx-large, use large instead        |

## Animation & Transitions

Timing and animation properties for smooth UI interactions.

### Transition Duration

| Token                        | Value | Use Case                        |
| ---------------------------- | ----- | ------------------------------- |
| `--transition-duration-base` | 100ms | Fast transition (hover, focus)  |
| `--transition-duration-medium` | 250ms | Standard transition             |

### Transition Properties

Properties that should transition.

| Token                                     | Value                                              | Use Case                              |
| ----------------------------------------- | -------------------------------------------------- | ------------------------------------- |
| `--transition-property-base`              | background-color, color, border-color, box-shadow  | Standard interactive transitions      |
| `--transition-property-fade`              | opacity                                            | Fade in/out transitions               |
| `--transition-property-icon`              | color                                              | Icon color transitions                |
| `--transition-property-icon-css-only`     | background-color                                   | CSS-only icon transitions             |
| `--transition-property-toggle-switch-grip` | background-color, border-color, transform         | Toggle switch grip transitions        |

### Transition Timing Functions

Easing curves for transitions.

| Token                                | Value    | Use Case                                   |
| ------------------------------------ | -------- | ------------------------------------------ |
| `--transition-timing-function-system` | ease     | System-initiated transitions               |
| `--transition-timing-function-user`  | ease-out | User-initiated transitions (feels snappier)|

### Animation Delays

Stagger delays for sequential animations.

| Token                      | Value  | Use Case                          |
| -------------------------- | ------ | --------------------------------- |
| `--animation-delay-none`   | 0ms    | No delay (start immediately)      |
| `--animation-delay-medium` | -160ms | Medium stagger delay              |
| `--animation-delay-slow`   | -320ms | Slow stagger delay                |

### Animation Durations

Duration for keyframe animations.

| Token                        | Value  | Use Case                    |
| ---------------------------- | ------ | --------------------------- |
| `--animation-duration-fast`  | 1000ms | Fast animation (1 second)   |
| `--animation-duration-medium` | 1600ms | Medium animation (1.6s)     |
| `--animation-duration-slow`  | 2000ms | Slow animation (2 seconds)  |

### Animation Timing Functions

Easing curves for animations.

| Token                                | Value      | Use Case                       |
| ------------------------------------ | ---------- | ------------------------------ |
| `--animation-timing-function-base`   | linear     | Constant speed animation       |
| `--animation-timing-function-bouncing` | ease-in-out | Bouncing/oscillating animation |

### Animation Properties

| Token                             | Value    | Use Case                     |
| --------------------------------- | -------- | ---------------------------- |
| `--animation-iteration-count-base` | infinite | Loop animation continuously |

## Cursor States

Cursor types for different interaction contexts.

| Token                      | Value        | Use Case                                  |
| -------------------------- | ------------ | ----------------------------------------- |
| `--cursor-base`            | default      | Default cursor                            |
| `--cursor-base--disabled`  | default      | Cursor for disabled elements              |
| `--cursor-base--hover`     | pointer      | Cursor for interactive hover              |
| `--cursor-grab`            | grab         | Cursor for draggable elements             |
| `--cursor-grabbing`        | grabbing     | Cursor while dragging                     |
| `--cursor-help`            | help         | Cursor indicating help available          |
| `--cursor-move`            | move         | Cursor for moveable elements              |
| `--cursor-not-allowed`     | not-allowed  | Cursor for disabled/forbidden actions     |
| `--cursor-resize-nesw`     | nesw-resize  | Cursor for diagonal resize (NE-SW)        |
| `--cursor-resize-nwse`     | nwse-resize  | Cursor for diagonal resize (NW-SE)        |
| `--cursor-text`            | text         | Cursor for text selection                 |
| `--cursor-zoom-in`         | zoom-in      | Cursor for zoom in action                 |
| `--cursor-zoom-out`        | zoom-out     | Cursor for zoom out action                |

## Text Utilities

Text-related utility tokens.

### Text Decoration

| Token                          | Value        | Use Case                  |
| ------------------------------ | ------------ | ------------------------- |
| `--text-decoration-none`       | none         | No text decoration        |
| `--text-decoration-line-through` | line-through | Strikethrough text      |
| `--text-decoration-underline`  | underline    | Underlined text           |

### Text Overflow

| Token                      | Value    | Use Case                                |
| -------------------------- | -------- | --------------------------------------- |
| `--text-overflow-clip`     | clip     | Clip overflowing text                   |
| `--text-overflow-ellipsis` | ellipsis | Show ellipsis (...) for overflow        |

### Text Configuration

| Token              | Value | Use Case                        |
| ------------------ | ----- | ------------------------------- |
| `--tab-size-base`  | 4     | Tab character width (spaces)    |

## Transform Utilities

Transform values for component animations.

| Token                                        | Value           | Use Case                              |
| -------------------------------------------- | --------------- | ------------------------------------- |
| `--transform-checkbox-tick--checked`         | rotate(45deg)   | Checkbox tick rotation                |
| `--transform-progress-indicator-spinner-start` | rotate(-45deg) | Progress spinner start rotation      |
| `--transform-progress-indicator-spinner-end` | rotate(315deg)  | Progress spinner end rotation         |

## Miscellaneous Tokens

Additional utility tokens for various purposes.

### General Opacity

| Token                   | Value | Use Case                  |
| ----------------------- | ----- | ------------------------- |
| `--opacity-base`        | 1     | Fully opaque              |
| `--opacity-medium`      | 0.65  | Medium transparency       |
| `--opacity-low`         | 0.3   | High transparency         |
| `--opacity-transparent` | 0     | Fully transparent         |

### Background Utilities

| Token                           | Value  | Use Case                                  |
| ------------------------------- | ------ | ----------------------------------------- |
| `--background-position-base`    | center | Center background image/gradient          |
| `--background-size-search-figure` | cover | Cover background for search thumbnails   |

### Box Sizing

| Token                | Value      | Use Case                           |
| -------------------- | ---------- | ---------------------------------- |
| `--box-sizing-base`  | border-box | Include padding/border in size     |

### Positioning

| Token                               | Value                  | Use Case                                    |
| ----------------------------------- | ---------------------- | ------------------------------------------- |
| `--position-offset-border-width-base` | -1px (negative)      | Offset to compensate for border             |

### Component-Specific Spacing

Pre-calculated spacing values for specific components.

| Token                                          | Value (computed)  | Use Case                                         |
| ---------------------------------------------- | ----------------- | ------------------------------------------------ |
| `--spacing-horizontal-button`                  | calc()            | Button horizontal padding minus border           |
| `--spacing-horizontal-button-icon-only`        | calc()            | Icon-only button padding minus border            |
| `--spacing-horizontal-button-small-icon-only`  | calc()            | Small icon-only button padding                   |
| `--spacing-horizontal-button-small`            | calc()            | Small button horizontal padding                  |
| `--spacing-horizontal-button-large`            | calc()            | Large button horizontal padding                  |
| `--spacing-horizontal-input-text-two-end-icons` | calc()           | Input spacing with two end icons                 |
| `--spacing-start-typeahead-search-figure`      | 12px              | TypeaheadSearch figure spacing                   |
| `--spacing-toggle-switch-grip-start`           | calc()            | Toggle switch grip start position                |
| `--spacing-toggle-switch-grip-end`             | calc()            | Toggle switch grip end position                  |
| `--spacing-start-typeahead-search-icon`        | calc()            | TypeaheadSearch icon start spacing               |
| `--spacing-typeahead-search-focus-addition`    | calc()            | TypeaheadSearch focus width increase             |

### Component Dimensions

| Token                        | Value (computed) | Use Case                     |
| ---------------------------- | ---------------- | ---------------------------- |
| `--width-toggle-switch`      | calc()           | Toggle switch total width    |
| `--height-toggle-switch`     | calc()           | Toggle switch total height   |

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

Opacity levels for icons and elements. For general opacity tokens, see Miscellaneous Tokens section.

### Icon Opacity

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

## Accent Color

| Token                 | Value | Use Case                      |
| --------------------- | ----- | ----------------------------- |
| `--accent-color-base` | #36c  | Accent/primary emphasis color |

**Note**: For outline tokens, see Border System section.

## Deprecated Tokens

These tokens are deprecated and should not be used for new work.

| Token                        | Replacement              | Reason                                    |
| ---------------------------- | ------------------------ | ----------------------------------------- |
| `--color-base--subtle`       | `--color-subtle`         | Use newer naming convention               |
| `--line-height-xxx-small`    | `--line-height-x-small`  | Old font system                           |
| `--line-height-xx-small`     | `--line-height-small`    | Old font system                           |
| `--box-shadow-drop-small`    | `--box-shadow-small`     | Use composite shadow shorthand            |
| `--box-shadow-drop-medium`   | `--box-shadow-medium`    | Use composite shadow shorthand            |
| `--box-shadow-drop-xx-large` | `--box-shadow-large`     | For xx-large elements, use large instead  |
| `--font-family-sans`         | `--font-family-sans--fallback` | See T247166                         |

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
