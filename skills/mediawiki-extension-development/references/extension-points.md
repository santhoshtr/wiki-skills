# MediaWiki Extension Points Reference

<!-- grep: "extension points", "hooks", "special pages", "API modules", "parser functions", "content handlers" -->

Complete list of extension points available in MediaWiki for extending functionality.

## General Extension Points

### Hooks

**Purpose**: Inject custom code at specific execution points in MediaWiki

**When to use**: Modify behavior, add features, intercept actions

**Registration** (extension.json):
```json
{
	"Hooks": {
		"HookName": "MyClass::onHookName"
	}
}
```

**Modern HookHandlers** (MW 1.35+):
```json
{
	"HookHandlers": {
		"main": {
			"class": "MediaWiki\\Extension\\MyExt\\Hooks\\MainHookHandler"
		}
	},
	"Hooks": {
		"HookName": "main"
	}
}
```

**Example hooks**: See `hooks-reference.md` for detailed list

### Domain Events

**Purpose**: React to state changes in MediaWiki

**When to use**: Track changes, trigger workflows, maintain derived data

**Available since**: MediaWiki 1.44

**Example**:
```php
use MediaWiki\Deferred\DeferredUpdates;
use MediaWiki\Page\PageUpdatedEvent;

DeferredUpdates::addCallableUpdate( function () use ( $event ) {
	if ( $event instanceof PageUpdatedEvent ) {
		// Handle page update
	}
} );
```

**Common events**:
- PageUpdatedEvent
- PageDeletedEvent
- UserGroupsChangedEvent

### Jobs

**Purpose**: Perform asynchronous background tasks

**When to use**: Heavy processing, batch operations, delayed tasks

**Registration** (extension.json):
```json
{
	"JobClasses": {
		"MyExtensionJob": "MediaWiki\\Extension\\MyExt\\Jobs\\MyJob"
	}
}
```

**Implementation**:
```php
namespace MediaWiki\Extension\MyExt\Jobs;

use Job;

class MyJob extends Job {
	public function __construct( $title, $params ) {
		parent::__construct( 'MyExtensionJob', $title, $params );
	}

	public function run() {
		// Perform background task
		$data = $this->params['data'];
		// Process $data
		return true;
	}
}
```

**Queue job**:
```php
$job = new MyJob( $title, [ 'data' => $someData ] );
JobQueueGroup::singleton()->push( $job );
```

## Page Extension Points

### Special Pages

**Purpose**: Create custom pages accessible via `Special:PageName`

**When to use**: Admin interfaces, reports, forms, custom functionality

**Registration** (extension.json):
```json
{
	"SpecialPages": {
		"MyPage": "MediaWiki\\Extension\\MyExt\\Specials\\SpecialMyPage"
	}
}
```

**Implementation**:
```php
class SpecialMyPage extends SpecialPage {
	public function __construct() {
		parent::__construct( 'MyPage' );
	}

	public function execute( $subPage ) {
		$this->setHeaders();
		$this->outputHeader();
		// Page content
	}
}
```

**Types**:
- Regular special pages (accessible to all)
- Restricted special pages (require user rights)
- Unlisted special pages (not shown on Special:SpecialPages)

### Page Actions

**Purpose**: Add custom actions triggered by `?action=myaction`

**When to use**: Page-specific operations (export, validate, process)

**Registration** (extension.json):
```json
{
	"Actions": {
		"myaction": "MediaWiki\\Extension\\MyExt\\Actions\\MyAction"
	}
}
```

**Implementation**:
```php
class MyAction extends FormlessAction {
	public function getName() {
		return 'myaction';
	}

	public function show() {
		$this->getOutput()->addHTML( '<p>Custom action content</p>' );
	}
}
```

**Usage**: Navigate to any page with `?action=myaction`

### Tracking Categories

**Purpose**: Automatically categorize pages based on criteria

**When to use**: Track pages with specific properties or issues

**Registration** (extension.json):
```json
{
	"TrackingCategories": [
		"myextension-tracking-category"
	]
}
```

**Add messages** (i18n/en.json):
```json
{
	"myextension-tracking-category": "Pages processed by MyExtension",
	"myextension-tracking-category-desc": "Pages that have been processed"
}
```

**Add pages to category**:
```php
$parser->addTrackingCategory( 'myextension-tracking-category' );
```

## Content Extension Points

### Parser Hooks (Extending Wiki Markup)

#### Custom Tags

**Purpose**: Add XML-style tags like `<myextension>content</myextension>`

**Registration**:
```php
public function onParserFirstCallInit( $parser ) {
	$parser->setHook( 'myextension', [ $this, 'renderTag' ] );
}

public function renderTag( $input, array $args, $parser, $frame ) {
	return '<div class="myext">' . htmlspecialchars( $input ) . '</div>';
}
```

**Usage in wikitext**:
```wiki
<myextension attr="value">
Content here
</myextension>
```

#### Parser Functions

**Purpose**: Add template-style functions like `{{#myfunction:arg1|arg2}}`

**Registration**:
```php
public function onParserFirstCallInit( $parser ) {
	$parser->setFunctionHook( 'myfunction', [ $this, 'renderFunction' ] );
}

public function renderFunction( $parser, $arg1 = '', $arg2 = '' ) {
	$result = /* process arguments */;
	return [ $result, 'noparse' => true ];
}
```

**Usage in wikitext**:
```wiki
{{#myfunction:value1|value2}}
```

#### Magic Words / Variables

**Purpose**: Add variables like `{{CURRENTYEAR}}`

**Registration**:
```php
public function onMagicWordwgVariableIDs( &$variableIDs ) {
	$variableIDs[] = 'mycustomvar';
}

public function onParserGetVariableValueSwitch( $parser, &$cache, $magicWordId, &$ret ) {
	if ( $magicWordId === 'mycustomvar' ) {
		$ret = 'value';
	}
}
```

**Usage in wikitext**:
```wiki
{{MYCUSTOMVAR}}
```

### Content Handlers

**Purpose**: Support custom content models beyond wikitext

**When to use**: Store and render non-wikitext content (JSON, CSS, Lua, etc.)

**Registration** (extension.json):
```json
{
	"ContentHandlers": {
		"mycontentmodel": "MediaWiki\\Extension\\MyExt\\Content\\MyContentHandler"
	}
}
```

**Implementation**:
```php
class MyContentHandler extends TextContentHandler {
	public function __construct( $modelId = 'mycontentmodel' ) {
		parent::__construct( $modelId, [ CONTENT_FORMAT_TEXT ] );
	}

	public function makeEmptyContent() {
		return new MyContent( '' );
	}
}
```

**Built-in content models**:
- `wikitext` - Wiki markup
- `javascript` - JavaScript code
- `css` - CSS code
- `json` - JSON data
- `text` - Plain text

### Media Handlers

**Purpose**: Support custom media file types

**When to use**: Handle file formats not supported by default

**Registration** (extension.json):
```json
{
	"MediaHandlers": {
		"image/svg+xml": "MediaWiki\\Extension\\MyExt\\Media\\SvgHandler"
	}
}
```

**Implementation**:
```php
class MyMediaHandler extends ImageHandler {
	public function mustRender( $file ) {
		return true;
	}

	public function getThumbType( $ext, $mime, $params = null ) {
		return [ 'png', 'image/png' ];
	}
}
```

## API Extension Points

### Action API Modules

**Purpose**: Extend MediaWiki's `api.php` with custom actions

**When to use**: Provide programmatic access to extension features

**Registration** (extension.json):
```json
{
	"APIModules": {
		"myaction": "MediaWiki\\Extension\\MyExt\\Api\\ApiMyAction"
	}
}
```

**Implementation**:
```php
class ApiMyAction extends ApiBase {
	public function execute() {
		$params = $this->extractRequestParams();
		$result = [ 'success' => true ];
		$this->getResult()->addValue( null, $this->getModuleName(), $result );
	}

	public function getAllowedParams() {
		return [
			'param1' => [
				ApiBase::PARAM_TYPE => 'string',
				ApiBase::PARAM_REQUIRED => true,
			],
		];
	}
}
```

**Usage**: `api.php?action=myaction&param1=value`

**Module types**:
- `APIModules` - Base action modules (e.g., `action=myaction`)
- `APIListModules` - Query list modules (e.g., `action=query&list=mylist`)
- `APIMetaModules` - Meta information modules (e.g., `action=query&meta=myinfo`)
- `APIQueryModules` - Query property modules (e.g., `action=query&prop=myprop`)

#### APIListModules (Query List Modules)

**Purpose**: Return lists of pages, users, or custom items

**When to use**: Creating query modules that generate lists

**Registration** (extension.json):
```json
{
	"APIListModules": {
		"mylist": "MediaWiki\\Extension\\MyExt\\Api\\ApiQueryMyList"
	}
}
```

**Implementation**:
```php
class ApiQueryMyList extends ApiQueryBase {
	public function __construct( $query, $moduleName ) {
		// Third parameter is prefix for parameters
		parent::__construct( $query, $moduleName, 'ml' );
	}

	public function execute() {
		$params = $this->extractRequestParams();
		$items = [ /* query results */ ];
		$this->getResult()->addValue( [ 'query', $this->getModuleName() ], 'items', $items );
	}

	public function getAllowedParams() {
		return [
			'limit' => [
				ApiBase::PARAM_TYPE => 'integer',
				ApiBase::PARAM_DFLT => 10,
			],
		];
	}
}
```

**Usage**: `api.php?action=query&list=mylist&mllimit=10`

**Key differences from APIModules**:
- Extends `ApiQueryBase` instead of `ApiBase`
- Uses parameter prefix (third constructor argument)
- Results nested under `query` in API response
- Standard query continuation support

### REST API Handlers

**Purpose**: Modern REST API endpoints

**When to use**: RESTful APIs, modern integrations

**Available since**: MediaWiki 1.35

**Registration** (extension.json):
```json
{
	"RestRoutes": [
		{
			"path": "/myextension/item/{id}",
			"method": "GET",
			"class": "MediaWiki\\Extension\\MyExt\\Rest\\GetItemHandler"
		}
	]
}
```

**Implementation**:
```php
class GetItemHandler extends SimpleHandler {
	public function run( $id ) {
		return [ 'id' => $id, 'data' => '...' ];
	}
}
```

**Usage**: `rest.php/myextension/item/123`

## Moderation Extension Points

### Log Types

**Purpose**: Add custom log entries to Special:Log

**When to use**: Track administrative actions, important events

**Registration** (extension.json):
```json
{
	"LogTypes": [ "myextension" ],
	"LogActionsHandlers": {
		"myextension/action": "LogFormatter"
	}
}
```

**Add log entry**:
```php
$logEntry = new ManualLogEntry( 'myextension', 'action' );
$logEntry->setPerformer( $user );
$logEntry->setTarget( $title );
$logEntry->setComment( 'Reason for action' );
$logEntry->setParameters( [ 'param' => 'value' ] );
$logId = $logEntry->insert();
```

**View logs**: `Special:Log/myextension`

### Recent Changes Flags

**Purpose**: Add custom flags to Recent Changes, Watchlist, Related Changes

**When to use**: Highlight special types of edits

**Registration** (extension.json):
```json
{
	"RecentChangesFlags": {
		"myextension-flag": {
			"letter": "E",
			"title": "myextension-flag-title",
			"legend": "myextension-flag-legend",
			"class": "myextension-flag"
		}
	}
}
```

**Add flag to change**:
```php
// In hook: RecentChange_save
public function onRecentChange_save( $recentChange ) {
	if ( /* some condition */ ) {
		$recentChange->addTags( 'myextension-flag' );
	}
}
```

### Revision Tags

**Purpose**: Annotate revisions with tags

**When to use**: Mark edits by tool, method, or characteristic

**Registration** (extension.json):
```json
{
	"ChangeTags": [
		"myextension-tool"
	]
}
```

**Add messages**:
```json
{
	"tag-myextension-tool": "MyExtension Tool",
	"tag-myextension-tool-description": "Edits made using MyExtension"
}
```

**Apply tag**:
```php
ChangeTags::addTags( 'myextension-tool', null, $revisionId );
```

## Authentication Extension Points

### Authentication Providers

**Purpose**: Custom login mechanisms

**When to use**: OAuth, LDAP, SSO, custom auth systems

**Registration** (extension.json):
```json
{
	"AuthManagerAutoConfig": {
		"primaryauth": {
			"MyAuthProvider": {
				"class": "MediaWiki\\Extension\\MyExt\\Auth\\MyAuthProvider",
				"sort": 0
			}
		}
	}
}
```

**Implementation**:
```php
class MyAuthProvider extends AbstractPrimaryAuthenticationProvider {
	public function beginPrimaryAuthentication( array $reqs ) {
		// Authenticate user
	}

	public function accountCreationType() {
		return self::TYPE_NONE;
	}
}
```

### Session Providers

**Purpose**: Custom session management

**When to use**: Alternative session storage, custom session logic

**Registration** (extension.json):
```json
{
	"SessionProviders": {
		"MySessionProvider": {
			"class": "MediaWiki\\Extension\\MyExt\\Session\\MySessionProvider",
			"args": []
		}
	}
}
```

## Resource Loading

### ResourceLoader Modules

**Purpose**: Load JavaScript, CSS, and other frontend resources

**When to use**: Add client-side functionality

**Registration** (extension.json):
```json
{
	"ResourceModules": {
		"ext.myextension.init": {
			"scripts": "resources/js/init.js",
			"styles": "resources/css/styles.css",
			"dependencies": [ "mediawiki.api", "jquery.ui" ],
			"messages": [ "myextension-message" ]
		},
		"ext.myextension.module": {
			"packageFiles": [
				"resources/js/module.js",
				"resources/js/utils.js"
			],
			"dependencies": [ "mediawiki.util" ],
			"messages": [ "myextension-module-message" ]
		}
	}
}
```

**Load module**:
```php
$out->addModules( 'ext.myextension.init' );
```

**Module types**:
- `scripts` - Traditional concatenated JavaScript files
- `packageFiles` - ES6 modules with `require()` and `module.exports` (MW 1.33+)
- Style-only modules
- Templates (mustache)

**packageFiles example**:
```javascript
// utils.js
module.exports = {
	formatData: function(data) {
		return data.toUpperCase();
	}
};

// module.js
var utils = require('./utils.js');
module.exports = {
	init: function() {
		var result = utils.formatData('hello');
	}
};
```

## Database Integration

### Schema Updates

**Purpose**: Create and update database tables

**When to use**: Store extension data

**Registration**:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$updater->addExtensionTable(
		'myextension_table',
		__DIR__ . '/../sql/tables.json'
	);
}
```

See `database-schema.md` for complete details.

## Internationalization

### Message Loading

**Purpose**: Provide translatable user interface text

**Registration** (extension.json):
```json
{
	"MessagesDirs": {
		"MyExtension": [ "i18n", "i18n/api" ]
	}
}
```

See `localization-guide.md` for complete details.

### ExtensionMessagesFiles

**Purpose**: Special message files for aliases and magic words

**When to use**: Special page aliases, parser function translations, magic word translations

**Registration** (extension.json):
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
$specialPageAliases = [];

$specialPageAliases['en'] = [
	'MyPage' => [ 'MyPage', 'My Page' ],
];

$specialPageAliases['nl'] = [
	'MyPage' => [ 'MijnPagina' ],
];
```

**Magic words** (`MyExtension.i18n.magic.php`):
```php
<?php
$magicWords = [];

$magicWords['en'] = [
	'myfunction' => [ 0, 'myfunction' ],
	'myword' => [ 0, 'MYWORD' ],
];

$magicWords['nl'] = [
	'myfunction' => [ 0, 'mijnfunctie' ],
	'myword' => [ 0, 'MIJNWOORD' ],
];
```

See `localization-guide.md` for complete details.

## Testing

### QUnitTestModule

**Purpose**: JavaScript unit tests using QUnit framework

**When to use**: Testing ResourceLoader modules

**Registration** (extension.json):
```json
{
	"QUnitTestModule": {
		"localBasePath": "tests/qunit/",
		"remoteExtPath": "MyExtension/tests/qunit/",
		"scripts": [
			"ext.myextension.test.js"
		],
		"dependencies": [
			"ext.myextension.module"
		]
	}
}
```

**Test file structure**:
```javascript
QUnit.module( 'ext.myextension', QUnit.newMwEnvironment(), function ( hooks ) {
	hooks.beforeEach( function () {
		// Setup
	} );

	QUnit.test( 'Test name', function ( assert ) {
		var module = require( 'ext.myextension.module' );
		assert.strictEqual( module.doSomething(), 'expected', 'Description' );
	} );
} );
```

**Run tests**: Navigate to `Special:JavaScriptTest/qunit`

## Configuration

### Extension Configuration

**Purpose**: User-configurable settings

**Registration** (extension.json):
```json
{
	"config": {
		"MyExtensionSetting": {
			"value": "default",
			"description": "Description of setting"
		}
	}
}
```

**Access in code**:
```php
$config = MediaWikiServices::getInstance()->getMainConfig();
$value = $config->get( 'MyExtensionSetting' );
```

**Override in LocalSettings.php**:
```php
$wgMyExtensionSetting = 'custom value';
```

## Permissions

### User Rights

**Purpose**: Define custom permissions

**Registration** (extension.json):
```json
{
	"AvailableRights": [
		"myextension-action"
	],
	"GroupPermissions": {
		"sysop": {
			"myextension-action": true
		}
	}
}
```

**Check permission**:
```php
if ( !$user->isAllowed( 'myextension-action' ) ) {
	throw new PermissionsError( 'myextension-action' );
}
```

## Namespaces

### Custom Namespaces

**Purpose**: Add custom namespaces for content organization

**Registration** (extension.json):
```json
{
	"namespaces": [
		{
			"id": 3000,
			"constant": "NS_MYEXTENSION",
			"name": "MyExtension",
			"subpages": true,
			"content": true,
			"defaultcontentmodel": "wikitext"
		},
		{
			"id": 3001,
			"constant": "NS_MYEXTENSION_TALK",
			"name": "MyExtension_talk",
			"subpages": true
		}
	]
}
```

**Usage**: `[[MyExtension:PageName]]`

**Namespace IDs**: Use 3000+ for custom namespaces

## Quick Reference: Choosing Extension Points

| Need | Extension Point |
|------|-----------------|
| Modify core behavior | Hooks |
| Add admin interface | Special Page |
| Page-specific action | Action |
| Programmatic API | API Module (Action or REST) |
| Custom wiki syntax | Parser Hook (tag/function) |
| Background processing | Job |
| Store data | Database Tables |
| Track events | Log Type |
| Mark edits | Revision Tags |
| Custom content type | Content Handler |
| File format support | Media Handler |
| User interface text | i18n Messages |
| User configuration | Config Variables |
| Custom permissions | User Rights |
| Custom login | Auth Provider |
| Frontend code | ResourceLoader Module |

## Further Reading

- See `hooks-reference.md` for detailed hook documentation
- See `database-schema.md` for database integration patterns
- See `localization-guide.md` for internationalization details
- See official documentation: https://www.mediawiki.org/wiki/Manual:Developing_extensions
