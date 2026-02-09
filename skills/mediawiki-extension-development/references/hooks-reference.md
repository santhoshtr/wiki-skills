# Common MediaWiki Hooks Reference

<!-- grep: "hooks", "BeforePageDisplay", "ParserFirstCallInit", "PageSaveComplete", "UserGetRights", "LoadExtensionSchemaUpdates" -->

Comprehensive reference for frequently used MediaWiki hooks with examples and use cases.

## Understanding Hooks

Hooks are callback points in MediaWiki's code where extensions can inject custom behavior. Hooks are called at specific moments during request processing, allowing extensions to:

- Modify data before or after operations
- Add content to pages
- Validate or block actions
- Track events and changes
- Integrate with external systems

### Hook Types

**Run Hooks**: Always execute, return value ignored
```php
public function onSomeHook( $param ) {
	// Do something
	// Return value doesn't matter
}
```

**Abort Hooks**: Can prevent action by returning false
```php
public function onSomeAbortHook( $param, &$error ) {
	if ( /* condition */ ) {
		$error = 'Error message';
		return false; // Abort
	}
	return true; // Continue
}
```

**Processing Hooks**: Modify data passed by reference
```php
public function onSomeProcessHook( &$data ) {
	$data['custom'] = 'value';
	// Modify $data as needed
}
```

### Organizing Multiple Hook Handlers

For larger extensions, organize hooks into multiple handler classes:

**In extension.json**:
```json
{
	"HookHandlers": {
		"ui": {
			"class": "MediaWiki\\Extension\\MyExt\\Hooks\\UIHooks",
			"services": [ "PermissionManager" ]
		},
		"parser": {
			"class": "MediaWiki\\Extension\\MyExt\\Hooks\\ParserHooks"
		},
		"database": {
			"class": "MediaWiki\\Extension\\MyExt\\Hooks\\DatabaseHooks"
		}
	},
	"Hooks": {
		"BeforePageDisplay": "ui",
		"SkinTemplateNavigation::Universal": "ui",
		"ParserFirstCallInit": "parser",
		"ParserGetVariableValueSwitch": "parser",
		"LoadExtensionSchemaUpdates": "database"
	}
}
```

**Benefits**:
- Better code organization by domain/purpose
- Easier testing and maintenance
- Clear separation of concerns
- Independent service dependencies per handler

### Handling Deprecated Hooks

When MediaWiki deprecates a hook, acknowledge it in extension.json:

```json
{
	"Hooks": {
		"SomeOldHook": {
			"handler": "main",
			"deprecated": true
		},
		"NewReplacementHook": "main"
	}
}
```

Marking hooks as deprecated prevents deprecation warnings and signals that the extension is aware of the deprecation.

## Page Display and Output Hooks

### BeforePageDisplay

**When**: Before page HTML is sent to browser

**Use for**:
- Adding CSS/JavaScript modules
- Modifying page headers
- Injecting HTML into page

**Signature**:
```php
public function onBeforePageDisplay( $out, $skin ): void
```

**Parameters**:
- `$out` - OutputPage object
- `$skin` - Skin object

**Example - Add custom CSS/JS**:
```php
public function onBeforePageDisplay( $out, $skin ): void {
	// Add modules
	$out->addModules( 'ext.myextension.init' );
	$out->addModuleStyles( 'ext.myextension.styles' );

	// Add JavaScript config variables
	$out->addJsConfigVars( [
		'myExtConfig' => [
			'enabled' => true,
			'apiUrl' => '/api.php'
		]
	] );

	// Add meta tags
	$out->addMeta( 'custom-meta', 'value' );
}
```

**Example - Conditional loading**:
```php
public function onBeforePageDisplay( $out, $skin ): void {
	$title = $out->getTitle();

	// Only on main namespace
	if ( $title->inNamespace( NS_MAIN ) ) {
		$out->addModules( 'ext.myextension.main' );
	}

	// Only on specific page
	if ( $title->equals( Title::newFromText( 'Special:MyPage' ) ) ) {
		$out->addModules( 'ext.myextension.special' );
	}
}
```

### SkinTemplateNavigation

**When**: Building navigation links (tabs, actions, etc.)

**Use for**:
- Adding custom tabs
- Adding page actions
- Modifying navigation

**Signature**:
```php
public function onSkinTemplateNavigation( $skin, &$links ): void
```

**Example - Add custom tab**:
```php
public function onSkinTemplateNavigation( $skin, &$links ): void {
	$title = $skin->getTitle();

	// Add "Validate" tab
	$links['actions']['validate'] = [
		'text' => $skin->msg( 'myextension-validate' )->text(),
		'href' => $title->getLocalURL( 'action=validate' ),
		'class' => false,
	];
}
```

### OutputPageParserOutput

**When**: After parser output is added to OutputPage

**Use for**:
- Processing parser output
- Adding categories
- Modifying page properties

**Signature**:
```php
public function onOutputPageParserOutput( $out, $parserOutput ): void
```

**Example**:
```php
public function onOutputPageParserOutput( $out, $parserOutput ): void {
	// Check if page has specific property
	$validated = $parserOutput->getProperty( 'myextension_validated' );
	if ( $validated ) {
		$out->addHTML( '<div class="validated-badge">✓ Validated</div>' );
	}
}
```

## Parser Hooks

### ParserFirstCallInit

**When**: Parser is initialized for first use

**Use for**:
- Registering parser functions
- Registering tag hooks
- Registering variables

**Signature**:
```php
public function onParserFirstCallInit( $parser )
```

**Example - Register tag**:
```php
public function onParserFirstCallInit( $parser ) {
	$parser->setHook( 'myextension', [ $this, 'renderTag' ] );
}

public function renderTag( $input, array $args, $parser, $frame ) {
	$color = $args['color'] ?? 'black';
	return '<div style="color: ' . htmlspecialchars( $color ) . '">' .
		htmlspecialchars( $input ) . '</div>';
}
```

**Example - Register parser function**:
```php
public function onParserFirstCallInit( $parser ) {
	$parser->setFunctionHook( 'uppercase', [ $this, 'renderUppercase' ] );
}

public function renderUppercase( $parser, $text = '' ) {
	return [ strtoupper( $text ), 'noparse' => false, 'isHTML' => false ];
}
```

### ParserAfterParse

**When**: After wikitext is parsed

**Use for**:
- Examining parse results
- Adding tracking categories
- Modifying parser output

**Signature**:
```php
public function onParserAfterParse( $parser, &$text, $stripState )
```

**Example**:
```php
public function onParserAfterParse( $parser, &$text, $stripState ) {
	// Track pages with external links
	if ( strpos( $text, 'external' ) !== false ) {
		$parser->getOutput()->addTrackingCategory(
			'myextension-external-links-category',
			$parser->getTitle()
		);
	}
}
```

### InternalParseBeforeLinks

**When**: Before internal link processing

**Use for**:
- Preprocessing wikitext
- Modifying text before links are parsed

**Signature**:
```php
public function onInternalParseBeforeLinks( $parser, &$text, $stripState )
```

## Page Save and Edit Hooks

### PageSaveComplete

**When**: After page is saved successfully

**Use for**:
- Logging edits
- Triggering workflows
- Updating external systems
- Creating derived content

**Signature**:
```php
public function onPageSaveComplete( $wikiPage, $user, $summary, $flags, $revisionRecord, $editResult )
```

**Parameters**:
- `$wikiPage` - WikiPage object being saved
- `$user` - User making the edit
- `$summary` - Edit summary
- `$flags` - EDIT_* flags
- `$revisionRecord` - New revision
- `$editResult` - EditResult object with details

**Example - Log to custom table**:
```php
public function onPageSaveComplete( $wikiPage, $user, $summary, $flags, $revisionRecord, $editResult ) {
	$dbw = wfGetDB( DB_PRIMARY );
	$dbw->insert(
		'myextension_edits',
		[
			'page_id' => $wikiPage->getId(),
			'page_title' => $wikiPage->getTitle()->getPrefixedText(),
			'user_id' => $user->getId(),
			'user_name' => $user->getName(),
			'timestamp' => $dbw->timestamp(),
			'summary' => $summary,
		],
		__METHOD__
	);
}
```

**Example - Queue job for heavy processing**:
```php
public function onPageSaveComplete( $wikiPage, $user, $summary, $flags, $revisionRecord, $editResult ) {
	// Queue job to update search index
	$job = new MySearchIndexJob( $wikiPage->getTitle(), [
		'revId' => $revisionRecord->getId(),
	] );
	JobQueueGroup::singleton()->push( $job );
}
```

### EditFilterMergedContent

**When**: Before save, allows validation and blocking

**Use for**:
- Validating content
- Blocking spam
- Enforcing policies
- Content filtering

**Signature**:
```php
public function onEditFilterMergedContent( $context, $content, $status, $summary, $user, $minoredit )
```

**Example - Block forbidden words**:
```php
public function onEditFilterMergedContent( $context, $content, $status, $summary, $user, $minoredit ) {
	$text = $content->getText();
	$forbidden = [ 'spam', 'badword' ];

	foreach ( $forbidden as $word ) {
		if ( stripos( $text, $word ) !== false ) {
			$status->fatal( 'myextension-forbidden-word', $word );
			return false; // Block save
		}
	}

	return true; // Allow save
}
```

**Example - Require minimum length**:
```php
public function onEditFilterMergedContent( $context, $content, $status, $summary, $user, $minoredit ) {
	$text = $content->getText();
	$minLength = 100;

	if ( strlen( trim( $text ) ) < $minLength ) {
		$status->fatal( 'myextension-content-too-short', $minLength );
		return false;
	}

	return true;
}
```

### MultiContentSave

**When**: Before multi-slot content save

**Use for**: Validating multi-slot content (MW 1.32+)

### PageMoveComplete

**When**: After page is moved/renamed

**Use for**:
- Updating references
- Logging moves
- Maintaining consistency

**Signature**:
```php
public function onPageMoveComplete( $old, $new, $user, $pageid, $redirid, $reason, $revision )
```

### ArticleDeleteComplete

**When**: After page is deleted

**Use for**:
- Cleaning up related data
- Logging deletions
- Notifying systems

**Signature**:
```php
public function onArticleDeleteComplete( $wikiPage, $user, $reason, $id, $content, $logEntry, $archivedRevisionCount )
```

**Example**:
```php
public function onArticleDeleteComplete( $wikiPage, $user, $reason, $id, $content, $logEntry, $archivedRevisionCount ) {
	// Clean up extension data
	$dbw = wfGetDB( DB_PRIMARY );
	$dbw->delete(
		'myextension_data',
		[ 'page_id' => $id ],
		__METHOD__
	);
}
```

## User and Permission Hooks

### UserGetRights

**When**: Getting user rights/permissions

**Use for**:
- Dynamically granting rights
- Custom permission logic
- Conditional permissions

**Signature**:
```php
public function onUserGetRights( $user, &$rights )
```

**Example - Grant rights to verified users**:
```php
public function onUserGetRights( $user, &$rights ) {
	// Check if user has verified email
	if ( $user->isEmailConfirmed() ) {
		$rights[] = 'myextension-verified-action';
	}

	// Grant based on edit count
	if ( $user->getEditCount() > 100 ) {
		$rights[] = 'myextension-experienced-action';
	}
}
```

### UserCan

**When**: Checking if user can perform action on title

**Use for**:
- Custom permission checks
- Complex access control
- Conditional restrictions

**Signature**:
```php
public function onUserCan( $title, $user, $action, &$result )
```

**Example**:
```php
public function onUserCan( $title, $user, $action, &$result ) {
	// Block editing of protected pages
	if ( $action === 'edit' && $title->getNamespace() === NS_PROJECT ) {
		$hasPermission = /* custom check */;
		if ( !$hasPermission ) {
			$result = false;
			return false; // Block action
		}
	}

	return true; // Use default permission check
}
```

### UserLoginComplete

**When**: After successful user login

**Use for**:
- Logging logins
- Triggering welcome actions
- Syncing with external systems

**Signature**:
```php
public function onUserLoginComplete( $user, &$inject_html, $direct )
```

**Example**:
```php
public function onUserLoginComplete( $user, &$inject_html, $direct ) {
	// Log login to custom table
	$dbw = wfGetDB( DB_PRIMARY );
	$dbw->insert(
		'myextension_logins',
		[
			'user_id' => $user->getId(),
			'timestamp' => $dbw->timestamp(),
			'ip' => $user->getRequest()->getIP(),
		],
		__METHOD__
	);
}
```

### UserLogout

**When**: After user logout

**Use for**: Cleanup, logging, external system sync

### UserMailer

**When**: Before sending email

**Use for**:
- Modifying email content
- Logging emails
- Custom email routing

**Signature**:
```php
public function onUserMailer( $headers, $to, $from, $subject, $body )
```

## Upload and File Hooks

### UploadComplete

**When**: After file upload completes

**Use for**:
- Processing uploaded files
- Generating thumbnails
- Validating content

**Signature**:
```php
public function onUploadComplete( $uploadBase )
```

**Example**:
```php
public function onUploadComplete( $uploadBase ) {
	$localFile = $uploadBase->getLocalFile();
	$title = $localFile->getTitle();

	// Queue job to process image
	$job = new MyImageProcessJob( $title, [
		'path' => $localFile->getPath(),
	] );
	JobQueueGroup::singleton()->push( $job );
}
```

### UploadVerifyFile

**When**: Verifying uploaded file

**Use for**:
- Custom file validation
- Blocking malicious files
- Enforcing upload policies

**Signature**:
```php
public function onUploadVerifyFile( $upload, $mime, &$error )
```

**Example**:
```php
public function onUploadVerifyFile( $upload, $mime, &$error ) {
	// Block certain mime types
	$blocked = [ 'application/x-executable' ];
	if ( in_array( $mime, $blocked ) ) {
		$error = 'myextension-blocked-file-type';
		return false;
	}

	return true;
}
```

### FileDeleteComplete

**When**: After file is deleted

**Use for**: Cleanup, logging

## Search Hooks

### SearchResultsAugment

**When**: Augmenting search results

**Use for**:
- Adding metadata to results
- Customizing result display

### SearchDataForIndex

**When**: Preparing page data for search indexing

**Use for**:
- Adding custom fields to search
- Enriching search data

**Signature**:
```php
public function onSearchDataForIndex( &$fields, $handler, $page, $output, $engine )
```

**Example**:
```php
public function onSearchDataForIndex( &$fields, $handler, $page, $output, $engine ) {
	// Add custom field
	$fields['myextension_category'] = 'value';
	$fields['myextension_metadata'] = json_encode( $customData );
}
```

## Database and Schema Hooks

### LoadExtensionSchemaUpdates

**When**: Database schema updates needed

**Use for**:
- Creating tables
- Adding fields
- Running maintenance

**Signature**:
```php
public function onLoadExtensionSchemaUpdates( $updater )
```

**Example - Add table**:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$dir = dirname( __DIR__, 2 );

	$updater->addExtensionTable(
		'myextension_items',
		"$dir/sql/tables.json"
	);
}
```

**Example - Add field**:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$dir = dirname( __DIR__, 2 );

	$updater->addExtensionField(
		'myextension_items',
		'item_category',
		"$dir/sql/patches/add-item-category.sql"
	);
}
```

**Example - Run maintenance**:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$updater->addPostDatabaseUpdateMaintenance(
		MyMaintenanceScript::class
	);
}
```

## API Hooks

### ApiBeforeMain

**When**: Before API main module execution

**Use for**:
- Logging API requests
- Rate limiting
- Custom authentication

**Signature**:
```php
public function onApiBeforeMain( &$main )
```

### ApiCheckCanExecute

**When**: Checking if API module can execute

**Use for**:
- Custom API permission checks
- Rate limiting specific modules

**Signature**:
```php
public function onApiCheckCanExecute( $module, $user, &$message )
```

## Special Page Hooks

### SpecialPageBeforeExecute

**When**: Before special page executes

**Use for**:
- Modifying special page behavior
- Adding content before page
- Blocking access

**Signature**:
```php
public function onSpecialPageBeforeExecute( $special, $subPage )
```

### SpecialPageAfterExecute

**When**: After special page executes

**Use for**: Adding content after page

## Recent Changes Hooks

### RecentChange_save

**When**: Saving recent change entry

**Use for**:
- Adding tags
- Modifying RC entry
- Logging changes

**Signature**:
```php
public function onRecentChange_save( $recentChange )
```

**Example**:
```php
public function onRecentChange_save( $recentChange ) {
	// Tag bot edits
	if ( $recentChange->getAttribute( 'rc_bot' ) ) {
		$recentChange->addTags( 'myextension-bot-edit' );
	}
}
```

### ChangesListSpecialPageQuery

**When**: Building query for changes list

**Use for**:
- Adding filters
- Modifying query conditions

## Watchlist Hooks

### WatchArticle

**When**: Article added to watchlist

**Use for**: Tracking watched pages

### UnwatchArticle

**When**: Article removed from watchlist

**Use for**: Cleanup, notifications

## Sidebar and Navigation Hooks

### SidebarBeforeOutput

**When**: Building sidebar

**Use for**:
- Adding sidebar sections
- Modifying navigation

**Signature**:
```php
public function onSidebarBeforeOutput( $skin, &$sidebar )
```

**Example**:
```php
public function onSidebarBeforeOutput( $skin, &$sidebar ) {
	$sidebar['myextension'] = [
		[
			'text' => 'Custom Link',
			'href' => '/wiki/Special:MyPage',
			'id' => 'n-myextension',
		],
	];
}
```

## Title and Link Hooks

### TitleExists

**When**: Checking if title exists

**Use for**: Custom existence logic

### LinkBegin

**When**: Building internal link

**Use for**:
- Modifying link attributes
- Custom link styling

**Signature**:
```php
public function onLinkBegin( $skin, $target, &$html, &$attribs, &$query, &$options, &$ret )
```

## Logging Hooks

### LogEventsListLineEnding

**When**: Formatting log line

**Use for**:
- Custom log formatting
- Adding extra information

## Content Model Hooks

### ContentModelCanBeUsedOn

**When**: Checking if content model can be used on page

**Use for**: Restricting content models to namespaces

## Category Hooks

### CategoryAfterPageAdded

**When**: Page added to category

**Use for**:
- Tracking categorization
- Triggering workflows

### CategoryAfterPageRemoved

**When**: Page removed from category

**Use for**: Cleanup, tracking

## Preferences Hooks

### GetPreferences

**When**: Building user preferences

**Use for**:
- Adding custom preferences
- Modifying preference form

**Signature**:
```php
public function onGetPreferences( $user, &$preferences )
```

**Example**:
```php
public function onGetPreferences( $user, &$preferences ) {
	$preferences['myextension-feature'] = [
		'type' => 'toggle',
		'label-message' => 'myextension-pref-feature',
		'section' => 'rendering/myextension',
	];

	$preferences['myextension-option'] = [
		'type' => 'select',
		'label-message' => 'myextension-pref-option',
		'section' => 'rendering/myextension',
		'options-messages' => [
			'myextension-option-1' => '1',
			'myextension-option-2' => '2',
		],
	];
}
```

## Email Hooks

### EmailUser

**When**: Sending email between users

**Use for**:
- Logging emails
- Modifying content
- Blocking spam

## Skin and Template Hooks

### SkinBuildSidebar

**When**: Building sidebar content

### SkinAfterContent

**When**: After main content

**Use for**: Adding footer content

## Job Queue Hooks

### JobQueueRedundant

**When**: Checking if job is redundant

**Use for**: Deduplicating jobs

## Hook Best Practices

### 1. Check Conditions Early

```php
public function onSomeHook( $param ) {
	// Quick checks first
	if ( !$this->isEnabled() ) {
		return;
	}

	// Expensive operations only if needed
	$this->doComplexProcessing();
}
```

### 2. Handle Errors Gracefully

```php
public function onSomeHook( $param ) {
	try {
		$this->riskyOperation();
	} catch ( Exception $e ) {
		wfDebugLog( 'MyExtension', 'Hook error: ' . $e->getMessage() );
		// Don't break MediaWiki
	}
}
```

### 3. Use Dependency Injection

```php
class MyHookHandler implements SomeHookInterface {
	private $cache;
	private $config;

	public function __construct( $cache, $config ) {
		$this->cache = $cache;
		$this->config = $config;
	}

	public function onSomeHook( $param ) {
		// Use injected dependencies
	}
}
```

### 4. Document Hook Handlers

```php
/**
 * Handle BeforePageDisplay hook
 *
 * Adds custom CSS and JavaScript modules to pages in main namespace.
 *
 * @param OutputPage $out
 * @param Skin $skin
 */
public function onBeforePageDisplay( $out, $skin ): void {
	// Implementation
}
```

### 5. Respect Hook Return Values

For abort hooks, always return appropriate values:
```php
public function onEditFilterMergedContent( $context, $content, $status, $summary, $user, $minoredit ) {
	if ( $shouldBlock ) {
		$status->fatal( 'error-message' );
		return false; // Abort
	}
	return true; // Continue
}
```

## Finding More Hooks

**Official documentation**: https://www.mediawiki.org/wiki/Manual:Hooks

**In MediaWiki code**:
```bash
# Search for hook definitions
grep -r "Hooks::run" includes/
grep -r "HookContainer->run" includes/
```

**Using IDE**: Search for interface implementations:
```php
// Hook interfaces are named like:
// MediaWiki\Hook\BeforePageDisplayHook
// MediaWiki\Page\Hook\PageSaveCompleteHook
```

**Check extension.json schema**: Lists available hooks

## Further Reading

- See `extension-points.md` for overview of all extension points
- See official hook documentation: https://www.mediawiki.org/wiki/Manual:Hooks
- See hook interface documentation: https://doc.wikimedia.org/mediawiki-core/master/php/namespaces.html
