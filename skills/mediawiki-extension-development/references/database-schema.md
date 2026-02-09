# Database Schema and Integration Guide

<!-- grep: "database", "schema", "tables", "SQL", "LoadExtensionSchemaUpdates", "select", "insert", "update" -->

Complete guide to adding and using database tables in MediaWiki extensions.

## Core Principles

1. **Never modify core tables** - Always create custom tables
2. **Use table prefixes** - Name tables `myextension_tablename`
3. **Support multiple databases** - MySQL, PostgreSQL, SQLite
4. **Use abstract schema** - JSON schema format (MW 1.39+) or multiple SQL files
5. **Handle migrations** - Use proper update mechanisms

## Creating Tables

### Abstract Schema (Recommended, MW 1.39+)

Create `sql/tables.json`:

```json
[
	{
		"name": "myextension_items",
		"comment": "Stores items managed by MyExtension",
		"columns": [
			{
				"name": "item_id",
				"type": "integer",
				"options": {
					"autoincrement": true,
					"notnull": true,
					"unsigned": true
				}
			},
			{
				"name": "item_name",
				"type": "string",
				"options": { "length": 255, "notnull": true }
			},
			{
				"name": "item_description",
				"type": "text",
				"options": { "notnull": false }
			},
			{
				"name": "item_user_id",
				"type": "integer",
				"options": { "notnull": true, "unsigned": true }
			},
			{
				"name": "item_created",
				"type": "mwtimestamp",
				"options": { "notnull": true }
			},
			{
				"name": "item_modified",
				"type": "mwtimestamp",
				"options": { "notnull": false }
			}
		],
		"indexes": [
			{
				"name": "item_name",
				"columns": ["item_name"],
				"unique": false
			},
			{
				"name": "item_user_created",
				"columns": ["item_user_id", "item_created"],
				"unique": false
			}
		],
		"pk": ["item_id"]
	}
]
```

**Column types**:
- `integer` - INT
- `string` - VARCHAR
- `text` - TEXT
- `blob` - BLOB
- `float` - FLOAT
- `decimal` - DECIMAL
- `mwtimestamp` - MediaWiki timestamp (BINARY(14))
- `mwbigint` - BIGINT

### SQL Files (Legacy Method)

Create separate files for each database:

**`sql/mysql/tables.sql`**:
```sql
CREATE TABLE IF NOT EXISTS /*_*/myextension_items (
	item_id INT UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
	item_name VARCHAR(255) NOT NULL,
	item_description TEXT,
	item_user_id INT UNSIGNED NOT NULL,
	item_created BINARY(14) NOT NULL,
	item_modified BINARY(14) DEFAULT NULL,

	INDEX item_name (item_name),
	INDEX item_user_created (item_user_id, item_created)
) /*$wgDBTableOptions*/;
```

**`sql/postgres/tables.sql`**:
```sql
CREATE TABLE IF NOT EXISTS myextension_items (
	item_id SERIAL PRIMARY KEY,
	item_name VARCHAR(255) NOT NULL,
	item_description TEXT,
	item_user_id INT NOT NULL,
	item_created TIMESTAMPTZ NOT NULL,
	item_modified TIMESTAMPTZ DEFAULT NULL
);

CREATE INDEX IF NOT EXISTS item_name ON myextension_items (item_name);
CREATE INDEX IF NOT EXISTS item_user_created ON myextension_items (item_user_id, item_created);
```

**`sql/sqlite/tables.sql`**:
```sql
CREATE TABLE IF NOT EXISTS /*_*/myextension_items (
	item_id INTEGER PRIMARY KEY AUTOINCREMENT,
	item_name TEXT NOT NULL,
	item_description TEXT,
	item_user_id INTEGER NOT NULL,
	item_created BLOB NOT NULL,
	item_modified BLOB DEFAULT NULL
);

CREATE INDEX IF NOT EXISTS item_name ON /*_*/myextension_items (item_name);
CREATE INDEX IF NOT EXISTS item_user_created ON /*_*/myextension_items (item_user_id, item_created);
```

## Registering Schema Updates

Use `LoadExtensionSchemaUpdates` hook:

```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$dir = dirname( __DIR__, 2 );

	// For abstract schema (MW 1.39+)
	$updater->addExtensionTable(
		'myextension_items',
		"$dir/sql/tables.json"
	);

	// OR for SQL files (legacy)
	// $dbType = $updater->getDB()->getType();
	// $updater->addExtensionTable(
	// 	'myextension_items',
	// 	"$dir/sql/$dbType/tables.sql"
	// );
}
```

### Multi-Database Support

Support MySQL, PostgreSQL, and SQLite using abstract schema and generated SQL files:

**Directory structure**:
```
sql/
├── tables.json              # Abstract schema definition
├── tables-generated.sql     # Generated MySQL SQL
├── postgres/
│   └── tables-generated.sql # Generated PostgreSQL SQL
└── sqlite/
    └── tables-generated.sql # Generated SQLite SQL
```

**Generate SQL from abstract schema**:
```bash
# MySQL
php maintenance/generateSchemaSql.php \
    --json sql/tables.json \
    --sql sql/tables-generated.sql

# PostgreSQL
php maintenance/generateSchemaSql.php \
    --json sql/tables.json \
    --sql sql/postgres/tables-generated.sql \
    --type postgres

# SQLite
php maintenance/generateSchemaSql.php \
    --json sql/tables.json \
    --sql sql/sqlite/tables-generated.sql \
    --type sqlite
```

**Hook handler with database detection**:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$dbType = $updater->getDB()->getType();
	$dir = __DIR__ . '/../sql';

	// MySQL uses root directory, others use subdirectories
	if ( $dbType !== 'mysql' ) {
		$dir .= "/$dbType";
	}

	$updater->addExtensionTable(
		'myextension_items',
		"$dir/tables-generated.sql"
	);
}
```

**Why use abstract schema**:
- Single source of truth for all database types
- Automatic conversion to database-specific SQL
- Consistent schema across different installations
- Easier maintenance and updates

**When to use direct SQL files**:
- Legacy extensions (MediaWiki < 1.39)
- Database-specific features or optimizations
- Existing extensions being gradually migrated

## Running Updates

After adding tables, run:
```bash
php maintenance/update.php
```

## Database Operations

### Getting Database Connections

```php
// For reads (use replicas when possible)
$dbr = wfGetDB( DB_REPLICA );

// For writes (always use primary)
$dbw = wfGetDB( DB_PRIMARY );

// Or via services
$dbr = MediaWikiServices::getInstance()
	->getDBLoadBalancer()
	->getConnection( DB_REPLICA );
```

### Insert

**Single row**:
```php
$dbw = wfGetDB( DB_PRIMARY );
$dbw->insert(
	'myextension_items',
	[
		'item_name' => 'Example Item',
		'item_description' => 'Description here',
		'item_user_id' => $user->getId(),
		'item_created' => $dbw->timestamp(),
	],
	__METHOD__
);

$itemId = $dbw->insertId();
```

**Multiple rows**:
```php
$dbw->insert(
	'myextension_items',
	[
		[ 'item_name' => 'Item 1', 'item_user_id' => 1, 'item_created' => $dbw->timestamp() ],
		[ 'item_name' => 'Item 2', 'item_user_id' => 2, 'item_created' => $dbw->timestamp() ],
		[ 'item_name' => 'Item 3', 'item_user_id' => 3, 'item_created' => $dbw->timestamp() ],
	],
	__METHOD__
);
```

**Insert or ignore duplicate**:
```php
$dbw->insert(
	'myextension_items',
	[ 'item_name' => 'Example', 'item_user_id' => 1, 'item_created' => $dbw->timestamp() ],
	__METHOD__,
	[ 'IGNORE' ]
);
```

### Select

**Basic select**:
```php
$dbr = wfGetDB( DB_REPLICA );
$row = $dbr->selectRow(
	'myextension_items',
	[ 'item_id', 'item_name', 'item_description' ],
	[ 'item_id' => 123 ],
	__METHOD__
);

if ( $row ) {
	echo $row->item_name;
}
```

**Multiple rows**:
```php
$result = $dbr->select(
	'myextension_items',
	[ 'item_id', 'item_name' ],
	[ 'item_user_id' => $user->getId() ],
	__METHOD__,
	[
		'ORDER BY' => 'item_created DESC',
		'LIMIT' => 10,
	]
);

foreach ( $result as $row ) {
	echo $row->item_name . "\n";
}
```

**Count**:
```php
$count = $dbr->selectField(
	'myextension_items',
	'COUNT(*)',
	[ 'item_user_id' => $user->getId() ],
	__METHOD__
);
```

**Join tables**:
```php
$result = $dbr->select(
	[ 'i' => 'myextension_items', 'u' => 'user' ],
	[ 'i.item_name', 'u.user_name' ],
	[ 'i.item_user_id > 0' ],
	__METHOD__,
	[],
	[ 'u' => [ 'JOIN', 'i.item_user_id = u.user_id' ] ]
);
```

### Update

**Basic update**:
```php
$dbw = wfGetDB( DB_PRIMARY );
$dbw->update(
	'myextension_items',
	[
		'item_name' => 'Updated Name',
		'item_modified' => $dbw->timestamp()
	],
	[ 'item_id' => 123 ],
	__METHOD__
);

$affectedRows = $dbw->affectedRows();
```

**Conditional update**:
```php
$dbw->update(
	'myextension_items',
	[ 'item_description' => 'New description' ],
	[
		'item_user_id' => $user->getId(),
		'item_created > ' . $dbw->addQuotes( $dbw->timestamp( time() - 3600 ) )
	],
	__METHOD__
);
```

### Delete

**Basic delete**:
```php
$dbw = wfGetDB( DB_PRIMARY );
$dbw->delete(
	'myextension_items',
	[ 'item_id' => 123 ],
	__METHOD__
);
```

**Conditional delete**:
```php
$dbw->delete(
	'myextension_items',
	[
		'item_user_id' => $user->getId(),
		'item_created < ' . $dbw->addQuotes( $dbw->timestamp( time() - 86400 * 30 ) )
	],
	__METHOD__
);
```

### Upsert (Insert or Update)

```php
$dbw->upsert(
	'myextension_items',
	[
		'item_id' => 123,
		'item_name' => 'Name',
		'item_user_id' => 1,
		'item_created' => $dbw->timestamp()
	],
	[ 'item_id' ], // Unique key
	[
		'item_name' => 'Updated Name',
		'item_modified' => $dbw->timestamp()
	],
	__METHOD__
);
```

## Transactions

**Basic transaction**:
```php
$dbw = wfGetDB( DB_PRIMARY );
$dbw->startAtomic( __METHOD__ );

try {
	$dbw->insert( 'myextension_items', [ /* data */ ], __METHOD__ );
	$dbw->update( 'myextension_metadata', [ /* data */ ], [ /* where */ ], __METHOD__ );
	$dbw->endAtomic( __METHOD__ );
} catch ( Exception $e ) {
	$dbw->rollback( __METHOD__ );
	throw $e;
}
```

## Query Conditions

### Basic Conditions

```php
// Equals
[ 'item_id' => 123 ]

// Multiple conditions (AND)
[ 'item_user_id' => 1, 'item_name' => 'Example' ]

// IN clause
[ 'item_id' => [ 1, 2, 3, 4 ] ]

// NOT IN
[ 'item_id != ' . $dbr->buildIntegerCast( $dbr->buildSelectSubquery( ... ) ) ]
```

### Complex Conditions

```php
// OR conditions
$dbr->makeList( [
	'item_user_id' => 1,
	'item_name' => 'Public'
], IDatabase::LIST_OR )

// Greater than
[ 'item_created > ' . $dbr->addQuotes( $timestamp ) ]

// LIKE
[ 'item_name' . $dbr->buildLike( 'prefix', $dbr->anyString() ) ]

// BETWEEN
[ 'item_created BETWEEN ' . $dbr->addQuotes( $start ) . ' AND ' . $dbr->addQuotes( $end ) ]
```

## Indexes

### When to Add Indexes

Add indexes for:
- Columns used in WHERE clauses
- Columns used in JOIN conditions
- Columns used in ORDER BY
- Foreign keys

**Don't over-index**:
- Every index slows writes
- Only index frequently queried columns
- Combine related columns into composite indexes

### Composite Indexes

Order matters - most selective column first:
```json
{
	"name": "user_created",
	"columns": ["item_user_id", "item_created"],
	"unique": false
}
```

This index helps queries like:
- `WHERE item_user_id = 1`
- `WHERE item_user_id = 1 ORDER BY item_created`

But not:
- `WHERE item_created > timestamp` (doesn't start with item_user_id)

### Unique Indexes

```json
{
	"name": "item_name_unique",
	"columns": ["item_name"],
	"unique": true
}
```

## Schema Migrations

### Adding a New Field

Create patch file `sql/patches/add-item-category.json`:
```json
[
	{
		"name": "myextension_items",
		"columns": [
			{
				"name": "item_category",
				"type": "string",
				"options": { "length": 100, "notnull": false, "default": null }
			}
		]
	}
]
```

Register in hook:
```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$dir = dirname( __DIR__, 2 );

	$updater->addExtensionField(
		'myextension_items',
		'item_category',
		"$dir/sql/patches/add-item-category.json"
	);
}
```

### Adding an Index

Create `sql/patches/add-name-index.sql`:
```sql
CREATE INDEX /*i*/item_name ON /*_*/myextension_items (item_name);
```

Register:
```php
$updater->addExtensionIndex(
	'myextension_items',
	'item_name',
	"$dir/sql/patches/add-name-index.sql"
);
```

### Modifying Data

For data migrations, use post-update maintenance:

```php
public function onLoadExtensionSchemaUpdates( $updater ) {
	$updater->addPostDatabaseUpdateMaintenance(
		MyDataMigrationMaintenance::class
	);
}
```

Create `maintenance/MyDataMigration.php`:
```php
class MyDataMigrationMaintenance extends LoggedUpdateMaintenance {
	public function getUpdateKey() {
		return 'myextension-data-migration-v1';
	}

	protected function doDBUpdates() {
		$dbw = $this->getDB( DB_PRIMARY );

		// Perform migration
		$dbw->update(
			'myextension_items',
			[ 'item_category' => 'general' ],
			[ 'item_category IS NULL' ],
			__METHOD__
		);

		return true;
	}
}
```

## Best Practices

### 1. Always Use Prepared Statements

✓ **Correct**:
```php
$dbr->select(
	'myextension_items',
	'*',
	[ 'item_name' => $userInput ], // Automatically escaped
	__METHOD__
);
```

✗ **NEVER do this**:
```php
$sql = "SELECT * FROM myextension_items WHERE item_name = '$userInput'";
$dbr->query( $sql ); // SQL injection vulnerability!
```

### 2. Use DB_REPLICA for Reads

```php
// Reads - use replica
$dbr = wfGetDB( DB_REPLICA );
$result = $dbr->select( ... );

// Writes - use primary
$dbw = wfGetDB( DB_PRIMARY );
$dbw->insert( ... );
```

### 3. Specify __METHOD__

Always pass `__METHOD__` for query tracking:
```php
$dbr->select(
	'myextension_items',
	'*',
	[],
	__METHOD__ // Important for debugging
);
```

### 4. Use Table Prefixes

```php
// Correct - will use wiki's table prefix
$dbr->select( 'myextension_items', ... );

// In SQL files, use /*_*/ placeholder
CREATE TABLE /*_*/myextension_items ( ... );
```

### 5. Handle Timestamps Correctly

```php
// Get current timestamp
$timestamp = $dbw->timestamp();

// Convert Unix timestamp
$timestamp = $dbw->timestamp( time() );

// Use in queries
$dbr->select(
	'myextension_items',
	'*',
	[ 'item_created > ' . $dbr->addQuotes( $timestamp ) ],
	__METHOD__
);
```

### 6. Batch Operations

For large datasets, batch operations:
```php
$batchSize = 100;
$start = 0;

do {
	$rows = $dbr->select(
		'myextension_items',
		'*',
		[],
		__METHOD__,
		[
			'LIMIT' => $batchSize,
			'OFFSET' => $start,
		]
	);

	foreach ( $rows as $row ) {
		// Process row
	}

	$start += $batchSize;
} while ( $rows->numRows() === $batchSize );
```

### 7. Check Table Existence

```php
$dbr = wfGetDB( DB_REPLICA );
if ( $dbr->tableExists( 'myextension_items', __METHOD__ ) ) {
	// Query table
}
```

## Performance Optimization

### Use Appropriate Indexes

```php
// This query needs index on item_user_id
$result = $dbr->select(
	'myextension_items',
	'*',
	[ 'item_user_id' => 123 ],
	__METHOD__
);

// This needs composite index on (item_user_id, item_created)
$result = $dbr->select(
	'myextension_items',
	'*',
	[ 'item_user_id' => 123 ],
	__METHOD__,
	[ 'ORDER BY' => 'item_created DESC' ]
);
```

### Select Only Needed Fields

```php
// ✓ Good
$result = $dbr->select(
	'myextension_items',
	[ 'item_id', 'item_name' ],
	[],
	__METHOD__
);

// ✗ Bad - wastes bandwidth
$result = $dbr->select(
	'myextension_items',
	'*',
	[],
	__METHOD__
);
```

### Use LIMIT

```php
$result = $dbr->select(
	'myextension_items',
	'*',
	[],
	__METHOD__,
	[ 'LIMIT' => 100 ] // Prevent huge result sets
);
```

### Cache Query Results

```php
$cache = MediaWikiServices::getInstance()->getMainWANObjectCache();
$key = $cache->makeKey( 'myextension', 'items', $userId );

$items = $cache->getWithSetCallback(
	$key,
	$cache::TTL_HOUR,
	function () use ( $userId ) {
		$dbr = wfGetDB( DB_REPLICA );
		return $dbr->select( /* ... */ );
	}
);
```

## Testing

### Unit Tests

```php
class MyDatabaseTest extends MediaWikiIntegrationTestCase {
	protected function setUp(): void {
		parent::setUp();
		$this->tablesUsed[] = 'myextension_items';
	}

	public function testInsert() {
		$dbw = $this->db;
		$dbw->insert(
			'myextension_items',
			[
				'item_name' => 'Test',
				'item_user_id' => 1,
				'item_created' => $dbw->timestamp()
			],
			__METHOD__
		);

		$count = $dbw->selectField(
			'myextension_items',
			'COUNT(*)',
			[ 'item_name' => 'Test' ],
			__METHOD__
		);

		$this->assertEquals( 1, $count );
	}
}
```

## Common Patterns

### Foreign Keys

While MediaWiki doesn't enforce foreign keys at database level, maintain referential integrity in code:

```php
// When inserting
$userId = $user->getId();
if ( !$userId ) {
	throw new InvalidArgumentException( 'Invalid user' );
}

$dbw->insert(
	'myextension_items',
	[ 'item_user_id' => $userId, /* ... */ ],
	__METHOD__
);
```

### Soft Deletes

Instead of deleting rows, mark as deleted:

```php
// Add column: item_deleted BINARY(14) DEFAULT NULL

// "Delete" by marking
$dbw->update(
	'myextension_items',
	[ 'item_deleted' => $dbw->timestamp() ],
	[ 'item_id' => 123 ],
	__METHOD__
);

// Query only non-deleted
$result = $dbr->select(
	'myextension_items',
	'*',
	[ 'item_deleted IS NULL' ],
	__METHOD__
);
```

### Pagination

```php
$limit = 20;
$offset = ( $page - 1 ) * $limit;

$result = $dbr->select(
	'myextension_items',
	'*',
	[],
	__METHOD__,
	[
		'LIMIT' => $limit,
		'OFFSET' => $offset,
		'ORDER BY' => 'item_created DESC'
	]
);

// Get total count for pagination
$total = $dbr->selectField(
	'myextension_items',
	'COUNT(*)',
	[],
	__METHOD__
);

$totalPages = ceil( $total / $limit );
```

## Further Reading

- MediaWiki Database Access: https://www.mediawiki.org/wiki/Manual:Database_access
- IDatabase Interface: https://doc.wikimedia.org/mediawiki-core/master/php/interfaceWikimedia_1_1Rdbms_1_1IDatabase.html
- Schema Documentation: https://www.mediawiki.org/wiki/Manual:Schema_changes
