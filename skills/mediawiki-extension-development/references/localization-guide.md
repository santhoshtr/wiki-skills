# Localization (i18n) Guide

<!-- grep: "i18n", "localization", "translation", "messages", "wfMessage", "mw.message", "PLURAL", "GENDER" -->

Complete guide to internationalizing MediaWiki extensions.

## Overview

MediaWiki extensions must support multiple languages through the i18n (internationalization) system. All user-facing text should be translatable.

## Basic Setup

### 1. Create Message Files

**`i18n/en.json`** - English messages:
```json
{
	"myextension-desc": "Adds custom functionality to MediaWiki",
	"myextension-title": "My Extension",
	"myextension-welcome": "Welcome to MyExtension!",
	"myextension-greeting": "Hello, $1!",
	"myextension-intro": "This extension provides $1 features for $2 users."
}
```

**`i18n/qqq.json`** - Message documentation:
```json
{
	"myextension-desc": "{{desc|name=MyExtension|url=https://www.mediawiki.org/wiki/Extension:MyExtension}}",
	"myextension-title": "Title shown on Special:MyPage",
	"myextension-welcome": "Welcome message displayed to all users",
	"myextension-greeting": "Personalized greeting. Parameters:\n* $1 - User name",
	"myextension-intro": "Introduction text. Parameters:\n* $1 - Number of features\n* $2 - Target audience (e.g., 'registered', 'admin')"
}
```

### 2. Register Messages

In `extension.json`:
```json
{
	"MessagesDirs": {
		"MyExtension": ["i18n"]
	}
}
```

**For multiple directories** (e.g., separate API messages):
```json
{
	"MessagesDirs": {
		"MyExtension": ["i18n", "i18n/api"]
	}
}
```

Create `i18n/api/en.json` for API-specific messages:
```json
{
	"apihelp-myaction-summary": "Performs a custom action",
	"apihelp-myaction-param-text": "Text to process",
	"apihelp-myaction-example-1": "Process the text 'hello'"
}
```

API messages use the `apihelp-` prefix and are displayed in API help pages.

### ExtensionMessagesFiles (Special Files)

For special page aliases and magic word translations, use `ExtensionMessagesFiles`:

**In extension.json**:
```json
{
	"ExtensionMessagesFiles": {
		"MyExtensionAlias": "MyExtension.i18n.alias.php",
		"MyExtensionMagic": "MyExtension.i18n.magic.php"
	}
}
```

**Special page aliases** (`MyExtension.i18n.alias.php`):
```php
<?php
/**
 * Aliases for special pages.
 *
 * @file
 */

$specialPageAliases = [];

/** English (English) */
$specialPageAliases['en'] = [
	'MyPage' => [ 'MyPage', 'My Page' ],
	'MyReport' => [ 'MyReport', 'My Report' ],
];

/** Dutch (Nederlands) */
$specialPageAliases['nl'] = [
	'MyPage' => [ 'MijnPagina' ],
	'MyReport' => [ 'MijnRapport' ],
];

/** German (Deutsch) */
$specialPageAliases['de'] = [
	'MyPage' => [ 'MeineSeite' ],
	'MyReport' => [ 'MeinBericht' ],
];
```

**Magic word translations** (`MyExtension.i18n.magic.php`):
```php
<?php
/**
 * Internationalisation file for magic words.
 *
 * @file
 */

$magicWords = [];

/** English (English) */
$magicWords['en'] = [
	// Parser function: {{#myfunction:arg}}
	'myfunction' => [ 0, 'myfunction' ],

	// Magic variable: {{MYWORD}}
	'myword' => [ 0, 'MYWORD' ],
];

/** Dutch (Nederlands) */
$magicWords['nl'] = [
	'myfunction' => [ 0, 'mijnfunctie' ],
	'myword' => [ 0, 'MIJNWOORD' ],
];
```

**Magic word format**:
- First parameter: `0` = case-insensitive, `1` = case-sensitive
- Remaining parameters: Alternate names in that language

**When to use ExtensionMessagesFiles**:
- Special page aliases - Allow users to access special pages using translated names
- Magic words - Allow parser functions and variables to use localized names
- Not needed for regular UI messages (use MessagesDirs instead)

### 3. Use Messages in Code

**In PHP (with context)**:
```php
// In SpecialPage, Action, or any class with IContextSource
$output = $this->getOutput();
$output->addHTML( $this->msg( 'myextension-welcome' )->escaped() );

// With parameters
$greeting = $this->msg( 'myextension-greeting', $userName )->text();

// Parse wikitext in message
$intro = $this->msg( 'myextension-intro', 5, 'registered' )->parse();
```

**In PHP (without context)**:
```php
// Standalone usage
$message = wfMessage( 'myextension-welcome' )->text();

// Specific language
$message = wfMessage( 'myextension-welcome' )->inLanguage( 'de' )->text();

// User's language
$message = wfMessage( 'myextension-welcome' )->inUserLanguage()->text();
```

**In JavaScript**:
```javascript
// Access message
var welcome = mw.message( 'myextension-welcome' ).text();

// With parameters
var greeting = mw.message( 'myextension-greeting', userName ).text();

// Parse as HTML
var intro = mw.message( 'myextension-intro', 5, 'registered' ).parse();
```

## Message Output Formats

### Format Methods

```php
// Plain text (no HTML)
$text = $msg->text();

// Escaped HTML (safe for output)
$html = $msg->escaped();

// Parsed wikitext to HTML
$html = $msg->parse();

// Check if message exists
if ( $msg->exists() ) {
	// Use message
}

// Check if message is disabled
if ( !$msg->isDisabled() ) {
	// Use message
}
```

## Advanced Features

### Pluralization (PLURAL)

Messages with different forms based on count:

**English (`en.json`)**:
```json
{
	"myextension-items-count": "{{PLURAL:$1|one item|$1 items}}",
	"myextension-users": "{{PLURAL:$1|0=No users|one user|$1 users}}"
}
```

**Usage**:
```php
// Outputs "one item" or "5 items"
$msg = $this->msg( 'myextension-items-count', $count )->text();
```

**Multiple parameters**:
```json
{
	"myextension-summary": "$2 {{PLURAL:$1|user has|users have}} edited {{PLURAL:$3|one page|$3 pages}}"
}
```

Usage: `$this->msg( 'myextension-summary', $userCount, $userName, $pageCount )->text()`

### Gender Support (GENDER)

Messages that change based on user gender:

**Messages**:
```json
{
	"myextension-user-action": "$1 {{GENDER:$2|edited his|edited her|edited their}} profile"
}
```

**Usage**:
```php
$msg = $this->msg(
	'myextension-user-action',
	$user->getName(),
	$user
)->text();
```

Gender is determined from user preferences (masculine, feminine, neuter).

### Grammar (GRAMMAR)

For languages with grammatical cases:

```json
{
	"myextension-file-location": "File is in {{GRAMMAR:locative|$1}}"
}
```

### Number Formatting ({{formatnum:}}

```json
{
	"myextension-count": "Total: {{formatnum:$1}}"
}
```

Usage with parameter `12345` outputs locale-specific format (e.g., "12,345" in English, "12.345" in German).

## Message Parameters

### Positional Parameters

```json
{
	"myextension-message": "$1 edited $2 on $3"
}
```

```php
$msg = $this->msg( 'myextension-message', $userName, $pageName, $date )->text();
```

### Wikitext in Messages

Messages can contain wikitext:

```json
{
	"myextension-help": "See [[Help:MyExtension]] for details.",
	"myextension-link": "Visit [https://example.com our website]."
}
```

Use `->parse()` to render:
```php
$html = $this->msg( 'myextension-help' )->parse();
```

### Escaping Parameters

```php
// Parameters are automatically escaped
$msg = $this->msg( 'myextension-greeting', $userInput )->escaped();

// For wikitext that should be parsed
$msg = $this->msg( 'myextension-intro' )->params( $userName )->parse();
```

## Best Practices

### 1. Message Key Naming

- Use lowercase with hyphens
- Prefix with extension name
- Be descriptive

✓ Good:
```
myextension-save-button
myextension-error-invalid-input
myextension-success-message
```

✗ Bad:
```
SaveButton
error1
msg
```

### 2. Document All Messages

Always create `qqq.json` with descriptions:

```json
{
	"myextension-action-button": "Label for the action button on Special:MyPage. Appears after the form.",
	"myextension-confirm": "Confirmation message shown before deleting items. Parameters:\n* $1 - Number of items to delete"
}
```

### 3. Use Appropriate Output Format

```php
// For HTML output
$out->addHTML( $this->msg( 'key' )->escaped() );

// For wikitext with links
$out->addHTML( $this->msg( 'key' )->parse() );

// For plain text (e.g., email)
$text = $this->msg( 'key' )->text();

// For page titles
$out->setPageTitle( $this->msg( 'key' )->text() );
```

### 4. Separate UI Text from Code

✗ Bad:
```php
$output->addHTML( '<p>Welcome to MyExtension!</p>' );
```

✓ Good:
```php
$output->addHTML( $this->msg( 'myextension-welcome' )->escaped() );
```

### 5. Handle Missing Messages

```php
$msg = $this->msg( 'myextension-optional' );
if ( $msg->exists() && !$msg->isDisabled() ) {
	$output->addHTML( $msg->escaped() );
}
```

## Language-Specific Features

### Right-to-Left (RTL) Support

MediaWiki automatically handles RTL languages. For custom CSS:

```css
/* Automatically flipped for RTL */
.myextension-box {
	margin-left: 10px; /* Becomes margin-right in RTL */
}

/* Prevent flipping */
.myextension-icon {
	/* @noflip */
	float: left;
}
```

### Date and Time Formatting

Use MediaWiki's language object:

```php
$lang = $this->getLanguage();

// Format timestamp
$formatted = $lang->timeanddate( $timestamp );

// Format date only
$date = $lang->date( $timestamp );

// Format time only
$time = $lang->time( $timestamp );

// Relative time ("2 hours ago")
$relative = $lang->getHumanTimestamp( $timestamp );
```

## JavaScript Messages

### Loading Messages

In `extension.json`:
```json
{
	"ResourceModules": {
		"ext.myextension": {
			"scripts": "myextension.js",
			"messages": [
				"myextension-confirm",
				"myextension-success",
				"myextension-error"
			]
		}
	}
}
```

### Using in JavaScript

```javascript
( function () {
	mw.loader.using( 'ext.myextension', function () {
		// Get message
		var confirmMsg = mw.message( 'myextension-confirm' ).text();

		// With parameters
		var successMsg = mw.message( 'myextension-success', userName ).text();

		// Parsed HTML
		var htmlMsg = mw.message( 'myextension-intro' ).parse();

		// Check existence
		if ( mw.message( 'myextension-optional' ).exists() ) {
			// Use message
		}
	} );
}() );
```

## Testing Localization

### Test in Different Languages

Add test messages in `i18n/de.json`, `i18n/fr.json`, etc.:

```json
{
	"myextension-welcome": "Willkommen bei MyExtension!"
}
```

Test by changing interface language in preferences or:
```php
$msg = wfMessage( 'myextension-welcome' )->inLanguage( 'de' )->text();
```

### Test Pluralization

```php
// Test with 0, 1, 2, 5, 100
for ( $i = 0; $i <= 100; $i++ ) {
	echo $this->msg( 'myextension-items', $i )->text() . "\n";
}
```

### Test Parameter Escaping

```php
$malicious = '<script>alert("xss")</script>';
$output = $this->msg( 'myextension-greeting', $malicious )->escaped();
// Should output escaped HTML, not execute script
```

## Translation Workflow

### 1. Register on translatewiki.net

For extensions in Gerrit, request registration at https://translatewiki.net

### 2. Mark Strings for Translation

All user-facing strings should be in message files, not hardcoded.

### 3. Provide Good Documentation

Complete `qqq.json` entries help translators understand context.

### 4. Regular Updates

Pull translations from translatewiki.net regularly.

## Common Patterns

### System Messages

For customizable on-wiki messages:

```php
// Define in messages
"myextension-notice": "Default notice text"

// Allow wiki customization
$msg = $this->msg( 'myextension-notice' );
if ( !$msg->isDisabled() ) {
	$output->addHTML( $msg->parse() );
}
```

Admins can customize by editing `MediaWiki:Myextension-notice`.

### API Messages

```php
// In API module
public function execute() {
	// ...
	if ( $error ) {
		$this->dieWithError( 'myextension-api-error-invalid' );
	}
}
```

```json
{
	"myextension-api-error-invalid": "Invalid input provided"
}
```

### Log Messages

```php
$logEntry = new ManualLogEntry( 'myextension', 'action' );
$logEntry->setPerformer( $user );
$logEntry->setTarget( $title );
$logEntry->setComment( $this->msg( 'myextension-log-reason' )->text() );
$logEntry->insert();
```

### Email Messages

```php
$subject = wfMessage( 'myextension-email-subject' )->text();
$body = wfMessage( 'myextension-email-body', $userName )->text();

$user->sendMail( $subject, $body );
```

## Troubleshooting

### Messages Not Showing

1. Check `MessagesDirs` in `extension.json`
2. Verify JSON syntax in message files
3. Clear cache: `$wgMainCacheType = CACHE_NONE`
4. Check message key spelling (case-sensitive)

### Wrong Language Displayed

1. Check user preferences
2. Verify `->inLanguage()` or `->inUserLanguage()` usage
3. Check if message exists in target language

### Parameters Not Working

1. Verify parameter count matches placeholders
2. Use correct format: `$1`, `$2`, etc. (not `%s`, `{0}`)
3. Check parameter order

## Further Reading

- MediaWiki i18n: https://www.mediawiki.org/wiki/Localisation
- Message documentation: https://www.mediawiki.org/wiki/Help:System_message
- translatewiki.net: https://translatewiki.net/
