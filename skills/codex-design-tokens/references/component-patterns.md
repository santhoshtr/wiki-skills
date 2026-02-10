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
  border: var(--border-width-base) solid var(--border-color-progressive);
  border-radius: var(--border-radius-base);
  padding: var(--spacing-50) var(--spacing-100);
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: var(--font-weight-semibold);
  cursor: var(--cursor-pointer);
  transition:
    background-color var(--transition-duration-base) var(--transition-timing-function-system),
    border-color var(--transition-duration-base) var(--transition-timing-function-system);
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
  outline: var(--border-width-base) solid var(--outline-color-progressive--focus);
  outline-offset: var(--spacing-12);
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
  border: var(--border-width-base) solid var(--border-color-interactive);
  border-radius: var(--border-radius-base);
  padding: var(--spacing-50) var(--spacing-100);
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  font-weight: var(--font-weight-semibold);
  cursor: var(--cursor-pointer);
  transition:
    background-color var(--transition-duration-base) var(--transition-timing-function-system),
    border-color var(--transition-duration-base) var(--transition-timing-function-system);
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

## Modal Dialog

Modal with proper z-index stacking, backdrop, animations, and spacing:

```html
<div class="modal-backdrop">
  <div class="modal-container">
    <div class="modal-header">
      <h2 class="modal-title">Confirm Action</h2>
      <button class="modal-close" aria-label="Close">&times;</button>
    </div>
    <div class="modal-body">
      <p>Are you sure you want to proceed with this action?</p>
    </div>
    <div class="modal-footer">
      <button class="button button-secondary">Cancel</button>
      <button class="button button-primary">Confirm</button>
    </div>
  </div>
</div>
```

```css
/* Backdrop overlay */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.65);
  z-index: var(--z-index-overlay-backdrop);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: var(--spacing-100);
  animation: fadeIn var(--animation-duration-medium) var(--animation-timing-function-system);
}

/* Modal container */
.modal-container {
  background-color: var(--background-color-base);
  border-radius: var(--border-radius-base);
  box-shadow: var(--box-shadow-drop-xx-large);
  max-width: var(--size-3200);
  width: 100%;
  z-index: var(--z-index-overlay);
  animation: slideUp var(--animation-duration-medium) var(--animation-timing-function-system);
}

/* Modal sections with spacing */
.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: var(--spacing-100) var(--spacing-150);
  border-bottom: var(--border-width-base) solid var(--border-color-subtle);
}

.modal-title {
  font-size: var(--font-size-x-large);
  font-weight: var(--font-weight-bold);
  line-height: var(--line-height-heading);
  color: var(--color-base);
  margin: 0;
}

.modal-close {
  background: transparent;
  border: 0;
  font-size: var(--font-size-xx-large);
  line-height: 1;
  color: var(--color-subtle);
  cursor: var(--cursor-pointer);
  padding: var(--spacing-25);
  border-radius: var(--border-radius-base);
  transition: background-color var(--transition-duration-base) var(--transition-timing-function-system);
}

.modal-close:hover {
  background-color: var(--background-color-interactive-subtle);
  color: var(--color-base);
}

.modal-body {
  padding: var(--spacing-150);
  color: var(--color-base);
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: var(--spacing-50);
  padding: var(--spacing-100) var(--spacing-150);
  border-top: var(--border-width-base) solid var(--border-color-subtle);
}

/* Animations */
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes slideUp {
  from {
    transform: translateY(var(--spacing-100));
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}
```

## Dropdown Menu

Dropdown with z-index stacking, shadows, and animation:

```html
<div class="dropdown">
  <button class="dropdown-trigger">Options ▼</button>
  <ul class="dropdown-menu">
    <li><a href="#" class="dropdown-item">Edit</a></li>
    <li><a href="#" class="dropdown-item">Duplicate</a></li>
    <li><hr class="dropdown-divider" /></li>
    <li><a href="#" class="dropdown-item dropdown-item-destructive">Delete</a></li>
  </ul>
</div>
```

```css
.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-trigger {
  background-color: var(--background-color-interactive);
  color: var(--color-base);
  border: var(--border-base);
  border-radius: var(--border-radius-base);
  padding: var(--spacing-50) var(--spacing-100);
  font-size: var(--font-size-medium);
  font-weight: var(--font-weight-semibold);
  cursor: var(--cursor-pointer);
  transition: background-color var(--transition-duration-base);
}

.dropdown-trigger:hover {
  background-color: var(--background-color-interactive--hover);
}

.dropdown-menu {
  position: absolute;
  top: calc(100% + var(--spacing-25));
  left: 0;
  background-color: var(--background-color-base);
  border: var(--border-subtle);
  border-radius: var(--border-radius-base);
  box-shadow: var(--box-shadow-drop-large);
  min-width: var(--size-1600);
  padding: var(--spacing-50) 0;
  list-style: none;
  margin: 0;
  z-index: var(--z-index-dropdown);
  
  /* Animation */
  opacity: 0;
  transform: translateY(calc(-1 * var(--spacing-25)));
  pointer-events: none;
  transition: 
    opacity var(--transition-duration-base) var(--transition-timing-function-system),
    transform var(--transition-duration-base) var(--transition-timing-function-system);
}

.dropdown:hover .dropdown-menu,
.dropdown-trigger:focus + .dropdown-menu {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.dropdown-item {
  display: block;
  padding: var(--spacing-50) var(--spacing-100);
  color: var(--color-base);
  text-decoration: none;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  cursor: var(--cursor-pointer);
  transition: background-color var(--transition-duration-base);
}

.dropdown-item:hover {
  background-color: var(--background-color-interactive-subtle);
}

.dropdown-item-destructive {
  color: var(--color-destructive);
}

.dropdown-item-destructive:hover {
  background-color: var(--background-color-error-subtle);
}

.dropdown-divider {
  border: 0;
  border-top: var(--border-width-base) solid var(--border-color-subtle);
  margin: var(--spacing-50) 0;
}
```

## Tooltip

Tooltip with z-index, shadow, and fade animation:

```html
<div class="tooltip-container">
  <button class="tooltip-trigger">Hover me</button>
  <div class="tooltip" role="tooltip">
    This is helpful information
  </div>
</div>
```

```css
.tooltip-container {
  position: relative;
  display: inline-block;
}

.tooltip {
  position: absolute;
  bottom: calc(100% + var(--spacing-50));
  left: 50%;
  transform: translateX(-50%);
  background-color: var(--background-color-inverted);
  color: var(--color-inverted);
  padding: var(--spacing-50) var(--spacing-75);
  border-radius: var(--border-radius-base);
  font-size: var(--font-size-small);
  line-height: var(--line-height-small);
  white-space: nowrap;
  box-shadow: var(--box-shadow-drop-medium);
  z-index: var(--z-index-tooltip);
  
  /* Arrow */
  &::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: var(--spacing-25) solid transparent;
    border-top-color: var(--background-color-inverted);
  }
  
  /* Animation */
  opacity: 0;
  pointer-events: none;
  transition: opacity var(--transition-duration-base) var(--transition-timing-function-system);
}

.tooltip-container:hover .tooltip {
  opacity: 1;
}
```

## Card with Elevation

Card component demonstrating spacing, borders, shadows, and hover effects:

```html
<article class="card">
  <img src="image.jpg" alt="Card image" class="card-image" />
  <div class="card-content">
    <h3 class="card-title">Card Title</h3>
    <p class="card-description">
      Brief description of the card content goes here.
    </p>
    <div class="card-meta">
      <span class="card-date">Jan 15, 2025</span>
      <span class="card-author">Author Name</span>
    </div>
  </div>
  <div class="card-actions">
    <button class="button button-secondary">View</button>
    <button class="button button-primary">Edit</button>
  </div>
</article>
```

```css
.card {
  background-color: var(--background-color-base);
  border: var(--border-subtle);
  border-radius: var(--border-radius-medium);
  overflow: hidden;
  box-shadow: var(--box-shadow-drop-small);
  transition: 
    box-shadow var(--transition-duration-base) var(--transition-timing-function-system),
    transform var(--transition-duration-base) var(--transition-timing-function-system);
  cursor: var(--cursor-pointer);
}

.card:hover {
  box-shadow: var(--box-shadow-drop-large);
  transform: translateY(calc(-1 * var(--spacing-12)));
}

.card-image {
  width: 100%;
  height: var(--size-2400);
  object-fit: cover;
  display: block;
}

.card-content {
  padding: var(--spacing-100);
}

.card-title {
  font-size: var(--font-size-large);
  font-weight: var(--font-weight-bold);
  line-height: var(--line-height-heading);
  color: var(--color-base);
  margin: 0 0 var(--spacing-50) 0;
}

.card-description {
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-subtle);
  margin: 0 0 var(--spacing-75) 0;
}

.card-meta {
  display: flex;
  gap: var(--spacing-100);
  font-size: var(--font-size-small);
  color: var(--color-placeholder);
}

.card-actions {
  display: flex;
  gap: var(--spacing-50);
  padding: var(--spacing-75) var(--spacing-100);
  border-top: var(--border-width-base) solid var(--border-color-subtle);
  background-color: var(--background-color-interactive-subtle);
}
```

## Toast Notification

Toast with z-index, animations, and auto-dismiss:

```html
<div class="toast toast-success">
  <span class="toast-icon">✓</span>
  <span class="toast-message">Changes saved successfully</span>
  <button class="toast-close" aria-label="Close">&times;</button>
</div>
```

```css
.toast {
  position: fixed;
  bottom: var(--spacing-100);
  right: var(--spacing-100);
  background-color: var(--background-color-base);
  border: var(--border-subtle);
  border-radius: var(--border-radius-base);
  box-shadow: var(--box-shadow-drop-large);
  padding: var(--spacing-75) var(--spacing-100);
  display: flex;
  align-items: center;
  gap: var(--spacing-75);
  min-width: var(--size-3200);
  max-width: var(--size-4800);
  z-index: var(--z-index-toast);
  
  /* Animation */
  animation: 
    slideInRight var(--animation-duration-medium) var(--animation-timing-function-system),
    slideOutRight var(--animation-duration-medium) var(--animation-timing-function-system) 4.5s forwards;
}

.toast-success {
  border-left: var(--border-width-thick) solid var(--color-success);
}

.toast-error {
  border-left: var(--border-width-thick) solid var(--color-error);
}

.toast-warning {
  border-left: var(--border-width-thick) solid var(--color-warning);
}

.toast-icon {
  font-size: var(--font-size-large);
  font-weight: var(--font-weight-bold);
  color: var(--color-success);
}

.toast-message {
  flex: 1;
  font-size: var(--font-size-medium);
  line-height: var(--line-height-medium);
  color: var(--color-base);
}

.toast-close {
  background: transparent;
  border: 0;
  font-size: var(--font-size-x-large);
  color: var(--color-subtle);
  cursor: var(--cursor-pointer);
  padding: var(--spacing-25);
  line-height: 1;
  border-radius: var(--border-radius-base);
  transition: background-color var(--transition-duration-base);
}

.toast-close:hover {
  background-color: var(--background-color-interactive-subtle);
  color: var(--color-base);
}

@keyframes slideInRight {
  from {
    transform: translateX(calc(100% + var(--spacing-100)));
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideOutRight {
  to {
    transform: translateX(calc(100% + var(--spacing-100)));
    opacity: 0;
  }
}
```

## Loading Spinner

Animated loading indicator using transform and animation tokens:

```html
<div class="spinner" role="status" aria-label="Loading">
  <div class="spinner-circle"></div>
</div>
```

```css
.spinner {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: var(--size-800);
  height: var(--size-800);
}

.spinner-circle {
  width: 100%;
  height: 100%;
  border: var(--border-width-thick) solid var(--border-color-subtle);
  border-top-color: var(--color-progressive);
  border-radius: 50%;
  animation: spin var(--animation-duration-slow) linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Size variants */
.spinner-small {
  width: var(--size-400);
  height: var(--size-400);
}

.spinner-large {
  width: var(--size-1600);
  height: var(--size-1600);
}
```

## Progress Bar

Animated progress indicator:

```html
<div class="progress-bar">
  <div class="progress-fill" style="width: 65%"></div>
</div>
```

```css
.progress-bar {
  width: 100%;
  height: var(--size-200);
  background-color: var(--background-color-progressive-subtle);
  border-radius: var(--border-radius-pill);
  overflow: hidden;
  position: relative;
}

.progress-fill {
  height: 100%;
  background-color: var(--background-color-progressive);
  border-radius: var(--border-radius-pill);
  transition: width var(--transition-duration-medium) var(--transition-timing-function-system);
  position: relative;
  
  /* Animated shimmer effect */
  &::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background: linear-gradient(
      90deg,
      transparent,
      rgba(255, 255, 255, 0.3),
      transparent
    );
    animation: shimmer var(--animation-duration-slow) infinite;
  }
}

@keyframes shimmer {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}
```

## Skeleton Loader

Placeholder loading state with animation:

```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-text"></div>
  <div class="skeleton-text"></div>
  <div class="skeleton-text skeleton-text-short"></div>
</div>
```

```css
.skeleton {
  padding: var(--spacing-100);
}

.skeleton-header {
  width: 60%;
  height: var(--size-600);
  background-color: var(--background-color-disabled);
  border-radius: var(--border-radius-base);
  margin-bottom: var(--spacing-100);
  animation: pulse var(--animation-duration-medium) ease-in-out infinite;
}

.skeleton-text {
  width: 100%;
  height: var(--size-400);
  background-color: var(--background-color-disabled);
  border-radius: var(--border-radius-base);
  margin-bottom: var(--spacing-50);
  animation: pulse var(--animation-duration-medium) ease-in-out infinite;
}

.skeleton-text-short {
  width: 40%;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}
```

---

For more details on tokens, see:

- `references/color-tokens.md`
- `references/typography-tokens.md`
- `references/tokens-complete.md`
