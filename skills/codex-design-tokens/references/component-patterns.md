# Component Patterns

Common UI components with complete token-based implementation examples.

## Button Variants

All button variants with proper interactive states.

### Primary Button (Progressive)

Used for main call-to-action:

```html
<button class="button button-primary">Save Changes</button>
```

```css
.button-primary {
  background-color: var(--background-color-progressive);
  color: var(--color-inverted);
  border: 1px solid var(--border-color-progressive);
  border-radius: 4px;
  padding: 0.5rem 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: 600;
  cursor: pointer;
  transition:
    background-color 0.2s,
    border-color 0.2s;
}

.button-primary:hover {
  background-color: var(--background-color-progressive--hover);
  border-color: var(--border-color-progressive--hover);
}

.button-primary:active {
  background-color: var(--background-color-progressive--active);
  border-color: var(--border-color-progressive--active);
}

.button-primary:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.button-primary:disabled {
  background-color: var(--background-color-disabled);
  border-color: var(--border-color-disabled);
  color: var(--color-disabled);
  cursor: not-allowed;
}
```

### Secondary Button (Neutral)

Used for standard actions:

```html
<button class="button button-secondary">Cancel</button>
```

```css
.button-secondary {
  background-color: var(--background-color-interactive);
  color: var(--color-base);
  border: 1px solid var(--border-color-interactive);
  border-radius: 4px;
  padding: 0.5rem 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: 600;
  cursor: pointer;
  transition:
    background-color 0.2s,
    border-color 0.2s;
}

.button-secondary:hover {
  background-color: var(--background-color-interactive--hover);
  border-color: var(--border-color-interactive--hover);
}

.button-secondary:active {
  background-color: var(--background-color-interactive--active);
  border-color: var(--border-color-interactive--active);
}

.button-secondary:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.button-secondary:disabled {
  background-color: var(--background-color-disabled);
  border-color: var(--border-color-disabled);
  color: var(--color-disabled);
  cursor: not-allowed;
}
```

### Destructive Button (Delete/Dangerous)

Used for delete or dangerous actions:

```html
<button class="button button-destructive">Delete Item</button>
```

```css
.button-destructive {
  background-color: var(--background-color-destructive);
  color: var(--color-inverted);
  border: 1px solid var(--border-color-destructive);
  border-radius: 4px;
  padding: 0.5rem 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: 600;
  cursor: pointer;
  transition:
    background-color 0.2s,
    border-color 0.2s;
}

.button-destructive:hover {
  background-color: var(--background-color-destructive--hover);
  border-color: var(--border-color-destructive--hover);
}

.button-destructive:active {
  background-color: var(--background-color-destructive--active);
  border-color: var(--border-color-destructive--active);
}

.button-destructive:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.button-destructive:disabled {
  background-color: var(--background-color-disabled);
  border-color: var(--border-color-disabled);
  color: var(--color-disabled);
  cursor: not-allowed;
}
```

### Quiet/Ghost Button (Minimal)

Used for subtle actions:

```html
<button class="button button-quiet">Learn More</button>
```

```css
.button-quiet {
  background-color: var(--background-color-transparent);
  color: var(--color-progressive);
  border: 1px solid transparent;
  border-radius: 4px;
  padding: 0.5rem 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.button-quiet:hover {
  background-color: var(--background-color-button-quiet--hover);
}

.button-quiet:active {
  background-color: var(--background-color-button-quiet--active);
}

.button-quiet:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.button-quiet:disabled {
  color: var(--color-disabled);
  cursor: not-allowed;
}
```

## Form Elements

### Text Input

```html
<label for="name">Name</label>
<input type="text" id="name" class="form-input" placeholder="Enter your name" />
```

```css
.form-input {
  display: block;
  width: 100%;
  padding: 0.5rem 0.75rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  background-color: var(--background-color-interactive-subtle);
  color: var(--color-base);
  border: 1px solid var(--border-color-interactive);
  border-radius: 4px;
  transition:
    border-color 0.2s,
    background-color 0.2s;
}

.form-input:hover {
  border-color: var(--border-color-interactive--hover);
}

.form-input:focus {
  outline: 0;
  border-color: var(--border-color-progressive--focus);
  background-color: var(--background-color-base);
  box-shadow: 0 0 0 3px var(--background-color-progressive-subtle);
}

.form-input:disabled {
  background-color: var(--background-color-disabled-subtle);
  color: var(--color-disabled);
  border-color: var(--border-color-disabled);
  cursor: not-allowed;
}

.form-input::placeholder {
  color: var(--color-placeholder);
}
```

### Label

```css
label {
  display: block;
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-base);
  font-weight: 600;
  margin-bottom: 0.5rem;
}
```

### Help Text

```html
<input type="text" class="form-input" />
<small class="form-help-text">Your email won't be shared</small>
```

```css
.form-help-text {
  display: block;
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-subtle);
  margin-top: 0.25rem;
}
```

### Error State

```html
<input type="text" class="form-input form-input-error" />
<small class="form-error-message">Email is required</small>
```

```css
.form-input-error {
  border-color: var(--border-color-error);
  background-color: var(--background-color-error-subtle);
}

.form-input-error:focus {
  border-color: var(--border-color-error);
  box-shadow: 0 0 0 3px var(--background-color-error-subtle);
}

.form-error-message {
  display: block;
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  color: var(--color-error);
  margin-top: 0.25rem;
}
```

### Checkbox

```html
<label class="form-checkbox-label">
  <input type="checkbox" class="form-checkbox" />
  <span>I agree to the terms</span>
</label>
```

```css
.form-checkbox {
  appearance: none;
  width: 1.5rem;
  height: 1.5rem;
  border: 1px solid var(--border-color-input-binary);
  border-radius: 2px;
  background-color: var(--background-color-base);
  cursor: pointer;
  transition:
    border-color 0.2s,
    background-color 0.2s;
  margin-right: 0.5rem;
  vertical-align: middle;
}

.form-checkbox:hover {
  border-color: var(--border-color-input-binary--hover);
}

.form-checkbox:checked {
  background-color: var(--background-color-input-binary--checked);
  border-color: var(--border-color-input-binary--checked);
}

.form-checkbox:checked::after {
  content: "✓";
  display: block;
  color: var(--color-inverted);
  text-align: center;
  line-height: 1.5rem;
  font-weight: bold;
}

.form-checkbox:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.form-checkbox-label {
  display: flex;
  align-items: center;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
  cursor: pointer;
}
```

### Radio Button

```html
<label class="form-radio-label">
  <input type="radio" name="option" class="form-radio" />
  <span>Option 1</span>
</label>
```

```css
.form-radio {
  appearance: none;
  width: 1.5rem;
  height: 1.5rem;
  border: 1px solid var(--border-color-input-binary);
  border-radius: 50%;
  background-color: var(--background-color-base);
  cursor: pointer;
  transition:
    border-color 0.2s,
    background-color 0.2s;
  margin-right: 0.5rem;
  vertical-align: middle;
}

.form-radio:hover {
  border-color: var(--border-color-input-binary--hover);
}

.form-radio:checked {
  border-color: var(--border-color-input-binary--checked);
  background: radial-gradient(
    circle,
    var(--background-color-input-binary--checked) 30%,
    transparent 30%
  );
}

.form-radio:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
}

.form-radio-label {
  display: flex;
  align-items: center;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
  cursor: pointer;
}
```

## Card Component

```html
<div class="card">
  <h3 class="card-title">Card Title</h3>
  <p class="card-body">Card content goes here.</p>
</div>
```

```css
.card {
  background-color: var(--background-color-base);
  border: 1px solid var(--border-color-subtle);
  border-radius: 4px;
  padding: 1rem;
  box-shadow: 0 1px 2px var(--box-shadow-color-alpha-base);
}

.card-title {
  font-size: var(--font-size-x-large);
  line-height: var(--line-height-x-large);
  color: var(--color-base);
  margin: 0 0 0.5rem 0;
  font-weight: 600;
}

.card-body {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
  margin: 0;
}
```

## Alert/Banner Messages

### Error Alert

```html
<div class="alert alert-error">
  <strong>Error:</strong> Something went wrong. Please try again.
</div>
```

```css
.alert-error {
  background-color: var(--background-color-error-subtle);
  border: 1px solid var(--border-color-error);
  border-left: 4px solid var(--border-color-error);
  border-radius: 4px;
  padding: 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-error);
}
```

### Warning Alert

```html
<div class="alert alert-warning">
  <strong>Warning:</strong> This action cannot be undone.
</div>
```

```css
.alert-warning {
  background-color: var(--background-color-warning-subtle);
  border: 1px solid var(--border-color-warning);
  border-left: 4px solid var(--border-color-warning);
  border-radius: 4px;
  padding: 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-warning);
}
```

### Success Alert

```html
<div class="alert alert-success">
  <strong>Success:</strong> Your changes have been saved.
</div>
```

```css
.alert-success {
  background-color: var(--background-color-success-subtle);
  border: 1px solid var(--border-color-success);
  border-left: 4px solid var(--border-color-success);
  border-radius: 4px;
  padding: 1rem;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-success);
}
```

## Link Styles

```html
<a href="#">Default link</a> <a href="#" class="link-red">New/unsafe content</a>
```

```css
a {
  color: var(--color-link);
  text-decoration: underline;
  cursor: pointer;
  transition: color 0.2s;
}

a:hover {
  color: var(--color-link--hover);
}

a:active {
  color: var(--color-link--active);
}

a:visited {
  color: var(--color-link--visited);
}

a:visited:hover {
  color: var(--color-link--visited--hover);
}

a:focus-visible {
  outline: 2px solid var(--outline-color-progressive--focus);
  outline-offset: 2px;
  border-radius: 2px;
}

a.link-red {
  color: var(--color-link-red);
}

a.link-red:visited {
  color: var(--color-link-red--visited);
}
```

## Divider

```html
<hr class="divider" />
```

```css
.divider {
  border: 0;
  border-top: 1px solid var(--border-color-divider);
  margin: 1rem 0;
  height: 0;
}
```

## Text Selection/Highlight

```css
::selection {
  background-color: var(--background-color-target-text);
  color: var(--color-base);
}
```

---

For more details on tokens, see:

- `references/color-tokens.md`
- `references/typography-tokens.md`
- `references/tokens-complete.md`
