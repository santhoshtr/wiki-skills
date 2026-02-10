# Color System Guide

Comprehensive guide to Codex color tokens and how to use them effectively.

## Color Philosophy

The Codex design system uses semantic colors that describe purpose rather than values:

- **Progressive (Blue #36c)**: Primary actions, main CTAs, interactive elements
- **Destructive (Red #bf3c2c)**: Dangerous actions, delete operations, warnings
- **Neutral/Base (Gray)**: Secondary actions, text, backgrounds
- **Status Colors**: Error, warning, success, notice for feedback

This semantic approach ensures:

- Accessibility through tested color contrast
- Consistent interaction patterns
- Automatic dark mode support
- Clear visual hierarchy

## Text Color System

### Primary Text Colors

**`--color-base` (#202122)**

- Default text color for body content
- Use for all primary readable text
- Example: paragraph text, list items

**`--color-base--hover` (#404244)**

- Hover state for base text color
- Use when base-colored text becomes interactive
- Provides subtle feedback on hover
- Example: interactive labels, clickable metadata

**`--color-emphasized` (#101418)**

- Darker, stronger text
- Use for headings, bold text
- Use when you need more visual weight

**`--color-subtle` (#54595d)**

- Secondary text color
- Use for metadata, timestamps, help text
- Lighter than base for visual hierarchy

**`--color-disabled` (#a2a9b1)**

- For disabled/unavailable text
- Used on disabled form inputs, buttons
- Signifies element is not interactive

### Inverted Colors (Light text on dark)

**`--color-inverted` (#fff)**

- White text for dark backgrounds
- Use on primary buttons, dark cards
- Changes in dark mode

**`--color-inverted-fixed` (#fff)**

- White text that never changes
- Use only when text must stay white in all modes
- Rare use case

### Special Text Colors

**`--color-placeholder` (#72777d)**

- Placeholder text in inputs
- Use in input::placeholder selectors

## Link Color System

Links have their own color hierarchy with visited states:

### Default Links (Progressive)

```css
a {
  color: var(--color-link); /* #36c - blue */
}

a:hover {
  color: var(--color-link--hover); /* #3056a9 - darker blue */
}

a:active {
  color: var(--color-link--active); /* #233566 - very dark blue */
}

a:focus {
  outline: 2px solid var(--color-link--focus); /* #36c */
}

a:visited {
  color: var(--color-link--visited); /* #6a60b0 - purple */
}
```

### Destructive Links (Red Links for new/unsafe content)

Used for links that lead to new or potentially unsafe content:

```css
a.link-red {
  color: var(--color-link-red); /* #bf3c2c - red */
}

a.link-red:hover {
  color: var(--color-link-red--hover); /* #9f3526 */
}

a.link-red:visited {
  color: var(--color-link-red--visited); /* #9f5555 - muted red */
}
```

## Interactive Color States

Every interactive color token has state variants:

### State Pattern

Each semantic color follows this pattern:

```
--color-[semantic]               /* Base state */
--color-[semantic]--hover        /* Hover state */
--color-[semantic]--active       /* Active/pressed state */
--color-[semantic]--focus        /* Focus indicator */
```

### Progressive (Blue) Interactive

| State  | Token                         | Value   | Use Case                    |
| ------ | ----------------------------- | ------- | --------------------------- |
| Base   | `--color-progressive`         | #36c    | Default interactive element |
| Hover  | `--color-progressive--hover`  | #3056a9 | User hovers over element    |
| Active | `--color-progressive--active` | #233566 | User clicks/presses element |
| Focus  | `--color-progressive--focus`  | #36c    | Keyboard focus indicator    |

**Example**: Interactive text that changes on interaction

```css
.interactive-text {
  color: var(--color-progressive);
}

.interactive-text:hover {
  color: var(--color-progressive--hover);
}

.interactive-text:active {
  color: var(--color-progressive--active);
}

.interactive-text:focus-visible {
  outline: 2px solid var(--color-progressive--focus);
}
```

### Destructive (Red) Interactive

| State  | Token                         | Value   | Use Case                   |
| ------ | ----------------------------- | ------- | -------------------------- |
| Base   | `--color-destructive`         | #bf3c2c | Dangerous action indicator |
| Hover  | `--color-destructive--hover`  | #9f3526 | Hover state                |
| Active | `--color-destructive--active` | #612419 | Pressed state              |
| Focus  | `--color-destructive--focus`  | #36c    | Focus (uses blue)          |

**Example**: Delete button with states

```css
.delete-button {
  color: var(--color-destructive);
}

.delete-button:hover {
  color: var(--color-destructive--hover);
}

.delete-button:active {
  color: var(--color-destructive--active);
}
```

## Background Color System

### Base Backgrounds

**`--background-color-base` (#fff)**

- Main page/container background
- Use for content areas
- Changes in dark mode to #121417

**`--background-color-neutral` (#eaecf0)**

- Secondary surface color
- Use for cards, panels, sections
- Slightly darker than base

**`--background-color-neutral-subtle` (#f8f9fa)**

- Subtle background tint
- Use for subtle section backgrounds
- Very close to base color

### Interactive Button Backgrounds

**Progressive Button**

```css
.button-primary {
  background-color: var(--background-color-progressive); /* #36c */
  color: var(--color-inverted);
}

.button-primary:hover {
  background-color: var(--background-color-progressive--hover);
}

.button-primary:active {
  background-color: var(--background-color-progressive--active);
}
```

**Destructive Button**

```css
.button-destructive {
  background-color: var(--background-color-destructive); /* #bf3c2c */
  color: var(--color-inverted);
}

.button-destructive:hover {
  background-color: var(--background-color-destructive--hover);
}

.button-destructive:active {
  background-color: var(--background-color-destructive--active);
}
```

### Subtle (Light) Backgrounds

Used for less prominent content or hover states:

**Progressive Subtle**

```css
.card-highlight {
  background-color: var(
    --background-color-progressive-subtle
  ); /* #e8eeff - light blue */
}

.card-highlight:hover {
  background-color: var(
    --background-color-progressive-subtle--hover
  ); /* #d9e2ff */
}
```

**Destructive Subtle**

```css
.warning-section {
  background-color: var(
    --background-color-destructive-subtle
  ); /* #ffe9e5 - light red */
}
```

### Status Backgrounds

For feedback and validation messages:

**Error States**

```css
.input-error {
  border-color: var(--border-color-error);
  background-color: var(--background-color-error-subtle); /* #ffe9e5 */
}

.error-message {
  color: var(--color-error); /* #bf3c2c */
  background-color: var(--background-color-error-subtle);
}
```

**Warning States**

```css
.warning-banner {
  background-color: var(--background-color-warning-subtle); /* #fdf2d5 */
  color: var(--color-warning); /* #886425 */
}
```

**Success States**

```css
.success-banner {
  background-color: var(--background-color-success-subtle); /* #dff2eb */
  color: var(--color-success); /* #177860 */
}
```

### Disabled Backgrounds

For disabled/inactive elements:

```css
.button:disabled {
  background-color: var(--background-color-disabled); /* #dadde3 */
  color: var(--color-disabled);
}

.input:disabled {
  background-color: var(--background-color-disabled-subtle); /* #eaecf0 */
}
```

## Border Color System

### Base Borders

**Standard Border**

```css
.card {
  border: 1px solid var(--border-color-base); /* #a2a9b1 */
}
```

**Emphasized Border** (Stronger, darker)

```css
.important-section {
  border: 2px solid var(--border-color-emphasized); /* #202122 */
}
```

**Subtle Border** (Lighter)

```css
.light-divider {
  border: 1px solid var(--border-color-subtle); /* #c8ccd1 */
}
```

### Interactive Borders

Borders that change on interaction:

```css
.text-input {
  border: 1px solid var(--border-color-interactive); /* #72777d */
  background-color: var(--background-color-interactive-subtle);
}

.text-input:hover {
  border-color: var(--border-color-interactive--hover); /* #27292d - darker */
}

.text-input:active,
.text-input:focus {
  border-color: var(--border-color-progressive--focus); /* #36c - blue */
}
```

### Input-Specific Borders

Form elements use specialized input border tokens:

```css
input {
  border-color: var(--border-color-input--hover);
}

input:focus {
  border-color: var(--border-color-input-binary--focus); /* #36c */
}
```

### Progressive & Destructive Borders

```css
.progressive-border {
  border-color: var(--border-color-progressive); /* #6485d1 */
}

.progressive-border:hover {
  border-color: var(--border-color-progressive--hover); /* #3056a9 */
}

.destructive-border {
  border-color: var(--border-color-destructive); /* #f54739 */
}
```

## Icon Color System

Semantic colors for icon usage:

```css
.icon-error {
  color: var(--color-icon-error); /* #f54739 */
}

.icon-warning {
  color: var(--color-icon-warning); /* #ab7f2a */
}

.icon-success {
  color: var(--color-icon-success); /* #099979 */
}

.icon-notice {
  color: var(--color-icon-notice); /* #72777d */
}
```

## Content State Colors

For highlighting content changes in diffs or edit views:

```css
.content-added {
  background-color: var(
    --background-color-content-added
  ); /* #a3d3ff - light blue */
  border-color: var(--border-color-content-added);
}

.content-removed {
  background-color: var(
    --background-color-content-removed
  ); /* #ffe49c - light yellow */
  border-color: var(--border-color-content-removed);
}
```

## Dark Mode Behavior

### Automatic Token Switching

Most color tokens automatically change in dark mode. Examples:

| Token                     | Light Mode | Dark Mode |
| ------------------------- | ---------- | --------- |
| `--background-color-base` | #fff       | #121417   |
| `--color-base`            | #202122    | #eaecf0   |
| `--border-color-base`     | #a2a9b1    | #595959   |

No code changes needed—tokens handle mode switching.

### Fixed Tokens (Don't Change)

Some tokens stay the same in both modes:

- `--color-inverted-fixed` (always #fff)
- `--background-color-base-fixed` (always #fff)
- `--border-color-inverted-fixed` (always #fff)

Use these only when an element must not change in dark mode.

### Testing Dark Mode

```css
/* Browser DevTools: Rendering tab → Emulate CSS media feature prefers-color-scheme */
/* Or use this media query to test */
@media (prefers-color-scheme: dark) {
  body {
    /* Dark mode styles automatically applied via token changes */
  }
}
```

## Color Contrast & Accessibility

All Codex color tokens are pre-tested for WCAG accessibility:

- ✅ Text/background combinations meet WCAG AA
- ✅ Interactive states provide sufficient contrast
- ✅ Disabled states are distinguishable
- ✅ Color is not the only means of conveying information

**Best Practice**: Always use semantic tokens for contrast-sensitive elements. Never override with hardcoded colors.

```css
/* ✓ Good - meets accessibility standards */
.button {
  background-color: var(--background-color-progressive);
  color: var(--color-inverted);
}

/* ✗ Bad - may not meet standards */
.button {
  background-color: #0000ff;
  color: #999999;
}
```

## Quick Reference by Use Case

### I need to style...

**Primary buttons/CTAs**

- Background: `--background-color-progressive`
- Text: `--color-inverted`
- Hover: `--background-color-progressive--hover`

**Secondary/quiet buttons**

- Background: `--background-color-interactive`
- Text: `--color-base`
- Hover: `--background-color-interactive--hover`

**Delete/destructive buttons**

- Background: `--background-color-destructive`
- Text: `--color-inverted`
- Hover: `--background-color-destructive--hover`

**Text content**

- Color: `--color-base` (primary), `--color-subtle` (secondary)

**Links**

- Color: `--color-link`, `--color-link--visited`

**Form inputs**

- Background: `--background-color-interactive-subtle`
- Border: `--border-color-input-*`

**Cards/panels**

- Background: `--background-color-neutral`
- Border: `--border-color-subtle`

**Error states**

- Border: `--border-color-error`
- Background: `--background-color-error-subtle`
- Text: `--color-error`

**Warning states**

- Background: `--background-color-warning-subtle`
- Icon: `--color-icon-warning`

**Success states**

- Background: `--background-color-success-subtle`
- Icon: `--color-icon-success`

**Disabled elements**

- Background: `--background-color-disabled`
- Text: `--color-disabled`
- Border: `--border-color-disabled`

---

For complete token list, see `references/tokens-complete.md`.
For component examples, see `references/component-patterns.md`.
