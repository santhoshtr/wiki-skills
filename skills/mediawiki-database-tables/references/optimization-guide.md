# Query Optimization Guide

In-depth guide to optimizing queries against the MediaWiki database. This guide covers the principles and techniques for writing fast, efficient queries.

## Database Architecture

### Primary vs Replica Databases

MediaWiki uses a master-slave (primary-replica) replication architecture:

- **Primary (Master)** - The source of truth; all writes go here
- **Replicas (Slaves)** - Read-only copies that lag behind primary
- **Load Balancer** - Routes connections to appropriate server

### Replica Lag

The primary and replicas are synchronized via binary log replication. This introduces lag:

- **Typical lag** - 0-1 seconds
- **Heavy load** - Can reach 5-60 seconds
- **During maintenance** - May be much higher

**Important:** Always assume replicas might be 1-5 seconds behind.

### Connection Types

```php
$services = MediaWikiServices::getInstance();
$lb = $services->getDBLoadBalancer();

// Get replica connection (read-only)
$dbr = $lb->getConnection( DB_REPLICA );

// Get primary connection (read-write)
$dbw = $lb->getConnection( DB_PRIMARY );
```

## Replica vs Primary Decision Tree

### When to Use Replicas (DB_REPLICA)

✓ **Use replicas for:**

- Background jobs that read data
- Analysis queries on historical data
- Reporting and statistics
- Searching/filtering operations
- Any operation that only reads and tolerates 1-5 second lag

```php
// Good: Replica for background job
$dbr = $lb->getConnection( DB_REPLICA );
$result = $dbr->select( 'page', '*', [ 'page_namespace' => 0 ], __METHOD__ );
```

### When to Use Primary (DB_PRIMARY)

✓ **Use primary for:**

- All write operations (INSERT, UPDATE, DELETE)
- Reading immediately after writing in same request
- Transactional operations
- Operations requiring absolute consistency
- Operations within a transaction

```php
// Good: Primary for write
$dbw = $lb->getConnection( DB_PRIMARY );
$dbw->insert( 'page', $data, __METHOD__ );

// Good: Primary for consistency
$dbw = $lb->getConnection( DB_PRIMARY );
$dbw->insert( 'page', $data, __METHOD__ );
$newRow = $dbw->selectRow( 'page', '*', [ 'page_id' => $newId ] );
// Guaranteed to see the insert we just did

// Bad: Replica after write
$dbw->insert( 'page', $data );
$dbr = $lb->getConnection( DB_REPLICA );
$row = $dbr->selectRow( 'page', '*', [ 'page_id' => $newId ] );
// Might not see it yet due to replica lag!
```

## Query Optimization Principles

### 1. Select Only Needed Columns

**The Problem:**

```php
// Bad - Getting all columns
$result = $dbr->select( 'revision', '*', [ 'rev_page' => $pageId ] );
```

This wastes resources:

- **Memory** - Loads all columns into memory
- **Disk I/O** - Reads all columns from disk
- **Network** - Transfers all columns over network
- **Indexes** - Can't use "covering indexes" (indexes that contain all needed columns)

**The Solution:**

```php
// Good - Get only needed columns
$result = $dbr->select(
    'revision',
    [ 'rev_id', 'rev_timestamp', 'rev_actor' ],  // Only what we need
    [ 'rev_page' => $pageId ]
);
```

**Benefits:**

- Smaller result sets
- Faster disk reads
- Faster network transfer
- Enables covering indexes

**Real-world impact:**

- Getting 5 columns instead of 20 can be 4x faster
- For millions of rows, this is significant

### 2. Index Usage

#### Understanding Indexes

An index is a sorted, searchable copy of selected columns. MySQL uses indexes to find rows without reading the entire table.

**Index Types:**

- **PRIMARY KEY** - Unique identifier, automatically indexed
- **UNIQUE** - Unique values, automatically indexed
- **KEY** - Regular index, speeds up lookups
- **FULLTEXT** - Full-text search index
- **COMPOSITE** - Index on multiple columns

#### When Indexes Are Used

MySQL uses an index when:

1. **Equality condition** - `WHERE column = value`
2. **Range condition** - `WHERE column > value` or `column BETWEEN a AND b`
3. **PREFIX** - `WHERE column LIKE 'prefix%'`
4. **OR conditions** - Multiple indexes can be combined

**Example - Page table indexes:**

```
UNIQUE INDEX page_name_title (page_namespace, page_title)
KEY page_random (page_random)
KEY page_len (page_len)
```

### 3. Composite Indexes

A composite index on columns (A, B, C) can be used for:

- `WHERE A = ?` ✓
- `WHERE A = ? AND B = ?` ✓
- `WHERE A = ? AND B = ? AND C = ?` ✓
- `WHERE B = ?` ✗ (must start with A)
- `WHERE B = ? AND C = ?` ✗ (must start with A)

**The Rule:** Column order in composite indexes matters. Leading columns must be in the WHERE clause.

**Example:**

```sql
-- Index (rev_page, rev_timestamp)

-- Uses index (all columns present)
SELECT * FROM revision WHERE rev_page = 1 AND rev_timestamp > '2024-01-01'

-- Uses index (leading column present)
SELECT * FROM revision WHERE rev_page = 1

-- Doesn't use index (leading column missing)
SELECT * FROM revision WHERE rev_timestamp > '2024-01-01'
```

### 4. WHERE Clause Optimization

#### Use Indexed Columns

```php
// Good - indexed columns
$dbr->select( 'page', '*', [ 'page_namespace' => 0, 'page_title' => 'Test' ] );

// Bad - non-indexed OR missing columns
$dbr->select( 'page', '*', [ 'page_touched > ' . $time ] );
```

Check `schema-complete.md` to see what columns are indexed.

#### Avoid Functions on Indexed Columns

Functions prevent index usage:

```php
// Bad - YEAR() function prevents index use
$dbr->select( 'revision', '*', [ 'YEAR(rev_timestamp) = 2024' ] );

// Good - compare directly
$start = wfTimestamp( TS_MW, mktime( 0, 0, 0, 1, 1, 2024 ) );
$end = wfTimestamp( TS_MW, mktime( 0, 0, 0, 1, 1, 2025 ) );
$dbr->select( 'revision', '*', [
    'rev_timestamp >= ' . $start,
    'rev_timestamp < ' . $end
] );
```

#### Data Type Matching

```php
// Bad - string compared to number (implicit conversion)
$dbr->select( 'actor', '*', [ 'actor_id' => '123' ] );

// Good - matching types
$dbr->select( 'actor', '*', [ 'actor_id' => 123 ] );
```

### 5. JOIN Optimization

#### Join Order

SQL optimizers determine join order, but you can influence it with STRAIGHT_JOIN:

```php
// Let MySQL optimize
$result = $dbr->select(
    [ 'page', 'revision' ],
    [ 'page_id', 'rev_timestamp' ],
    [ 'page_namespace' => 0 ],
    __METHOD__,
    [],
    [ 'revision' => [ 'JOIN', 'page_id = rev_page' ] ]
);

// Force order if MySQL gets it wrong (rare)
$result = $dbr->select(
    [ 'page', 'revision' ],
    [ 'page_id', 'rev_timestamp' ],
    [ 'page_namespace' => 0 ],
    __METHOD__,
    [ 'STRAIGHT_JOIN' ],  // Force specified order
    [ 'revision' => [ 'JOIN', 'page_id = rev_page' ] ]
);
```

#### Too Many Joins

Joining too many tables (>5) can be slow:

```php
// Generally okay - 3 tables
$dbr->select(
    [ 'page', 'revision', 'actor' ],
    [ 'page_title', 'rev_timestamp', 'actor_name' ],
    [],
    __METHOD__,
    [],
    [
        'revision' => [ 'JOIN', 'page_id = rev_page' ],
        'actor' => [ 'JOIN', 'rev_actor = actor_id' ]
    ]
);

// Consider splitting - 6+ tables is getting slow
```

### 6. LIMIT and Pagination

#### Use LIMIT

Always use LIMIT to cap result set size:

```php
// Good
$dbr->select( 'page', '*', [], __METHOD__, [ 'LIMIT' => 100 ] );

// Bad - no limit, could get millions of rows
$dbr->select( 'page', '*', [] );
```

#### OFFSET is Slow

`LIMIT 10 OFFSET 5000` tells MySQL:

1. Find all rows
2. Skip first 5000
3. Return 10 rows

This means MySQL scans 5010 rows but only returns 10!

```php
// Bad - OFFSET scans 5000+ rows
$dbr->select( 'page', '*', [], __METHOD__,
    [ 'LIMIT' => 10, 'OFFSET' => 5000 ]
);
// SELECT * FROM page LIMIT 10 OFFSET 5000
// Scans 5010 rows, returns 10 rows
```

#### Keyset Pagination (Fast Alternative)

Use keyset pagination for efficient pagination:

```php
// Remember the last row's ID from previous request
$lastSeenId = $_GET['last_id'] ?? 0;

// Get next batch using keyset pagination
$result = $dbr->select(
    'page',
    [ 'page_id', 'page_title' ],
    [ 'page_id > ' . intval( $lastSeenId ) ],
    __METHOD__,
    [ 'ORDER BY' => 'page_id ASC', 'LIMIT' => 10 ]
);
```

**Why keyset pagination is fast:**

- Queries only the rows it needs
- Can use indexes for "page_id >" condition
- Scales to millions of rows

**Requirements:**

- Table must have a unique, sortable column (usually primary key)
- This becomes "the bookmark" for pagination

### 7. Batch Operations

#### Don't Loop Inserts

```php
// Bad - N queries for N rows
foreach ( $pages as $page ) {
    $dbw->insert( 'page', $page, __METHOD__ );
}
```

**Time complexity:** O(N) queries, very slow for large N.

#### Use Batch Insert

```php
// Good - 1 query for all rows
$rows = [];
foreach ( $pages as $page ) {
    $rows[] = $page;
}
$dbw->insert( 'page', $rows, __METHOD__ );
```

**Benefit:** All rows inserted in single query, ~100x faster.

#### For Very Large Batches

If inserting millions of rows:

```php
$batchSize = 1000;
for ( $i = 0; $i < count( $rows ); $i += $batchSize ) {
    $batch = array_slice( $rows, $i, $batchSize );
    $dbw->insert( 'page', $batch, __METHOD__ );
}
```

This balances speed (batch) with memory (reasonable batch sizes).

### 8. Transactions and Consistency

#### When to Use Transactions

```php
// Good: Multiple related writes
$dbw->startAtomic( __METHOD__ );
try {
    $dbw->insert( 'page', $pageData );
    $dbw->insert( 'revision', $revisionData );
    $dbw->endAtomic( __METHOD__ );
} catch ( Exception $e ) {
    $dbw->cancelAtomic( __METHOD__ );
    throw $e;
}
```

#### Keep Transactions Short

Transactions lock rows. Long transactions = locks held longer = slower:

```php
// Bad - long transaction
$dbw->startAtomic( 'process' );
$result = $dbw->select( 'page', '*', [] );
foreach ( $result as $row ) {
    // Process row (slow)
    process_row( $row );
    // Still holding lock!
}
$dbw->endAtomic( 'process' );

// Good - transaction around writes only
$rows = [];
$result = $dbr->select( 'page', '*', [] );
foreach ( $result as $row ) {
    // Process row (no locks held)
    $rows[] = transform_row( $row );
}

// Write in batch, quick transaction
$dbw->startAtomic( 'write' );
$dbw->insert( 'new_table', $rows );
$dbw->endAtomic( 'write' );
```

## Caching Strategies

Expensive queries should be cached:

### WANObjectCache (Main Cache)

```php
$cache = MediaWikiServices::getInstance()->getMainWANObjectCache();
$key = $cache->makeKey( 'page', 'title', $title );

$row = $cache->getWithSetCallback(
    $key,
    3600,  // Cache for 1 hour
    function () use ( $dbr, $title ) {
        return $dbr->selectRow(
            'page',
            '*',
            [ 'page_title' => $title ],
            __METHOD__
        );
    }
);
```

### Cache Invalidation

```php
// Invalidate when page is edited
$cache = MediaWikiServices::getInstance()->getMainWANObjectCache();
$key = $cache->makeKey( 'page', 'title', $title );
$cache->delete( $key );
```

## Query Analysis Tools

### EXPLAIN Statement

Use EXPLAIN to see how MySQL executes your query:

```php
$dbr = $services->getDBLoadBalancer()->getConnection( DB_REPLICA );

// Get your query
$query = $dbr->selectQueryBuilder()
    ->select( [ 'page_id', 'page_title' ] )
    ->from( 'page' )
    ->where( [ 'page_namespace' => 0 ] )
    ->limit( 100 )
    ->getSQL();

// Analyze it
$explainResult = $dbr->query( "EXPLAIN " . $query );
$explain = $explainResult->fetchAll();

// Check the results
foreach ( $explain as $row ) {
    echo "Type: " . $row['type'] . "\n";      // How is table accessed?
    echo "Key: " . $row['key'] . "\n";        // Which index used?
    echo "Rows: " . $row['rows'] . "\n";      // Estimated rows scanned?
    echo "Filtered: " . $row['filtered'] . "\n";  // % passing WHERE?
}
```

**EXPLAIN Output Interpretation:**

| type   | Meaning                            | Performance |
| ------ | ---------------------------------- | ----------- |
| const  | Single row lookup                  | Best        |
| eq_ref | Index lookup returns 1 row         | Very Good   |
| ref    | Index lookup returns multiple rows | Good        |
| range  | Index range scan                   | Okay        |
| index  | Full index scan (not full table)   | Bad         |
| ALL    | Full table scan                    | Worst       |

### Slow Query Log

Enable MySQL's slow query log to identify queries taking too long:

```
# in my.cnf
slow_query_log = 1
long_query_time = 2  # Log queries taking > 2 seconds
```

## Common Anti-Patterns

### 1. SELECT \*

```php
// Bad - all columns
$dbr->select( 'page', '*', [] );

// Good - specific columns
$dbr->select( 'page', [ 'page_id', 'page_title' ], [] );
```

### 2. No WHERE Clause on Large Tables

```php
// Bad - full table scan
$dbr->select( 'revision', '*', [] );

// Good - filter by known value
$dbr->select( 'revision', '*', [ 'rev_page' => 1 ] );
```

### 3. WHERE on Non-Indexed Columns

```php
// Bad - page_random is indexed but expensive
$dbr->select( 'page', '*', [ 'page_random > ' . $rand ] );

// Better - use page_id range instead
$dbr->select( 'page', '*', [ 'page_id > ' . $startId ], __METHOD__,
    [ 'LIMIT' => 100 ]
);
```

### 4. Functions in WHERE Clause

```php
// Bad - UPPER() prevents index use
$dbr->select( 'page', '*', [ 'UPPER(page_title) = ' . $title ] );

// Good - pass the right case
$dbr->select( 'page', '*', [ 'page_title' => $title ] );
```

### 5. N+1 Query Problem

```php
// Bad - N+1 queries
$pages = $dbr->select( 'page', [ 'page_id', 'page_title' ], [] );
foreach ( $pages as $page ) {
    // Extra query for each page!
    $revisions = $dbr->select( 'revision', '*', [ 'rev_page' => $page->page_id ] );
    echo count( $revisions ) . " revisions\n";
}

// Good - 1 query with JOIN
$result = $dbr->select(
    [ 'page', 'revision' ],
    [ 'page_id', 'page_title', 'COUNT(rev_id) as rev_count' ],
    [],
    __METHOD__,
    [ 'GROUP BY' => 'rev_page' ],
    [ 'revision' => [ 'LEFT JOIN', 'page_id = rev_page' ] ]
);
```

### 6. Inefficient Pagination

```php
// Bad - OFFSET for deep pagination
$pages = $dbr->select( 'page', '*', [],
    __METHOD__,
    [ 'LIMIT' => 10, 'OFFSET' => 500000 ]  // Scans 500010 rows!
);

// Good - keyset pagination
$pages = $dbr->select( 'page', '*', [ 'page_id > ' . $lastId ],
    __METHOD__,
    [ 'LIMIT' => 10, 'ORDER BY' => 'page_id' ]
);
```

## Performance Checklist

When optimizing a query:

- [ ] Is it using a replica or primary? (Should be replica for reads)
- [ ] Are you selecting specific columns? (Not SELECT \*)
- [ ] Is there a WHERE clause with indexed columns?
- [ ] Are indexes being used? (Check EXPLAIN)
- [ ] Is there a LIMIT?
- [ ] If paginating, using keyset pagination?
- [ ] Are you joining too many tables?
- [ ] Are there functions on indexed columns?
- [ ] Could the query be cached?
- [ ] Could results be batched?

## References

- [MediaWiki Database Optimization](https://www.mediawiki.org/wiki/Database_optimization)
- [MySQL INDEX Guide](https://dev.mysql.com/doc/refman/8.0/en/optimization-indexes.html)
- [MySQL EXPLAIN Guide](https://dev.mysql.com/doc/refman/8.0/en/explain-output.html)
