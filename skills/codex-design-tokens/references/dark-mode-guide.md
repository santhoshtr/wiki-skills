# Dark Mode Implementation Guide

Complete guide to implementing automatic dark mode with Codex design tokens.

## How Dark Mode Works

Codex uses CSS media queries to automatically switch colors based on the user's system preference or browser setting:

```html
<!-- Light mode tokens (always loaded) -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-root.css"
/>

<!-- Dark mode tokens (conditional - only when dark mode is active) -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-mode-dark.css"
  media="( prefers-color-scheme: dark )"
/>
```

**How it works:**

1. Light mode stylesheet loads first with default values
2. When OS/browser is in dark mode, dark mode stylesheet loads
3. Dark mode tokens override light mode values
4. All CSS custom properties automatically use correct values
5. **No JavaScript needed**

## Setup Instructions

### CDN Approach (Recommended for Quick Start)

```html
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My App with Codex Tokens</title>

    <!-- Light mode tokens -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-root.css"
    />

    <!-- Dark mode tokens (conditional) -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-mode-dark.css"
      media="( prefers-color-scheme: dark )"
    />

    <style>
      body {
        background-color: var(--background-color-base);
        color: var(--color-base);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
          sans-serif;
        margin: 0;
        padding: 1rem;
      }
    </style>
  </head>
  <body>
    <h1>Hello, Dark Mode!</h1>
    <p>This page automatically switches between light and dark colors.</p>
  </body>
</html>
```

### NPM Approach (Build Tools)

If using a build tool (Webpack, Vite, etc.):

```javascript
// In your main CSS or JavaScript
// Light mode (imported first)
import "@wikimedia/codex-design-tokens/theme-wikimedia-ui-root.css";

// Dark mode (loaded conditionally)
import "@wikimedia/codex-design-tokens/theme-wikimedia-ui-mode-dark.css";
```

Or in CSS:

```css
/* Light mode (always loaded) */
@import url("./node_modules/@wikimedia/codex-design-tokens/theme-wikimedia-ui-root.css");

/* Dark mode (conditional, only when prefers-color-scheme: dark) */
@import url("./node_modules/@wikimedia/codex-design-tokens/theme-wikimedia-ui-mode-dark.css")
  only screen and (prefers-color-scheme: dark);
```

## Token Behavior in Dark Mode

### Tokens That Change

Most color tokens automatically change in dark mode. Examples:

| Token                         | Light Mode | Dark Mode |
| ----------------------------- | ---------- | --------- |
| `--background-color-base`     | #fff       | #121417   |
| `--color-base`                | #202122    | #eaecf0   |
| `--background-color-neutral`  | #eaecf0    | #2f3133   |
| `--border-color-base`         | #a2a9b1    | #595959   |
| `--background-color-inverted` | #101418    | #fff      |

**Your code automatically gets these changes** when using token variables:

```css
/* This works perfectly in both light and dark modes */
body {
  background-color: var(--background-color-base); /* Auto-switches */
  color: var(--color-base); /* Auto-switches */
}
```

### Tokens That DON'T Change

Some tokens are "fixed" - they never change between modes:

| Token                           | Both Modes | Use Case                             |
| ------------------------------- | ---------- | ------------------------------------ |
| `--color-inverted-fixed`        | #fff       | Text that must be white always       |
| `--background-color-base-fixed` | #fff       | Background that must be white always |
| `--border-color-inverted-fixed` | #fff       | Border that must be white always     |

Use these only when an element must not change in dark mode:

```css
/* This button stays white in both modes */
.white-button {
  background-color: var(--background-color-base-fixed); /* Never changes */
  color: #000; /* Don't use this! Use token instead */
}
```

## Testing Dark Mode

### Browser DevTools (Chrome/Edge)

1. Open DevTools (F12)
2. Press Ctrl+Shift+P (or Cmd+Shift+P on Mac)
3. Type "prefers-color-scheme"
4. Select "Emulate CSS media feature prefers-color-scheme"
5. Choose "dark" or "light"

### Browser DevTools (Firefox)

1. Type `about:config` in address bar
2. Search for `ui.systemUsesDarkTheme`
3. Set to `1` for dark mode, `0` for light mode

### System Settings

- **Windows**: Settings → Personalization → Colors → Dark
- **macOS**: System Preferences → General → Dark
- **Linux**: Depends on desktop environment

### Testing Both Modes

When building components, always test both modes:

```css
/* Good practice: test in both modes */
.my-component {
  background-color: var(--background-color-base);
  color: var(--color-base);
  border: 1px solid var(--border-color-subtle);
}

/* Check contrast in both modes! */
```

## Common Dark Mode Issues & Fixes

### Issue 1: Hardcoded Colors Override Tokens

**Problem:**

```css
/* ✗ This hardcoded color doesn't change in dark mode */
.button {
  background-color: #0033cc; /* Always blue, broken in dark mode */
  color: #ffffff; /* Hard to read in light mode */
}
```

**Solution:**

```css
/* ✓ Use tokens instead */
.button {
  background-color: var(--background-color-progressive);
  color: var(--color-inverted);
}
```

### Issue 2: Missing Dark Mode Stylesheet

**Problem:**

```html
<!-- ✗ Only light mode loads, dark mode is ignored -->
<link rel="stylesheet" href="...theme-wikimedia-ui-root.css" />
<!-- Missing dark mode stylesheet! -->
```

**Solution:**

```html
<!-- ✓ Include both stylesheets -->
<link rel="stylesheet" href="...theme-wikimedia-ui-root.css" />
<link
  rel="stylesheet"
  href="...theme-wikimedia-ui-mode-dark.css"
  media="( prefers-color-scheme: dark )"
/>
```

### Issue 3: Media Query Syntax Error

**Problem:**

```html
<!-- ✗ Wrong media query syntax -->
<link rel="stylesheet" href="...dark.css" media="prefers-color-scheme: dark" />
```

**Solution:**

```html
<!-- ✓ Correct media query with parentheses -->
<link
  rel="stylesheet"
  href="...dark.css"
  media="( prefers-color-scheme: dark )"
/>
```

### Issue 4: Stylesheet Load Order

**Problem:**

```html
<!-- ✗ Dark mode loads first (will be overridden) -->
<link rel="stylesheet" href="...theme-wikimedia-ui-mode-dark.css" />
<link rel="stylesheet" href="...theme-wikimedia-ui-root.css" />
```

**Solution:**

```html
<!-- ✓ Light mode first, then dark mode conditional -->
<link rel="stylesheet" href="...theme-wikimedia-ui-root.css" />
<link
  rel="stylesheet"
  href="...theme-wikimedia-ui-mode-dark.css"
  media="( prefers-color-scheme: dark )"
/>
```

## Advanced: Manual Mode Toggle (JavaScript)

For apps that let users manually toggle dark/light mode:

```html
<button id="theme-toggle">Toggle Dark Mode</button>

<script>
  const button = document.getElementById("theme-toggle");

  button.addEventListener("click", () => {
    const isDark =
      document.documentElement.getAttribute("data-theme") === "dark";
    const newTheme = isDark ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", newTheme);
    localStorage.setItem("theme", newTheme);
  });

  // Restore saved preference on load
  const saved = localStorage.getItem("theme");
  if (saved) {
    document.documentElement.setAttribute("data-theme", saved);
  }
</script>

<style>
  :root {
    --data-theme: light;
  }

  :root[data-theme="dark"] {
    color-scheme: dark;
  }

  :root[data-theme="light"] {
    color-scheme: light;
  }
</style>
```

Then style based on the data attribute:

```css
body {
  background-color: var(--background-color-base);
  color: var(--color-base);
}

/* Manual dark mode can supplement automatic system preference */
:root[data-theme="dark"] body {
  /* Tokens automatically apply dark values */
}
```

## MediaWiki Integration

### For MediaWiki Skins

Include tokens in your skin's resources:

```php
$wgResourceModules['skin.mysite'] = [
  'styles' => [
    'path/to/theme-wikimedia-ui-root.css',
    'path/to/theme-wikimedia-ui-mode-dark.css' => ['media' => 'screen and (prefers-color-scheme: dark)'],
    'skin.css',
  ],
];
```

### For MediaWiki Extensions

```php
$wgResourceModules['ext.myext'] = [
  'styles' => [
    // Include Codex tokens
    'path/to/codex-design-tokens/theme-wikimedia-ui-root.css',
    'path/to/codex-design-tokens/theme-wikimedia-ui-mode-dark.css' => ['media' => 'screen and (prefers-color-scheme: dark)'],
    // Your extension styles
    'ext.myext.css',
  ],
];
```

### In Less Files (MediaWiki)

Import tokens as Less variables:

```less
@import "path/to/codex-design-tokens/theme-wikimedia-ui.less";

.my-component {
  background-color: @background-color-base;
  color: @color-base;
  border: 1px solid @border-color-subtle;
}
```

## Verification Checklist

Before deploying your dark mode implementation:

- [ ] Both stylesheets are linked in correct order
- [ ] Media query syntax is correct: `media="( prefers-color-scheme: dark )"`
- [ ] All colors use tokens (no hardcoded hex values)
- [ ] Tested in browser DevTools dark mode emulation
- [ ] Tested on actual OS dark mode setting
- [ ] Contrast is acceptable in both modes
- [ ] All text is readable in both modes
- [ ] Links are distinguishable in both modes
- [ ] Buttons are clearly clickable in both modes
- [ ] Form inputs are visible in both modes
- [ ] Focus states work in both modes

## Example: Complete Page with Dark Mode

```html
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Complete Dark Mode Example</title>

    <!-- Codex design tokens -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-root.css"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@wikimedia/codex-design-tokens/theme-wikimedia-ui-mode-dark.css"
      media="( prefers-color-scheme: dark )"
    />

    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        background-color: var(--background-color-base);
        color: var(--color-base);
        font-size: var(--font-size-medium);
        line-height: var(--line-height-medium);
        padding: 2rem;
      }

      h1 {
        font-size: var(--font-size-xxx-large);
        line-height: var(--line-height-xxx-large);
        margin-bottom: 1rem;
        color: var(--color-emphasized);
      }

      p {
        margin-bottom: 1rem;
        color: var(--color-base);
      }

      .button {
        background-color: var(--background-color-progressive);
        color: var(--color-inverted);
        border: 1px solid var(--border-color-progressive);
        padding: 0.75rem 1.5rem;
        font-size: var(--font-size-medium);
        line-height: var(--line-height-medium);
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.2s;
      }

      .button:hover {
        background-color: var(--background-color-progressive--hover);
      }

      .card {
        background-color: var(--background-color-neutral);
        border: 1px solid var(--border-color-subtle);
        border-radius: 4px;
        padding: 1.5rem;
        margin: 1rem 0;
      }
    </style>
  </head>
  <body>
    <h1>Dark Mode Ready!</h1>
    <p>
      Try switching your system to dark mode to see the automatic color changes.
    </p>

    <div class="card">
      <h2>This card adapts to your system theme</h2>
      <p>All colors are managed by Codex tokens.</p>
      <button class="button">Try clicking me</button>
    </div>
  </body>
</html>
```

## Browser Support

Dark mode support via `prefers-color-scheme`:

- ✅ Chrome 76+
- ✅ Firefox 67+
- ✅ Safari 12.1+
- ✅ Edge 79+

For older browsers, light mode stylesheet still works as fallback.

## Best Practices

1. **Always use tokens** for colors
2. **Test both modes** during development
3. **Check contrast** in both modes
4. **Load stylesheets in correct order** (light first, dark conditional)
5. **Use correct media query syntax** with parentheses
6. **Never hardcode colors** when tokens exist
7. **Use fixed tokens sparingly** only when truly needed

---

For token reference: see `references/color-tokens.md` and `references/tokens-complete.md`.
