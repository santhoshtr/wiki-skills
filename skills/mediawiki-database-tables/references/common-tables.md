# Common Tables Reference

Deep dive into the 20 most-used tables in MediaWiki. Each includes complete field documentation, indexes, real-world query examples, and performance tips.

## 1. page - Core Wiki Pages

The heart of MediaWiki - every wiki page has exactly one row.

### Fields

| Field              | Type           | NULL | Description                                      |
| ------------------ | -------------- | ---- | ------------------------------------------------ |
| page_id            | INT UNSIGNED   | NO   | Primary key, unique page identifier              |
| page_namespace     | INT            | NO   | Namespace (0=main, 1=talk, 2=user, etc)          |
| page_title         | VARBINARY(255) | NO   | Page title without namespace                     |
| page_is_redirect   | TINYINT        | NO   | 1 if page is a redirect, 0 otherwise             |
| page_is_new        | TINYINT        | NO   | 1 if page has only one revision                  |
| page_random        | DOUBLE         | NO   | Random value for Special:Random                  |
| page_touched       | BINARY(14)     | NO   | Timestamp of last touch (for cache invalidation) |
| page_links_updated | BINARY(14)     | YES  | When link tables were last updated               |
| page_latest        | INT UNSIGNED   | NO   | Current revision ID (→ revision.rev_id)          |
| page_len           | INT UNSIGNED   | NO   | Page length in bytes                             |
| page_content_model | VARBINARY(32)  | YES  | Content model (wikitext, json, etc)              |
| page_lang          | VARBINARY(35)  | YES  | Page language code                               |

### Indexes

- **PRIMARY KEY (page_id)** - Fast lookup by ID
- **UNIQUE page_name_title (page_namespace, page_title)** - Fast lookup by namespace+title (MOST COMMON)
- **page_random (page_random)** - For Special:Random functionality
- **page_len (page_len)** - For length-based queries
- **page_redirect_namespace_len (page_is_redirect, page_namespace, page_len)** - For finding redirects

### Query Examples

**1. Get page by title (most common):**

```php
$row = $dbr->selectRow(
    'page',
    [ 'page_id', 'page_latest', 'page_len', 'page_is_redirect' ],
    [
        'page_namespace' => 0,      // Main namespace
        'page_title' => 'Main_Page'  // Space = underscore
    ],
    __METHOD__
);
// Uses: page_name_title index (very fast)
// Returns 1 row or NULL
```

**2. Get all pages in namespace:**

```php
$result = $dbr->select(
    'page',
    [ 'page_id', 'page_title', 'page_len' ],
    [ 'page_namespace' => 14 ],  // Category namespace
    __METHOD__,
    [ 'LIMIT' => 100, 'ORDER BY' => 'page_title' ]
);
// Uses: page_name_title index
// Returns paginated results
```

**3. Find redirects:**

```php
$result = $dbr->select(
    'page',
    [ 'page_id', 'page_title' ],
    [
        'page_namespace' => 0,
        'page_is_redirect' => 1
    ],
    __METHOD__,
    [ 'LIMIT' => 100 ]
);
// Uses: page_redirect_namespace_len index
```

**4. Get random page:**

```php
$row = $dbr->selectRow(
    'page',
    [ 'page_id', 'page_title', 'page_namespace' ],
    [
        'page_namespace' => 0,
        'page_is_redirect' => 0,
        'page_random >= ' . $dbr->addQuotes( wfRandom() )
    ],
    __METHOD__,
    [ 'ORDER BY' => 'page_random', 'LIMIT' => 1 ]
);
// Uses: page_random index
```

**5. Get pages by size:**

```php
$result = $dbr->select(
    'page',
    [ 'page_id', 'page_title', 'page_len' ],
    [
        'page_namespace' => 0,
        'page_len >= 1000',
        'page_len <= 5000'
    ],
    __METHOD__,
    [ 'LIMIT' => 50 ]
);
// Uses: page_len index
```

### Performance Tips

- **Always query by namespace + title** - not just title (uses page_name_title index)
- **page_id is great for joins** - but rarely used for direct queries
- **page_touched is for cache invalidation** - don't use for user-facing timestamps
- **page_latest points to current revision** - join to revision for history
- **Check page_is_redirect before displaying** - redirects show different content

### Common Gotchas

- Page titles are stored **without underscores** (spaces only in database)
- Page titles are **case-sensitive** in database
- Deleted pages don't appear here (see `archive` table)
- Page moves create new page_id for redirect left behind
- **page_namespace + page_title** uniquely identifies a page, NOT page_id

### Related Tables

- **revision** - Join on page_latest or page_id for edit history
- **categorylinks** - Join on page_id for category membership
- **pagelinks** - Join on page_namespace + page_title (or via linktarget)
- **redirect** - Join on page_id for redirect information
- **page_props** - Join on page_id for properties

---

## 2. revision - Page Edit History

A single edit or version of a page.

### Fields

| Field          | Type            | NULL | Description                                         |
| -------------- | --------------- | ---- | --------------------------------------------------- |
| rev_id         | BIGINT UNSIGNED | NO   | Primary key, unique revision identifier             |
| rev_page       | INT UNSIGNED    | NO   | Page this revision is for (→ page.page_id)          |
| rev_comment_id | BIGINT UNSIGNED | NO   | Edit summary (→ comment.comment_id)                 |
| rev_actor      | BIGINT UNSIGNED | NO   | Who made the edit (→ actor.actor_id)                |
| rev_timestamp  | BINARY(14)      | NO   | When the edit was made                              |
| rev_minor_edit | TINYINT         | NO   | 1 if marked as minor edit                           |
| rev_deleted    | TINYINT         | NO   | Visibility flags (0=visible, bit flags for deleted) |
| rev_len        | INT UNSIGNED    | YES  | Page length after this revision                     |
| rev_parent_id  | BIGINT UNSIGNED | YES  | Parent revision ID (for diffs)                      |

### Indexes

- **PRIMARY KEY (rev_id)** - By revision ID
- **rev_timestamp (rev_timestamp)** - By edit timestamp
- **rev_page_timestamp (rev_page, rev_timestamp)** - Revisions of a page by time (COMMON)
- **rev_actor_timestamp (rev_actor, rev_timestamp, rev_id)** - User's edits by time
- **rev_page_actor_timestamp (rev_page, rev_actor, rev_timestamp)** - User's edits to specific page

### Query Examples

**1. Get all revisions of a page:**

```php
$result = $dbr->select(
    'revision',
    [ 'rev_id', 'rev_timestamp', 'rev_actor', 'rev_len', 'rev_minor_edit' ],
    [ 'rev_page' => $pageId ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC', 'LIMIT' => 50 ]
);
// Uses: rev_page_timestamp index
```

**2. Get revisions with author names:**

```php
$result = $dbr->select(
    [ 'revision', 'actor' ],
    [ 'rev_id', 'rev_timestamp', 'actor_name', 'rev_minor_edit' ],
    [ 'rev_page' => $pageId ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC', 'LIMIT' => 20 ],
    [
        'actor' => [ 'JOIN', 'rev_actor = actor_id' ]
    ]
);
```

**3. Get user's edits to specific page:**

```php
$result = $dbr->select(
    [ 'revision', 'actor', 'page' ],
    [ 'rev_timestamp', 'rev_len', 'page_title' ],
    [ 'actor_name' => 'Username', 'rev_page' => $pageId ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC' ],
    [
        'actor' => [ 'JOIN', 'rev_actor = actor_id' ],
        'page' => [ 'JOIN', 'rev_page = page_id' ]
    ]
);
// Uses: rev_page_actor_timestamp index
```

**4. Get page diffs:**

```php
// Get revision and parent for diffing
$rev = $dbr->selectRow(
    'revision',
    [ 'rev_id', 'rev_parent_id' ],
    [ 'rev_id' => $revId ],
    __METHOD__
);

// Then fetch both revision contents...
```

**5. Recent edits to main namespace:**

```php
$result = $dbr->select(
    [ 'revision', 'page' ],
    [ 'rev_timestamp', 'page_title', 'rev_len' ],
    [
        'page_namespace' => 0,
        'rev_timestamp >= ' . $dbr->addQuotes( $cutoff )
    ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC', 'LIMIT' => 100 ],
    [
        'page' => [ 'JOIN', 'rev_page = page_id' ]
    ]
);
```

### Performance Tips

- **Always filter by rev_page if possible** - rev_page_timestamp index is very fast
- **Exclude deleted revisions if needed** - Check rev_deleted for visibility
- **rev_timestamp is 14 chars** - Use wfTimestamp() for consistency
- **Batch get multiple revisions** - Don't loop, use IN()

### Common Gotchas

- **rev_deleted flags visibility** - Some revisions hidden from regular users
- **rev_parent_id can be NULL** - First revision has no parent
- **rev_len can be NULL** - For old revisions before this was added
- **Don't assume rev_id is sequential** - Gaps occur due to deleted revisions

### Related Tables

- **page** - Join on rev_page to get page info
- **actor** - Join on rev_actor for editor info
- **comment** - Join on rev_comment_id for edit summary
- **slots** - Join on rev_id for content

---

## 3. actor - User Attribution

Normalized actor system for attributing edits.

### Fields

| Field      | Type            | NULL | Description                            |
| ---------- | --------------- | ---- | -------------------------------------- |
| actor_id   | BIGINT UNSIGNED | NO   | Primary key                            |
| actor_user | INT UNSIGNED    | YES  | User ID if registered (→ user.user_id) |
| actor_name | VARBINARY(255)  | NO   | Username or IP address                 |

### Indexes

- **PRIMARY KEY (actor_id)** - By actor ID
- **UNIQUE actor_user (actor_user)** - Fast lookup by user ID (allows NULL for IPs)
- **UNIQUE actor_name (actor_name)** - Fast lookup by username/IP

### Query Examples

**1. Get actor by username:**

```php
$row = $dbr->selectRow(
    'actor',
    [ 'actor_id', 'actor_user' ],
    [ 'actor_name' => $username ],
    __METHOD__
);
// Uses: actor_name index
```

**2. Find all actors for a user ID:**

```php
$row = $dbr->selectRow(
    'actor',
    [ 'actor_id' ],
    [ 'actor_user' => $userId ],
    __METHOD__
);
// Uses: actor_user index
```

### Performance Tips

- **actor_user can be NULL** - For anonymous IPs
- **One actor per (user, name) pair** - No duplicates
- **Don't join through actor unnecessarily** - Can usually query directly

### Related Tables

- **user** - Join on actor_user for user info
- **revision** - rev_actor points here
- **logging** - log_actor points here

---

## 4. user - User Accounts

User account information.

### Fields

| Field                    | Type           | NULL | Description             |
| ------------------------ | -------------- | ---- | ----------------------- |
| user_id                  | INT UNSIGNED   | NO   | Primary key             |
| user_name                | VARBINARY(255) | NO   | Username (unique)       |
| user_real_name           | VARBINARY(255) | NO   | Real name (optional)    |
| user_email               | VARBINARY(255) | NO   | Email address           |
| user_email_authenticated | BINARY(14)     | YES  | When email was verified |
| user_editcount           | INT UNSIGNED   | NO   | Number of edits         |
| user_registration        | BINARY(14)     | NO   | When account created    |
| user_touched             | BINARY(14)     | NO   | Last activity timestamp |

### Indexes

- **PRIMARY KEY (user_id)** - By user ID
- **UNIQUE user_name (user_name)** - Fast lookup by username
- **user_editcount** - For sorting by edit count
- **user_registration** - For sorting by registration date

### Query Examples

**1. Get user by name:**

```php
$row = $dbr->selectRow(
    'user',
    [ 'user_id', 'user_email', 'user_editcount' ],
    [ 'user_name' => $username ],
    __METHOD__
);
```

**2. Get users by registration date:**

```php
$result = $dbr->select(
    'user',
    [ 'user_id', 'user_name', 'user_registration' ],
    [ 'user_registration >= ' . $startDate ],
    __METHOD__,
    [ 'ORDER BY' => 'user_registration DESC', 'LIMIT' => 100 ]
);
```

### Related Tables

- **actor** - Join on user_id for actor info
- **user_groups** - Join on user_id for permissions

---

## 5. slots - Content Slots (MCR)

Content slots for Modular Content Representation.

### Fields

| Field            | Type              | NULL | Description                                 |
| ---------------- | ----------------- | ---- | ------------------------------------------- |
| slot_revision_id | BIGINT UNSIGNED   | NO   | Revision this slot belongs to               |
| slot_role_id     | SMALLINT UNSIGNED | NO   | Content role (main, references, etc)        |
| slot_content_id  | BIGINT UNSIGNED   | NO   | Content of this slot (→ content.content_id) |
| slot_origin      | BIGINT UNSIGNED   | NO   | Original revision for this content          |

### Indexes

- **PRIMARY KEY (slot_revision_id, slot_role_id)** - By revision and role
- **slot_content_id** - By content ID

### Query Examples

**1. Get content slots for a revision:**

```php
$result = $dbr->select(
    [ 'slots', 'content' ],
    [ 'slot_role_id', 'content_id' ],
    [ 'slot_revision_id' => $revId ],
    __METHOD__,
    [],
    [
        'content' => [ 'JOIN', 'slot_content_id = content_id' ]
    ]
);
```

### Related Tables

- **revision** - Join on slot_revision_id
- **content** - Join on slot_content_id

---

## 6. content - Page Content

Actual page content/text.

### Fields

| Field           | Type            | NULL | Description            |
| --------------- | --------------- | ---- | ---------------------- |
| content_id      | BIGINT UNSIGNED | NO   | Primary key            |
| content_address | VARBINARY(255)  | NO   | Blob storage address   |
| content_model   | VARBINARY(32)   | NO   | Content model type     |
| content_size    | INT UNSIGNED    | NO   | Content size in bytes  |
| content_hash    | VARBINARY(32)   | NO   | Hash for deduplication |

### Indexes

- **PRIMARY KEY (content_id)**
- **content_hash** - For finding duplicate content

### Related Tables

- **slots** - Join on content_id

---

## 7. comment - Edit Summaries

Normalized comment/summary text.

### Fields

| Field        | Type            | NULL | Description             |
| ------------ | --------------- | ---- | ----------------------- |
| comment_id   | BIGINT UNSIGNED | NO   | Primary key             |
| comment_hash | INT             | NO   | Hash of comment text    |
| comment_text | BLOB            | NO   | The actual comment text |
| comment_data | BLOB            | YES  | Serialized comment data |

### Indexes

- **PRIMARY KEY (comment_id)**
- **comment_hash** - For deduplication

### Query Examples

**1. Get comment for a revision:**

```php
$result = $dbr->select(
    [ 'revision', 'comment' ],
    [ 'rev_timestamp', 'comment_text' ],
    [ 'rev_page' => $pageId ],
    __METHOD__,
    [],
    [
        'comment' => [ 'LEFT JOIN', 'rev_comment_id = comment_id' ]
    ]
);
```

### Related Tables

- **revision** - rev_comment_id points here
- **logging** - log_comment_id points here

---

## 8. pagelinks - Page-to-Page Links

Links from one page to another.

### Fields

| Field             | Type         | NULL | Description                      |
| ----------------- | ------------ | ---- | -------------------------------- |
| pl_from           | INT UNSIGNED | NO   | Source page (→ page.page_id)     |
| pl_from_namespace | INT          | NO   | Source page namespace            |
| pl_target         | INT UNSIGNED | NO   | Link target (→ linktarget.lt_id) |
| pl_namespace      | INT          | NO   | Target namespace                 |

### Indexes

- **PRIMARY KEY (pl_from, pl_namespace, pl_target)** - By source page
- **pl_target_from (pl_target, pl_from)** - By target page

### Query Examples

**1. Get all links from a page:**

```php
$result = $dbr->select(
    [ 'pagelinks', 'linktarget' ],
    [ 'lt_namespace', 'lt_title' ],
    [ 'pl_from' => $pageId ],
    __METHOD__,
    [],
    [
        'linktarget' => [ 'JOIN', 'pl_target = lt_id' ]
    ]
);
```

**2. Get all pages linking to a target:**

```php
$result = $dbr->select(
    [ 'pagelinks', 'page', 'linktarget' ],
    [ 'page_title', 'page_namespace' ],
    [ 'lt_namespace' => 0, 'lt_title' => 'Target_Page' ],
    __METHOD__,
    [ 'LIMIT' => 100 ],
    [
        'pagelinks' => [ 'JOIN', 'lt_id = pl_target' ],
        'page' => [ 'JOIN', 'pl_from = page_id' ]
    ]
);
```

### Related Tables

- **page** - Join on pl_from for source page
- **linktarget** - Join on pl_target for link target

---

## 9. categorylinks - Category Membership

Pages belonging to categories.

### Fields

| Field             | Type           | NULL | Description                       |
| ----------------- | -------------- | ---- | --------------------------------- |
| cl_from           | INT UNSIGNED   | NO   | Page ID (→ page.page_id)          |
| cl_to             | VARBINARY(255) | NO   | Category name (without namespace) |
| cl_sortkey        | VARBINARY(255) | NO   | Sort key for category listings    |
| cl_sortkey_prefix | VARBINARY(255) | NO   | Prefix for sorting                |
| cl_timestamp      | BINARY(14)     | NO   | When page was added to category   |
| cl_collation      | VARBINARY(32)  | NO   | Collation used for sorting        |
| cl_type           | ENUM           | NO   | 'page', 'subcat', or 'file'       |

### Indexes

- **PRIMARY KEY (cl_from, cl_to)** - By page and category
- **cl_to_sortkey (cl_to, cl_sortkey)** - By category and sort order
- **cl_collation_sortkey (cl_collation, cl_sortkey)** - By collation

### Query Examples

**1. Get pages in a category:**

```php
$result = $dbr->select(
    [ 'categorylinks', 'page' ],
    [ 'page_title', 'page_namespace' ],
    [ 'cl_to' => $categoryName ],
    __METHOD__,
    [ 'LIMIT' => 100 ],
    [
        'page' => [ 'JOIN', 'cl_from = page_id' ]
    ]
);
```

**2. Get all categories for a page:**

```php
$result = $dbr->select(
    'categorylinks',
    [ 'cl_to' ],
    [ 'cl_from' => $pageId ],
    __METHOD__
);
```

### Related Tables

- **page** - Join on cl_from

---

## 10. logging - Action Logs

Records of administrative actions.

### Fields

| Field          | Type            | NULL | Description                           |
| -------------- | --------------- | ---- | ------------------------------------- |
| log_id         | INT UNSIGNED    | NO   | Primary key                           |
| log_type       | VARBINARY(32)   | NO   | Log type (move, delete, protect, etc) |
| log_action     | VARBINARY(32)   | NO   | Action type                           |
| log_timestamp  | BINARY(14)      | NO   | When action occurred                  |
| log_actor      | BIGINT UNSIGNED | NO   | Who performed action (→ actor_id)     |
| log_namespace  | INT             | NO   | Affected page namespace               |
| log_title      | VARBINARY(255)  | NO   | Affected page title                   |
| log_comment_id | BIGINT UNSIGNED | NO   | Reason (→ comment_id)                 |
| log_params     | BLOB            | NO   | Serialized parameters                 |
| log_deleted    | TINYINT         | NO   | Visibility flags                      |
| log_page       | INT UNSIGNED    | YES  | Affected page ID (→ page_id)          |

### Indexes

- **PRIMARY KEY (log_id)**
- **log_timestamp (log_timestamp)** - By date
- **log_type_action (log_type, log_action)** - By action type
- **log_actor_timestamp (log_actor, log_timestamp)** - By user and date
- **log_page_id_time (log_page, log_timestamp)** - By page and date

### Query Examples

**1. Get deletion logs:**

```php
$result = $dbr->select(
    [ 'logging', 'actor' ],
    [ 'log_timestamp', 'log_title', 'actor_name' ],
    [ 'log_type' => 'delete' ],
    __METHOD__,
    [ 'ORDER BY' => 'log_timestamp DESC', 'LIMIT' => 50 ],
    [
        'actor' => [ 'JOIN', 'log_actor = actor_id' ]
    ]
);
```

**2. Get logs for specific page:**

```php
$result = $dbr->select(
    [ 'logging', 'actor' ],
    [ 'log_type', 'log_action', 'log_timestamp', 'actor_name' ],
    [ 'log_page' => $pageId ],
    __METHOD__,
    [ 'ORDER BY' => 'log_timestamp DESC' ],
    [
        'actor' => [ 'JOIN', 'log_actor = actor_id' ]
    ]
);
```

### Related Tables

- **actor** - Join on log_actor
- **page** - Join on log_page (optional)

---

## 11. recentchanges - Recent Changes Feed

Recent modifications to pages.

### Fields

Similar to revision/logging, tracks changes for the Recent Changes feed.

### Query Examples

**1. Get recent edits:**

```php
$result = $dbr->select(
    [ 'recentchanges', 'actor' ],
    [ 'rc_timestamp', 'rc_title', 'actor_name', 'rc_type' ],
    [ 'rc_type' => 'edit', 'rc_namespace' => 0 ],
    __METHOD__,
    [ 'ORDER BY' => 'rc_timestamp DESC', 'LIMIT' => 50 ],
    [
        'actor' => [ 'JOIN', 'rc_actor = actor_id' ]
    ]
);
```

---

## 12-20. Other Common Tables

Summaries of remaining commonly-used tables:

### 12. redirect - Page Redirects

- Target of redirects
- Join on page_id for redirect source

### 13. image - File Uploads

- Current files
- img_name, img_actor, img_timestamp

### 14. oldimage - File History

- Previous file versions
- oi_name, oi_timestamp

### 15. templatelinks - Template Transclusions

- Like pagelinks but for templates
- Similar structure and performance

### 16. imagelinks - Image Usage

- References to images in pages
- il_from (page), il_to (filename)

### 17. watchlist - User Watchlists

- wl_user, wl_namespace, wl_title

### 18. page_props - Page Properties

- pp_page, pp_propname, pp_value

### 19. archive - Deleted Revisions

- Like revision but for deleted content
- ar\_\*, similar fields to revision

### 20. block - User/IP Blocks

- bl_id, bl_target, bl_by_actor, bl_expiry

---

## See Also

- `SKILL.md` - Main guide and workflows
- `optimization-guide.md` - Query optimization
- `table-relationships.md` - How tables connect
- `schema-complete.md` - All 64 tables
