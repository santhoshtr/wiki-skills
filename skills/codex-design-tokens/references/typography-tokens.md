# Typography System

Guide to Codex font size and line-height tokens.

## Typography Scale

Codex provides a 7-step typographic scale with paired font-size and line-height tokens designed to work together.

| Token Pair | Font Size       | Line Height     | Rendered Size                    | Use Case |
| ---------- | --------------- | --------------- | -------------------------------- | -------- |
| x-small    | 0.75rem (12px)  | 1.25rem (20px)  | Small labels, captions, metadata |
| small      | 0.875rem (14px) | 1.375rem (22px) | Help text, secondary content     |
| medium     | 1rem (16px)     | 1.625rem (26px) | Body text, paragraphs            |
| large      | 1.125rem (18px) | 1.75rem (28px)  | Larger body text                 |
| x-large    | 1.25rem (20px)  | 1.875rem (30px) | Small headings                   |
| xx-large   | 1.5rem (24px)   | 2.125rem (34px) | Medium headings                  |
| xxx-large  | 1.75rem (28px)  | 2.375rem (38px) | Large headings                   |

## Font Size Tokens

### Usage by Size

**`--font-size-x-small` (0.75rem)**

- Small labels
- Captions
- Metadata
- Badge text
- Always pair with `--line-height-x-small`

```css
.caption {
  font-size: var(--font-size-x-small);
  line-height: var(--line-height-x-small);
}
```

**`--font-size-small` (0.875rem)**

- Secondary body text
- Help text
- Form labels (small)
- Timestamps
- Pair with `--line-height-small`

```css
.help-text {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
}
```

**`--font-size-medium` (1rem) - DEFAULT**

- Primary body text
- Paragraphs
- Default text size
- Most text should use this
- Pair with `--line-height-medium`

```css
body {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

p {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}
```

**`--font-size-large` (1.125rem)**

- Larger body text
- Introduction paragraphs
- Emphasized content
- List items (important)
- Pair with `--line-height-large`

```css
.introduction {
  font-size: var(--font-size-large);
  line-height: var(--line-height-large);
}
```

**`--font-size-x-large` (1.25rem)**

- Small headings
- Subheadings
- Section titles
- Pair with `--line-height-x-large`

```css
h4,
h5 {
  font-size: var(--font-size-x-large);
  line-height: var(--line-height-x-large);
}
```

**`--font-size-xx-large` (1.5rem)**

- Medium headings
- Main section titles
- Important headings
- Pair with `--line-height-xx-large`

```css
h3 {
  font-size: var(--font-size-xx-large);
  line-height: var(--line-height-xx-large);
}
```

**`--font-size-xxx-large` (1.75rem)**

- Large headings
- Main page title
- Most prominent heading
- Pair with `--line-height-xxx-large`

```css
h1,
h2 {
  font-size: var(--font-size-xxx-large);
  line-height: var(--line-height-xxx-large);
}
```

## Line Height Tokens

Line heights are pre-calculated to provide good readability at each font size:

- Smaller text gets relatively larger line height
- Larger text gets proportionally smaller line height
- All values are pre-tested for readability

### Pairing Line Heights with Font Sizes

**ALWAYS pair font-size and line-height together:**

```css
/* ✓ Correct pairing */
.body-text {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

/* ✗ Don't mix sizes */
.body-text {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-large); /* Wrong! */
}
```

### Line Height Reference Table

| Token                     | Value    | Pixels | Pairs With              |
| ------------------------- | -------- | ------ | ----------------------- |
| `--line-height-x-small`   | 1.25rem  | 20px   | `--font-size-x-small`   |
| `--line-height-small`     | 1.375rem | 22px   | `--font-size-small`     |
| `--line-height-medium`    | 1.625rem | 26px   | `--font-size-medium`    |
| `--line-height-large`     | 1.75rem  | 28px   | `--font-size-large`     |
| `--line-height-x-large`   | 1.875rem | 30px   | `--font-size-x-large`   |
| `--line-height-xx-large`  | 2.125rem | 34px   | `--font-size-xx-large`  |
| `--line-height-xxx-large` | 2.375rem | 38px   | `--font-size-xxx-large` |

## Special Typography Token

**`--line-height-content` (1.625)**

Use only for **user-generated content** from external sources:

```css
.user-comment {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-content);
}

.article-body {
  line-height: var(--line-height-content);
}
```

This token is designed for prose-like content where you want generous line spacing.

## Font Family System

Codex provides a comprehensive font family system with 9 tokens covering different typeface categories. Each token includes carefully crafted fallback chains for maximum compatibility.

### System Sans-Serif Fonts

**`--font-family-system-sans` (Primary)**

The primary font family for most UI elements. Uses native system fonts for optimal performance and familiarity.

```css
.app-interface {
  font-family: var(--font-family-system-sans);
}
```

**Stack:** `-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Inter, Helvetica, Arial, sans-serif`

**`--font-family-sans` (Alias)**

Alias for `--font-family-system-sans`. Use this for general sans-serif text.

```css
.content-text {
  font-family: var(--font-family-sans);
}
```

**`--font-family-sans--fallback`**

Fallback sans-serif stack without system fonts. Useful for environments where system fonts may not be available.

```css
.legacy-support {
  font-family: var(--font-family-sans--fallback);
}
```

**Stack:** `Helvetica, Arial, sans-serif`

### Serif Fonts

**`--font-family-serif`**

Traditional serif font stack for formal content, articles, or print-like interfaces.

```css
.article-content {
  font-family: var(--font-family-serif);
}
```

**Stack:** `'Linux Libertine', 'Georgia', 'Times', 'Source Serif Pro', serif`

**When to use:**
- Long-form reading content
- Article bodies
- Literary or formal contexts
- Print-style layouts

**`--font-family-serif--fallback`**

Fallback serif stack with more common fonts.

```css
.article-fallback {
  font-family: var(--font-family-serif--fallback);
}
```

**Stack:** `Georgia, Times, serif`

### Monospace Fonts

**`--font-family-monospace`**

Monospace font stack for code, technical content, and fixed-width text.

```css
.code-block {
  font-family: var(--font-family-monospace);
}
```

**Stack:** `'Menlo', 'Consolas', 'Liberation Mono', 'Fira Code', 'Courier New', monospace`

**Common uses:**
- Code snippets and blocks
- Terminal output
- Data tables requiring alignment
- Technical documentation

**`--font-family-monospace--fallback`**

Fallback monospace stack.

```css
.code-fallback {
  font-family: var(--font-family-monospace--fallback);
}
```

**Stack:** `monospace, monospace` (double declaration prevents browser font-size issues)

### Special Purpose Fonts

**`--font-family-heading`**

Dedicated font for headings. Currently uses the same stack as system-sans but allows for future customization.

```css
h1, h2, h3 {
  font-family: var(--font-family-heading);
}
```

**When to use:**
- All heading levels (h1-h6)
- Section titles
- Card headers
- Dialog titles

**`--font-family-base`**

Base font family token, typically same as system-sans. Use this as the default for body text.

```css
body {
  font-family: var(--font-family-base);
}
```

### Font Family Selection Guide

| Context | Recommended Token | Rationale |
|---------|------------------|-----------|
| Body text | `--font-family-base` | Default for all content |
| UI controls | `--font-family-system-sans` | Native system feel |
| Headings | `--font-family-heading` | Semantic separation |
| Articles | `--font-family-serif` | Readability for long-form |
| Code | `--font-family-monospace` | Fixed-width alignment |
| Legacy support | `*--fallback` variants | Maximum compatibility |

## Font Weight Scale

Codex provides 5 font weight tokens following standard CSS weight values from 100 (thin) to 700 (bold).

### Weight Token Reference

**`--font-weight-hairline` (100)**

Ultra-thin weight for decorative purposes or very large text.

```css
.hero-display {
  font-size: var(--font-size-xxx-large);
  font-weight: var(--font-weight-hairline);
}
```

**Use cases:**
- Large display text (60px+)
- Decorative headers
- Minimalist designs

**Caution:** May not render well at small sizes or on low-resolution displays.

**`--font-weight-light` (300)**

Light weight for subtle emphasis or secondary content.

```css
.subtitle {
  font-size: var(--font-size-large);
  font-weight: var(--font-weight-light);
}
```

**Use cases:**
- Subtitles and subheadings
- Secondary descriptions
- Captions
- Pull quotes

**Pairing:** Works well with font-size-large or larger.

**`--font-weight-normal` (400)**

Default weight for body text and most UI elements.

```css
body {
  font-weight: var(--font-weight-normal);
}
```

**Use cases:**
- Body text
- Default UI text
- Form inputs
- Most interface elements

**`--font-weight-semibold` (600)**

Semi-bold weight for moderate emphasis without full bold.

```css
.label-emphasized {
  font-weight: var(--font-weight-semibold);
}
```

**Use cases:**
- Form labels requiring emphasis
- Navigation items
- Tab labels
- Card titles
- Medium-priority CTAs

**`--font-weight-bold` (700)**

Bold weight for strong emphasis and primary headings.

```css
h1, h2, h3 {
  font-weight: var(--font-weight-bold);
}

.primary-button {
  font-weight: var(--font-weight-bold);
}
```

**Use cases:**
- All heading levels
- Primary buttons
- Strong emphasis in text
- Alert titles
- Active navigation states

### Font Weight Pairing Recommendations

| Font Size | Recommended Weight | Alternative |
|-----------|-------------------|-------------|
| `xxx-large` (32px) | `normal` or `hairline` | `light` for subtitles |
| `xx-large` (28px) | `normal` or `semibold` | `bold` for emphasis |
| `x-large` (24px) | `normal` or `semibold` | `bold` for headings |
| `large` (20px) | `normal` or `semibold` | `light` for secondary |
| `medium` (16px) | `normal` | `semibold` for emphasis |
| `small` (14px) | `normal` | `semibold` for labels |
| `x-small` (12px) | `normal` | `semibold` only if needed |

### Complete Typography Example

```css
/* Hero section */
.hero-title {
  font-family: var(--font-family-heading);
  font-size: var(--font-size-xxx-large);
  font-weight: var(--font-weight-hairline);
  line-height: var(--line-height-heading);
}

.hero-subtitle {
  font-family: var(--font-family-sans);
  font-size: var(--font-size-large);
  font-weight: var(--font-weight-light);
  line-height: var(--line-height-medium);
}

/* Article content */
.article-heading {
  font-family: var(--font-family-heading);
  font-size: var(--font-size-xx-large);
  font-weight: var(--font-weight-bold);
  line-height: var(--line-height-heading);
}

.article-body {
  font-family: var(--font-family-serif);
  font-size: var(--font-size-medium);
  font-weight: var(--font-weight-normal);
  line-height: var(--line-height-content);
}

/* Code blocks */
.code-snippet {
  font-family: var(--font-family-monospace);
  font-size: var(--font-size-small);
  font-weight: var(--font-weight-normal);
  line-height: var(--line-height-small);
}

/* UI elements */
.button-primary {
  font-family: var(--font-family-system-sans);
  font-size: var(--font-size-medium);
  font-weight: var(--font-weight-bold);
}

.form-label {
  font-family: var(--font-family-system-sans);
  font-size: var(--font-size-small);
  font-weight: var(--font-weight-semibold);
}
```

### Accessibility Considerations

**Font Weight and Readability:**
- Avoid using `hairline` or `light` weights below 18px
- Ensure sufficient contrast between text and background
- Test font weight legibility across different displays
- Consider using `semibold` instead of `bold` for better readability at smaller sizes

**Cross-Platform Consistency:**
- System fonts may render weights differently across platforms
- Test critical UI elements on macOS, Windows, and Linux
- Use fallback font families to maintain consistency
- Consider how font rendering affects perceived weight

## Heading Hierarchy

Recommended heading structure using typography tokens:

```html
<h1>Main Title</h1>
<!-- font-size-xxx-large -->
<h2>Section Title</h2>
<!-- font-size-xxx-large -->
<h3>Subsection</h3>
<!-- font-size-xx-large -->
<h4>Minor Heading</h4>
<!-- font-size-x-large -->
<h5>Small Heading</h5>
<!-- font-size-x-large -->
```

```css
h1,
h2 {
  font-size: var(--font-size-xxx-large);
  line-height: var(--line-height-xxx-large);
  color: var(--color-emphasized);
  margin: 2rem 0 1rem 0;
}

h3 {
  font-size: var(--font-size-xx-large);
  line-height: var(--line-height-xx-large);
  color: var(--color-base);
  margin: 1.5rem 0 0.75rem 0;
}

h4,
h5 {
  font-size: var(--font-size-x-large);
  line-height: var(--line-height-x-large);
  color: var(--color-base);
  margin: 1rem 0 0.5rem 0;
}
```

## Body Text Structure

Standard paragraph hierarchy:

```css
body {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
}

p {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  margin: 0 0 1rem 0;
}

p.lead {
  font-size: var(--font-size-large);
  line-height: var(--line-height-large);
  color: var(--color-subtle);
}

small {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
}

.caption {
  font-size: var(--font-size-x-small);
  line-height: var(--line-height-x-small);
  color: var(--color-placeholder);
}
```

## Form Label & Input Typography

```css
label {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-base);
  display: block;
  margin-bottom: 0.5rem;
}

input,
textarea,
select {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
}

.form-help-text {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
  margin-top: 0.25rem;
}

.form-error-message {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-error);
}
```

## Navigation Typography

```css
.primary-nav {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

.secondary-nav {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
}

.breadcrumb {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
}
```

## Button Typography

```css
button,
.button {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: bold;
}

.button-small {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
}

.button-large {
  font-size: var(--font-size-large);
  line-height: var(--line-height-large);
}
```

## List Typography

```css
ul,
ol {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

li {
  margin-bottom: 0.5rem;
}

.list-item-meta {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
}
```

## Card & Block Typography

```css
.card-title {
  font-size: var(--font-size-x-large);
  line-height: var(--line-height-x-large);
  color: var(--color-base);
  margin: 0 0 0.5rem 0;
}

.card-subtitle {
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
  margin: 0;
}

.card-body {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}
```

## Code & Monospace

Codex doesn't specify monospace tokens, but use semantic typography tokens for code:

```css
code {
  font-family: monospace;
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  background-color: var(--background-color-neutral-subtle);
  padding: 0.25rem 0.5rem;
  border-radius: 2px;
}

pre {
  font-family: monospace;
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  background-color: var(--background-color-neutral);
  padding: 1rem;
  overflow-x: auto;
}
```

## Responsive Typography

Scale typography for different screen sizes using CSS variables:

```css
/* Large screens - use base scale */
body {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

h1 {
  font-size: var(--font-size-xxx-large);
  line-height: var(--line-height-xxx-large);
}

/* Small screens - reduce by one level */
@media (max-width: 768px) {
  body {
    font-size: var(--font-size-small);
    line-height: var(--line-height-small);
  }

  h1 {
    font-size: var(--font-size-xx-large);
    line-height: var(--line-height-xx-large);
  }

  h2 {
    font-size: var(--font-size-x-large);
    line-height: var(--line-height-x-large);
  }
}
```

## Accessibility Notes

- **Line height improves readability**: Proper line-height aids users with dyslexia
- **Size scaling helps low-vision users**: Different sizes support zoom levels
- **All pairs tested**: Font-size/line-height pairs tested for readability
- **Don't use 1:1 sizing**: Never use `font-size: 2rem; line-height: 2rem;` (no breathing room)
- **Prefer tokens**: Using tokens ensures consistency with WCAG guidelines

## Quick Reference

| Need                  | Token Pair                                          |
| --------------------- | --------------------------------------------------- |
| Small label or tag    | `--font-size-x-small` + `--line-height-x-small`     |
| Help text, caption    | `--font-size-small` + `--line-height-small`         |
| Body text, paragraphs | `--font-size-medium` + `--line-height-medium`       |
| Lead paragraph        | `--font-size-large` + `--line-height-large`         |
| Subheading            | `--font-size-x-large` + `--line-height-x-large`     |
| Section title         | `--font-size-xx-large` + `--line-height-xx-large`   |
| Main heading          | `--font-size-xxx-large` + `--line-height-xxx-large` |
| User content          | Any size + `--line-height-content`                  |

---

Always remember: **Font size and line height must be paired together** for best results. Never mix sizes from different pairs.
