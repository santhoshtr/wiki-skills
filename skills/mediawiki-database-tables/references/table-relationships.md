# Table Relationships Guide

Visual guide to how MediaWiki tables connect and relate to each other. Understanding these relationships is crucial for writing efficient joins.

## Core Content Flow

The heart of MediaWiki - how page content is stored and versioned:

```
┌─────────────────────────────────────────────┐
│ page                                        │
│ Represents a wiki page                      │
│ • page_id (PK)                              │
│ • page_namespace, page_title (unique)       │
│ • page_latest (→ revision.rev_id)           │
└────────────────────┬────────────────────────┘
                     │ (page_id)
                     ↓
┌─────────────────────────────────────────────┐
│ revision                                    │
│ A single edit/version of a page             │
│ • rev_id (PK)                               │
│ • rev_page (→ page.page_id)                 │
│ • rev_timestamp                             │
│ • rev_actor (→ actor.actor_id)              │
└────────────────────┬────────────────────────┘
                     │ (rev_id)
                     ↓
┌─────────────────────────────────────────────┐
│ slots                                       │
│ Content slots (MCR - Modular Content Repr)  │
│ • slot_revision_id (→ revision.rev_id)      │
│ • slot_content_id (→ content.content_id)    │
└────────────────────┬────────────────────────┘
                     │ (slot_content_id)
                     ↓
┌─────────────────────────────────────────────┐
│ content                                     │
│ Actual page content/text                    │
│ • content_id (PK)                           │
│ • content_address (→ blob storage)          │
└─────────────────────────────────────────────┘
```

**Query Pattern - Get page with content:**

```php
$result = $dbr->select(
    [ 'page', 'revision', 'slots', 'content' ],
    [ 'page_title', 'content_id' ],
    [ 'page_namespace' => 0, 'page_title' => 'Example' ],
    __METHOD__,
    [],
    [
        'revision' => [ 'JOIN', 'page_latest = rev_id' ],
        'slots' => [ 'JOIN', 'rev_id = slot_revision_id' ],
        'content' => [ 'JOIN', 'slot_content_id = content_id' ]
    ]
);
```

## Attribution System

How users are credited for edits:

```
┌──────────────────────────────┐
│ user                         │
│ User accounts                │
│ • user_id (PK)               │
│ • user_name                  │
│ • user_email                 │
└────────────┬─────────────────┘
             │ (user_id)
             ↓
┌──────────────────────────────┐
│ actor                        │
│ Normalized attribution       │
│ • actor_id (PK)              │
│ • actor_user (→ user_id)     │
│ • actor_name (IP or name)    │
└──────┬───────────┬───────────┘
       │ (actor_id)│
   ┌───┘           └───┐
   ↓                   ↓
┌──────────────┐   ┌───────────────────┐
│ revision     │   │ logging           │
│ Edit history │   │ Action logs       │
│ rev_actor    │   │ log_actor         │
└──────────────┘   └───────────────────┘
```

**Why the actor system?**

- Normalizes user attribution across wikis
- Handles IP addresses consistently
- Reduces data duplication
- Supports actor-specific filtering

**Query Pattern - Get user contributions:**

```php
$result = $dbr->select(
    [ 'actor', 'revision', 'page' ],
    [ 'page_title', 'rev_timestamp', 'rev_minor_edit' ],
    [ 'actor_name' => 'ExampleUser' ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC', 'LIMIT' => 50 ],
    [
        'revision' => [ 'JOIN', 'actor_id = rev_actor' ],
        'page' => [ 'JOIN', 'rev_page = page_id' ]
    ]
);
```

## Comments System

Normalized storage of edit summaries and comments:

```
┌──────────────────────────────┐
│ comment                      │
│ Normalized comment text      │
│ • comment_id (PK)            │
│ • comment_text               │
│ • comment_hash               │
└────┬─────────────────┬───────┘
     │ (comment_id)    │
  ┌──┘                 └──┐
  ↓                       ↓
┌──────────────────┐   ┌────────────────┐
│ revision         │   │ logging        │
│ rev_comment_id   │   │ log_comment_id │
└──────────────────┘   └────────────────┘
```

**Query Pattern - Get revisions with comments:**

```php
$result = $dbr->select(
    [ 'revision', 'comment' ],
    [ 'rev_timestamp', 'comment_text' ],
    [ 'rev_page' => $pageId ],
    __METHOD__,
    [ 'ORDER BY' => 'rev_timestamp DESC' ],
    [
        'comment' => [ 'LEFT JOIN', 'rev_comment_id = comment_id' ]
    ]
);
```

## Links System

How pages link to each other and to external resources:

```
┌──────────────────────────────┐
│ page (source)                │
│ Page that contains the link  │
│ • page_id (PK)               │
│ • page_namespace             │
│ • page_title                 │
└──────────────┬───────────────┘
               │ (page_id = pl_from)
               ↓
┌──────────────────────────────┐
│ pagelinks                    │
│ Link from one page to other  │
│ • pl_from (→ page_id)        │
│ • pl_target (→ linktarget)   │
└──────────────┬───────────────┘
               │ (pl_target = lt_id)
               ↓
┌──────────────────────────────┐
│ linktarget                   │
│ Normalized link target       │
│ • lt_id (PK)                 │
│ • lt_namespace               │
│ • lt_title                   │
└──────────────────────────────┘
```

**Similar Patterns:**

- **templatelinks** (tl_from, tl_target) - Template transclusions
- **imagelinks** (il_from, il_to) - Image usage in pages
- **categorylinks** (cl_from, cl_to) - Category membership
- **externallinks** (el*from, el_to*\*) - External URLs

**Query Pattern - Get pages linking to a target:**

```php
$result = $dbr->select(
    [ 'pagelinks', 'page', 'linktarget' ],
    [ 'page_title', 'page_namespace' ],
    [ 'lt_namespace' => 0, 'lt_title' => 'Target_Page' ],
    __METHOD__,
    [],
    [
        'pagelinks' => [ 'JOIN', 'lt_id = pl_target' ],
        'page' => [ 'JOIN', 'pl_from = page_id' ]
    ]
);
```

**Query Pattern - Get pages in a category:**

```php
$result = $dbr->select(
    [ 'categorylinks', 'page' ],
    [ 'page_title', 'page_namespace' ],
    [ 'cl_to' => $categoryTitle ],
    __METHOD__,
    [ 'LIMIT' => 100 ],
    [
        'page' => [ 'JOIN', 'cl_from = page_id' ]
    ]
);
```

## File System

How media files and uploads are tracked:

```
┌──────────────────────────────┐
│ image                        │
│ Current file upload          │
│ • img_name (PK)              │
│ • img_size, img_width        │
│ • img_actor (→ actor_id)     │
│ • img_timestamp              │
└──────────────┬───────────────┘
               │ (img_name = oi_name)
               ↓
┌──────────────────────────────┐
│ oldimage                     │
│ Previous file versions       │
│ • oi_name, oi_timestamp (PK) │
│ • oi_actor (→ actor_id)      │
└──────────────────────────────┘
```

**Query Pattern - Get file upload history:**

```php
$result = $dbr->select(
    [ 'image', 'actor' ],
    [ 'img_name', 'img_timestamp', 'actor_name', 'img_size' ],
    [ 'img_name' => 'Example.jpg' ],
    __METHOD__,
    [],
    [
        'actor' => [ 'JOIN', 'img_actor = actor_id' ]
    ]
);

// Get old versions too
$result = $dbr->select(
    [ 'oldimage', 'actor' ],
    [ 'oi_name', 'oi_timestamp', 'actor_name', 'oi_size' ],
    [ 'oi_name' => 'Example.jpg' ],
    __METHOD__,
    [],
    [
        'actor' => [ 'JOIN', 'oi_actor = actor_id' ]
    ]
);
```

## Logging System

Action logs (moves, deletions, protections, blocks):

```
┌──────────────────────────────┐
│ actor                        │
│ Who performed the action     │
│ • actor_id                   │
└────────────────┬─────────────┘
                 │ (actor_id = log_actor)
                 ↓
┌──────────────────────────────────┐
│ logging                          │
│ Record of an action              │
│ • log_id (PK)                    │
│ • log_type (move, delete, etc)   │
│ • log_action                     │
│ • log_timestamp                  │
│ • log_actor (→ actor_id)         │
│ • log_comment_id (→ comment_id)  │
└──────────────────────────────────┘
```

**Common log types:**

- `move` - Page moves
- `delete` - Page deletions
- `protect` - Protection changes
- `block` - User blocks
- `upload` - File uploads
- `rights` - Permission changes

**Query Pattern - Get recent actions:**

```php
$result = $dbr->select(
    [ 'logging', 'actor' ],
    [ 'log_timestamp', 'log_type', 'log_action', 'actor_name' ],
    [ 'log_type' => 'delete' ],
    __METHOD__,
    [ 'ORDER BY' => 'log_timestamp DESC', 'LIMIT' => 50 ],
    [
        'actor' => [ 'JOIN', 'log_actor = actor_id' ]
    ]
);
```

## Redirects

Handling page redirects:

```
┌────────────────────────────────────┐
│ page (redirect_page)               │
│ Page marked as redirect            │
│ • page_id                          │
│ • page_is_redirect = 1             │
└────────────────┬───────────────────┘
                 │ (page_id = rd_from)
                 ↓
┌────────────────────────────────────┐
│ redirect                           │
│ Redirect target                    │
│ • rd_from (→ page_id)              │
│ • rd_namespace, rd_title           │
│ (where the redirect points to)     │
└────────────────────────────────────┘

If target is in same wiki:
  link to linktarget via rd_interwiki
```

**Query Pattern - Find redirects to a page:**

```php
$result = $dbr->select(
    [ 'redirect', 'page' ],
    [ 'page_title', 'page_namespace' ],
    [ 'rd_namespace' => 0, 'rd_title' => 'Target_Page' ],
    __METHOD__,
    [],
    [
        'page' => [ 'JOIN', 'rd_from = page_id' ]
    ]
);
```

## Page Metadata

Page properties and settings:

```
┌──────────────────────────────┐
│ page                         │
│ The wiki page                │
│ • page_id (PK)               │
└────────────────┬─────────────┘
                 │ (page_id)
    ┌────────────┼────────────┐
    │            │            │
    ↓            ↓            ↓
┌──────────────┐ ┌──────────────────┐ ┌──────────────────┐
│ page_props   │ │ page_restrictions │ │ categorylinks    │
│ Properties   │ │ Protection info   │ │ Category member  │
│ pp_page      │ │ pr_page           │ │ cl_from          │
└──────────────┘ └──────────────────┘ └──────────────────┘
```

**Query Pattern - Get page properties:**

```php
$props = $dbr->select(
    'page_props',
    [ 'pp_propname', 'pp_value' ],
    [ 'pp_page' => $pageId ],
    __METHOD__
);
```

## Recent Changes

The recent changes feed:

```
┌────────────────────────────────────┐
│ recentchanges                      │
│ Record of page modification        │
│ • rc_id (PK)                       │
│ • rc_timestamp                     │
│ • rc_page (→ page_id)              │
│ • rc_actor (→ actor_id)            │
│ • rc_comment_id (→ comment_id)     │
│ • rc_type (edit, new, log)         │
│ • rc_title, rc_namespace           │
└────────────────────────────────────┘
```

**Query Pattern - Get recent edits:**

```php
$result = $dbr->select(
    [ 'recentchanges', 'actor' ],
    [ 'rc_timestamp', 'rc_title', 'actor_name', 'rc_minor_edit' ],
    [ 'rc_type' => 'edit', 'rc_namespace' => 0 ],
    __METHOD__,
    [ 'ORDER BY' => 'rc_timestamp DESC', 'LIMIT' => 50 ],
    [
        'actor' => [ 'JOIN', 'rc_actor = actor_id' ]
    ]
);
```

## User System

User accounts and properties:

```
┌──────────────────────────────┐
│ user                         │
│ User account                 │
│ • user_id (PK)               │
│ • user_name                  │
│ • user_email                 │
└──────────┬─────┬──────┬──────┘
           │     │      │
    ┌──────┘     │      └──────┐
    │            │             │
    ↓            ↓             ↓
┌──────────────┐ ┌────────────┐ ┌──────────────┐
│ user_groups  │ │ user_props │ │ user_newtalk │
│ Permissions  │ │ Settings   │ │ New messages │
└──────────────┘ └────────────┘ └──────────────┘
```

**Query Pattern - Get user permissions:**

```php
$groups = $dbr->select(
    'user_groups',
    [ 'ug_group' ],
    [ 'ug_user' => $userId ],
    __METHOD__
);
```

## All Foreign Key Relationships

Even though MediaWiki doesn't enforce FK constraints, these are the logical relationships:

| From Table    | From Column      | To Table   | To Column      | Description            |
| ------------- | ---------------- | ---------- | -------------- | ---------------------- |
| page          | page_latest      | revision   | rev_id         | Current revision       |
| revision      | rev_page         | page       | page_id        | Page a revision is for |
| revision      | rev_actor        | actor      | actor_id       | Who made the edit      |
| revision      | rev_comment_id   | comment    | comment_id     | Edit summary           |
| actor         | actor_user       | user       | user_id        | Which user (if any)    |
| slots         | slot_revision_id | revision   | rev_id         | Which revision         |
| slots         | slot_content_id  | content    | content_id     | Content of this slot   |
| pagelinks     | pl_from          | page       | page_id        | Source page            |
| pagelinks     | pl_target        | linktarget | lt_id          | Link target            |
| templatelinks | tl_from          | page       | page_id        | Source page            |
| templatelinks | tl_target        | linktarget | lt_id          | Template target        |
| imagelinks    | il_from          | page       | page_id        | Source page            |
| categorylinks | cl_from          | page       | page_id        | Source page            |
| redirect      | rd_from          | page       | page_id        | Redirect source        |
| logging       | log_actor        | actor      | actor_id       | Who performed action   |
| logging       | log_comment_id   | comment    | comment_id     | Log reason             |
| archive       | ar_actor         | actor      | actor_id       | Who deleted            |
| archive       | ar_comment_id    | comment    | comment_id     | Deletion reason        |
| image         | img_actor        | actor      | actor_id       | Who uploaded           |
| oldimage      | oi_actor         | actor      | actor_id       | Who uploaded version   |
| recentchanges | rc_actor         | actor      | actor_id       | Who made change        |
| recentchanges | rc_comment_id    | comment    | comment_id     | Change summary         |
| user_groups   | ug_user          | user       | user_id        | User in group          |
| watchlist     | wl_user          | user       | user_id        | User watching          |
| watchlist     | wl_namespace     | page       | page_namespace | Watched page namespace |
| block         | bl_by_actor      | actor      | actor_id       | Who created block      |

## Join Strategy Guide

When joining tables, consider:

1. **Start with most selective table** - Smallest result set first
2. **Use indexed columns for joins** - All join columns should be indexed
3. **Join order for performance** - Smaller → larger
4. **LEFT JOIN for optional data** - INNER JOIN for required
5. **LIMIT early** - Don't join to huge result sets

**Example - Inefficient:**

```php
// Bad: Joins all pages, then filters
$result = $dbr->select(
    [ 'page', 'revision', 'actor' ],
    [ '*' ],
    [],  // No WHERE clause!
    __METHOD__,
    [ 'LIMIT' => 10 ],  // LIMIT applied after joins!
    [
        'revision' => [ 'JOIN', 'page_id = rev_page' ],
        'actor' => [ 'JOIN', 'rev_actor = actor_id' ]
    ]
);
```

**Example - Efficient:**

```php
// Good: Filter first, then join
$result = $dbr->select(
    [ 'page', 'revision', 'actor' ],
    [ 'page_title', 'rev_timestamp', 'actor_name' ],
    [ 'page_namespace' => 0 ],  // Filter early!
    __METHOD__,
    [ 'LIMIT' => 10 ],
    [
        'revision' => [ 'JOIN', 'page_id = rev_page' ],
        'actor' => [ 'JOIN', 'rev_actor = actor_id' ]
    ]
);
```

## See Also

- `SKILL.md` - Complete workflows and best practices
- `optimization-guide.md` - Query optimization techniques
- `common-tables.md` - Detailed examples for each table
