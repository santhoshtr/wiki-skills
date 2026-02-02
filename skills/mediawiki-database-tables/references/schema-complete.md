# Complete MediaWiki Database Schema
Complete reference for all 64 tables in the MediaWiki database schema.
Each table includes field definitions, indexes, and relationships.

## actor
**Purpose:** Normalized actor (user or IP) attribution system for revisions and logs

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| actor_id | BIGINT | NO | | |
| actor_user | INT | YES | | |
| actor_name | VARBINARY(255) | NO | | |

**Indexes:**
- UNIQUE INDEX actor_user (actor_user)
- UNIQUE INDEX actor_name (actor_name)
- PRIMARY KEY(actor_id)

**Common Uses:**
- See schema references for detailed usage patterns

## archive
**Purpose:** Archived (deleted) revisions with associated metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ar_id | INT | NO | | |
| ar_namespace | INT | NO | | |
| ar_title | VARBINARY(255) | NO | | |
| ar_comment_id | BIGINT | NO | | |
| ar_actor | BIGINT | NO | | |
| ar_timestamp | BINARY(14) | NO | | |
| ar_minor_edit | TINYINT | NO | | |
| ar_rev_id | INT | NO | | |
| ar_deleted | TINYINT | NO | | |
| ar_len | INT | YES | | |
| ar_page_id | INT | YES | | |
| ar_parent_id | INT | YES | | |
| ar_namespace, | ar_title | NO | | |

**Indexes:**
- INDEX ar_name_title_timestamp (
- INDEX ar_actor_timestamp (ar_actor, ar_timestamp)
- UNIQUE INDEX ar_revid_uniq (ar_rev_id)
- PRIMARY KEY(ar_id)

**Common Uses:**
- See schema references for detailed usage patterns

## block
**Purpose:** User and IP blocks with expiry and restrictions

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| bl_id | INT | NO | | |
| bl_target | INT | NO | | |
| bl_by_actor | BIGINT | NO | | |
| bl_reason_id | BIGINT | NO | | |
| bl_timestamp | BINARY(14) | NO | | |
| bl_anon_only | TINYINT(1) | NO | | |
| bl_create_account | TINYINT(1) | NO | | |
| bl_enable_autoblock | TINYINT(1) | NO | | |
| bl_expiry | VARBINARY(14) | NO | | |
| bl_deleted | TINYINT(1) | NO | | |
| bl_block_email | TINYINT(1) | NO | | |
| bl_allow_usertalk | TINYINT(1) | NO | | |
| bl_parent_block_id | INT | YES | | |
| bl_sitewide | TINYINT(1) | NO | | |

**Indexes:**
- INDEX bl_timestamp (bl_timestamp)
- INDEX bl_target (bl_target)
- INDEX bl_expiry (bl_expiry)
- INDEX bl_parent_block_id (bl_parent_block_id)
- PRIMARY KEY(bl_id)

**Common Uses:**
- See schema references for detailed usage patterns

## block_target
**Purpose:** Block target information including IP ranges

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| bt_id | INT | NO | | |
| bt_address | TINYBLOB | YES | | |
| bt_user | INT | YES | | |
| bt_user_text | VARBINARY(255) | YES | | |
| bt_auto | TINYINT(1) | NO | | |
| bt_range_start | TINYBLOB | YES | | |
| bt_range_end | TINYBLOB | YES | | |
| bt_ip_hex | TINYBLOB | YES | | |
| bt_count | INT | NO | | |
| bt_address(42) | UNKNOWN | NO | | |
| bt_ip_hex(35) | UNKNOWN | NO | | |
| bt_user_text(255) | UNKNOWN | NO | | |
| bt_range_start(35) | UNKNOWN | NO | | |
| bt_range_end(35) | UNKNOWN | NO | | |

**Indexes:**
- INDEX bt_address (
- INDEX bt_ip_user_text (
- INDEX bt_range (
- INDEX bt_user (bt_user)
- PRIMARY KEY(bt_id)

**Common Uses:**
- See schema references for detailed usage patterns

## bot_passwords
**Purpose:** Bot application passwords for programmatic API access

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| bp_user | INT | NO | | |
| bp_app_id | VARBINARY(32) | NO | | |
| bp_password | TINYBLOB | NO | | |
| bp_token | BINARY(32) | NO | | |
| bp_restrictions | BLOB | NO | | |
| bp_grants | BLOB | NO | | |

**Indexes:**
- PRIMARY KEY(bp_user, bp_app_id)

**Common Uses:**
- See schema references for detailed usage patterns

## category
**Purpose:** Categories with page and file counts

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| cat_id | INT | NO | | |
| cat_title | VARBINARY(255) | NO | | |
| cat_pages | INT | NO | | |
| cat_subcats | INT | NO | | |
| cat_files | INT | NO | | |

**Indexes:**
- UNIQUE INDEX cat_title (cat_title)
- INDEX cat_pages (cat_pages)
- PRIMARY KEY(cat_id)

**Common Uses:**
- See schema references for detailed usage patterns

## categorylinks
**Purpose:** Links from pages to categories (category membership)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| cl_from | INT | NO | | |
| cl_target_id | BIGINT | NO | | |
| cl_sortkey | VARBINARY(230) | NO | | |
| cl_sortkey_prefix | VARBINARY(255) | NO | | |
| cl_timestamp | TIMESTAMP | NO | | |
| cl_type | ENUM | NO | | |
| cl_collation_id | SMALLINT | NO | | |
| cl_target_id, | cl_type | NO | | |
| cl_from | UNKNOWN | NO | | |

**Indexes:**
- INDEX cl_sortkey_id (
- INDEX cl_timestamp_id (cl_target_id, cl_timestamp)
- PRIMARY KEY(cl_from, cl_target_id)

**Common Uses:**
- See schema references for detailed usage patterns

## change_tag
**Purpose:** Tags applied to revisions and logging events

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ct_id | INT | NO | | |
| ct_rc_id | BIGINT | YES | | |
| ct_log_id | INT | YES | | |
| ct_rev_id | INT | YES | | |
| ct_params | BLOB | YES | | |
| ct_tag_id | INT | NO | | |
| ct_tag_id, | ct_rc_id | NO | | |

**Indexes:**
- UNIQUE INDEX ct_rc_tag_id (ct_rc_id, ct_tag_id)
- UNIQUE INDEX ct_log_tag_id (ct_log_id, ct_tag_id)
- UNIQUE INDEX ct_rev_tag_id (ct_rev_id, ct_tag_id)
- INDEX ct_tag_id_id (
- PRIMARY KEY(ct_id)

**Common Uses:**
- See schema references for detailed usage patterns

## change_tag_def
**Purpose:** Change tag definitions and metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ctd_id | INT | NO | | |
| ctd_name | VARBINARY(255) | NO | | |
| ctd_user_defined | TINYINT(1) | NO | | |
| ctd_count | BIGINT | NO | | |

**Indexes:**
- UNIQUE INDEX ctd_name (ctd_name)
- INDEX ctd_count (ctd_count)
- INDEX ctd_user_defined (ctd_user_defined)
- PRIMARY KEY(ctd_id)

**Common Uses:**
- See schema references for detailed usage patterns

## collation
**Purpose:** Collation information for string comparisons

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| collation_id | SMALLINT | NO | | |
| collation_name | VARBINARY(64) | NO | | |

**Indexes:**
- UNIQUE INDEX collation_name (collation_name)
- PRIMARY KEY(collation_id)

**Common Uses:**
- See schema references for detailed usage patterns

## comment
**Purpose:** Normalized comment/summary text for revisions and logs

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| comment_id | BIGINT | NO | | |
| comment_hash | INT | NO | | |
| comment_text | BLOB | NO | | |
| comment_data | BLOB | YES | | |

**Indexes:**
- INDEX comment_hash (comment_hash)
- PRIMARY KEY(comment_id)

**Common Uses:**
- See schema references for detailed usage patterns

## content
**Purpose:** Page content storage (MCR - Modular Content Representation)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| content_id | BIGINT | NO | | |
| content_size | INT | NO | | |
| content_sha1 | VARBINARY(32) | NO | | |
| content_model | SMALLINT | NO | | |
| content_address | VARBINARY(255) | NO | | |

**Indexes:**
- PRIMARY KEY(content_id)

**Common Uses:**
- See schema references for detailed usage patterns

## content_models
**Purpose:** Content model types (wikitext, json, etc)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| model_id | INT | NO | | |
| model_name | VARBINARY(64) | NO | | |

**Indexes:**
- UNIQUE INDEX model_name (model_name)
- PRIMARY KEY(model_id)

**Common Uses:**
- See schema references for detailed usage patterns

## existencelinks
**Purpose:** Links to pages that may or may not exist

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| exl_from | INT | NO | | |
| exl_target_id | BIGINT | NO | | |

**Indexes:**
- INDEX exl_target_id (exl_target_id, exl_from)
- PRIMARY KEY(exl_from, exl_target_id)

**Common Uses:**
- See schema references for detailed usage patterns

## externallinks
**Purpose:** External URLs linked from pages

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| el_id | INT | NO | | |
| el_from | INT | NO | | |
| el_to_domain_index | VARBINARY(255) | NO | | |
| el_to_path | BLOB | YES | | |
| el_to_domain_index | UNKNOWN | NO | | |
| el_to_path(60) | UNKNOWN | NO | | |

**Indexes:**
- INDEX el_from (el_from)
- INDEX el_to_domain_index_to_path (
- PRIMARY KEY(el_id)

**Common Uses:**
- See schema references for detailed usage patterns

## file
**Purpose:** MCR file metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| file_id | BIGINT | NO | | |
| file_name | VARBINARY(255) | NO | | |
| file_latest | BIGINT | NO | | |
| file_type | SMALLINT | NO | | |
| file_deleted | SMALLINT | NO | | |

**Indexes:**
- UNIQUE INDEX file_name (file_name)
- INDEX file_latest (file_latest)
- PRIMARY KEY(file_id)

**Common Uses:**
- See schema references for detailed usage patterns

## filearchive
**Purpose:** Archived file uploads

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| fa_id | INT | NO | | |
| fa_name | VARBINARY(255) | NO | | |
| fa_archive_name | VARBINARY(255) | NO | | |
| fa_storage_group | VARBINARY(16) | YES | | |
| fa_storage_key | VARBINARY(64) | NO | | |
| fa_deleted_user | INT | YES | | |
| fa_deleted_timestamp | BINARY(14) | YES | | |
| fa_deleted_reason_id | BIGINT | NO | | |
| fa_size | BIGINT | NO | | |
| fa_width | INT | NO | | |
| fa_height | INT | NO | | |
| fa_metadata | MEDIUMBLOB | YES | | |
| fa_bits | INT | NO | | |
| fa_media_type | ENUM | NO | | |
| 'UNKNOWN', | UNKNOWN | NO | | |
| 'VIDEO', | UNKNOWN | NO | | |
| 'TEXT', | UNKNOWN | NO | | |
| '3D' | UNKNOWN | NO | | |
| fa_major_mime | ENUM | NO | | |
| 'unknown', | UNKNOWN | NO | | |
| 'image', | UNKNOWN | NO | | |
| 'model', | UNKNOWN | NO | | |
| fa_minor_mime | VARBINARY(100) | NO | | |
| fa_description_id | BIGINT | NO | | |
| fa_actor | BIGINT | NO | | |
| fa_timestamp | BINARY(14) | YES | | |
| fa_deleted | TINYINT | NO | | |
| fa_sha1 | VARBINARY(32) | NO | | |
| fa_storage_group, | fa_storage_key | NO | | |
| fa_sha1(10) | UNKNOWN | NO | | |

**Indexes:**
- INDEX fa_name (fa_name, fa_timestamp)
- INDEX fa_storage_group (
- INDEX fa_deleted_timestamp (fa_deleted_timestamp)
- INDEX fa_actor_timestamp (fa_actor, fa_timestamp)
- INDEX fa_sha1 (
- PRIMARY KEY(fa_id)

**Common Uses:**
- See schema references for detailed usage patterns

## filerevision
**Purpose:** File version metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| fr_id | BIGINT | NO | | |
| fr_file | BIGINT | NO | | |
| fr_size | BIGINT | NO | | |
| fr_width | INT | NO | | |
| fr_height | INT | NO | | |
| fr_metadata | MEDIUMBLOB | NO | | |
| fr_bits | INT | NO | | |
| fr_description_id | BIGINT | NO | | |
| fr_actor | BIGINT | NO | | |
| fr_timestamp | BINARY(14) | NO | | |
| fr_sha1 | VARBINARY(32) | NO | | |
| fr_archive_name | VARBINARY(255) | NO | | |
| fr_deleted | SMALLINT | NO | | |
| fr_sha1(10) | UNKNOWN | NO | | |

**Indexes:**
- INDEX fr_actor_timestamp (fr_actor, fr_timestamp)
- INDEX fr_size (fr_size)
- INDEX fr_timestamp (fr_timestamp)
- INDEX fr_sha1 (
- INDEX fr_file (fr_file)
- PRIMARY KEY(fr_id)

**Common Uses:**
- See schema references for detailed usage patterns

## filetypes
**Purpose:** File type information

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ft_id | SMALLINT | NO | | |
| ft_media_type | VARBINARY(255) | NO | | |
| ft_major_mime | VARBINARY(255) | NO | | |
| ft_minor_mime | VARBINARY(255) | NO | | |
| ft_media_type, | ft_major_mime | NO | | |

**Indexes:**
- UNIQUE INDEX ft_media_mime (
- PRIMARY KEY(ft_id)

**Common Uses:**
- See schema references for detailed usage patterns

## image
**Purpose:** Current file uploads (images)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| img_name | VARBINARY(255) | NO | | |
| img_size | BIGINT | NO | | |
| img_width | INT | NO | | |
| img_height | INT | NO | | |
| img_metadata | MEDIUMBLOB | NO | | |
| img_bits | INT | NO | | |
| img_media_type | ENUM | NO | | |
| 'UNKNOWN', | UNKNOWN | NO | | |
| 'VIDEO', | UNKNOWN | NO | | |
| 'TEXT', | UNKNOWN | NO | | |
| '3D' | UNKNOWN | NO | | |
| img_major_mime | ENUM | NO | | |
| 'unknown', | UNKNOWN | NO | | |
| 'image', | UNKNOWN | NO | | |
| 'model', | UNKNOWN | NO | | |
| img_minor_mime | VARBINARY(100) | NO | | |
| img_description_id | BIGINT | NO | | |
| img_actor | BIGINT | NO | | |
| img_timestamp | BINARY(14) | NO | | |
| img_sha1 | VARBINARY(32) | NO | | |
| img_sha1(10) | UNKNOWN | NO | | |
| img_media_type, | img_major_mime | NO | | |

**Indexes:**
- INDEX img_actor_timestamp (img_actor, img_timestamp)
- INDEX img_size (img_size)
- INDEX img_timestamp (img_timestamp)
- INDEX img_sha1 (
- INDEX img_media_mime (
- PRIMARY KEY(img_name)

**Common Uses:**
- See schema references for detailed usage patterns

## imagelinks
**Purpose:** Links to images used in pages

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| il_from | INT | NO | | |
| il_target_id | BIGINT | NO | | |
| il_from_namespace | INT | NO | | |
| il_to | VARBINARY(255) | NO | | |
| il_from_namespace, | il_to | NO | | |
| il_from_namespace, | il_target_id | NO | | |
| il_from | UNKNOWN | NO | | |

**Indexes:**
- INDEX il_to (il_to, il_from)
- INDEX il_backlinks_namespace (
- INDEX il_target_id (il_target_id, il_from)
- INDEX il_backlinks_namespace_target_id (
- PRIMARY KEY(il_from, il_target_id)

**Common Uses:**
- See schema references for detailed usage patterns

## interwiki
**Purpose:** Interwiki prefix configuration

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| iw_prefix | VARCHAR(32) | NO | | |
| iw_url | BLOB | NO | | |
| iw_api | BLOB | NO | | |
| iw_wikiid | VARCHAR(64) | NO | | |
| iw_local | TINYINT(1) | NO | | |
| iw_trans | TINYINT | NO | | |

**Indexes:**
- PRIMARY KEY(iw_prefix)

**Common Uses:**
- See schema references for detailed usage patterns

## ip_changes
**Purpose:** IP changes for user accounts

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ipc_rev_id | INT | NO | | |
| ipc_rev_timestamp | BINARY(14) | NO | | |
| ipc_hex | VARBINARY(35) | NO | | |

**Indexes:**
- INDEX ipc_rev_timestamp (ipc_rev_timestamp)
- INDEX ipc_hex_time (ipc_hex, ipc_rev_timestamp)
- PRIMARY KEY(ipc_rev_id)

**Common Uses:**
- See schema references for detailed usage patterns

## ipblocks_restrictions
**Purpose:** Page-specific block restrictions

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ir_ipb_id | INT | NO | | |
| ir_type | TINYINT(4) | NO | | |
| ir_value | INT | NO | | |

**Indexes:**
- INDEX ir_type_value (ir_type, ir_value)
- PRIMARY KEY(ir_ipb_id, ir_type, ir_value)

**Common Uses:**
- See schema references for detailed usage patterns

## iwlinks
**Purpose:** Interwiki links

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| iwl_from | INT | NO | | |
| iwl_prefix | VARBINARY(32) | NO | | |
| iwl_title | VARBINARY(255) | NO | | |

**Indexes:**
- INDEX iwl_prefix_title_from (iwl_prefix, iwl_title, iwl_from)
- PRIMARY KEY(iwl_from, iwl_prefix, iwl_title)

**Common Uses:**
- See schema references for detailed usage patterns

## job
**Purpose:** Job queue for asynchronous tasks

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| job_id | INT | NO | | |
| job_cmd | VARBINARY(60) | NO | | |
| job_namespace | INT | NO | | |
| job_title | VARBINARY(255) | NO | | |
| job_timestamp | BINARY(14) | YES | | |
| job_params | MEDIUMBLOB | NO | | |
| job_random | INT | NO | | |
| job_attempts | INT | NO | | |
| job_token | VARBINARY(32) | NO | | |
| job_token_timestamp | BINARY(14) | YES | | |
| job_sha1 | VARBINARY(32) | NO | | |
| job_cmd | UNKNOWN | NO | | |
| job_namespace | UNKNOWN | NO | | |
| job_title | UNKNOWN | NO | | |
| job_params(128) | UNKNOWN | NO | | |

**Indexes:**
- INDEX job_sha1 (job_sha1)
- INDEX job_cmd_token (job_cmd, job_token, job_random)
- INDEX job_cmd_token_id (job_cmd, job_token, job_id)
- INDEX job_cmd (
- INDEX job_timestamp (job_timestamp)
- PRIMARY KEY(job_id)

**Common Uses:**
- See schema references for detailed usage patterns

## l10n_cache
**Purpose:** Localization message cache

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| lc_lang | VARBINARY(35) | NO | | |
| lc_key | VARCHAR(255) | NO | | |
| lc_value | MEDIUMBLOB | NO | | |

**Indexes:**
- PRIMARY KEY(lc_lang, lc_key)

**Common Uses:**
- See schema references for detailed usage patterns

## langlinks
**Purpose:** Language links (articles in other languages)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ll_from | INT | NO | | |
| ll_lang | VARBINARY(35) | NO | | |
| ll_title | VARBINARY(255) | NO | | |

**Indexes:**
- INDEX ll_lang (ll_lang, ll_title)
- PRIMARY KEY(ll_from, ll_lang)

**Common Uses:**
- See schema references for detailed usage patterns

## linktarget
**Purpose:** Normalized link targets for page links

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| lt_id | BIGINT | NO | | |
| lt_namespace | INT | NO | | |
| lt_title | VARBINARY(255) | NO | | |

**Indexes:**
- UNIQUE INDEX lt_namespace_title (lt_namespace, lt_title)
- PRIMARY KEY(lt_id)

**Common Uses:**
- See schema references for detailed usage patterns

## log_search
**Purpose:** Log event search index

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ls_field | VARBINARY(32) | NO | | |
| ls_value | VARCHAR(255) | NO | | |
| ls_log_id | INT | NO | | |

**Indexes:**
- INDEX ls_log_id (ls_log_id)
- PRIMARY KEY(ls_field, ls_value, ls_log_id)

**Common Uses:**
- See schema references for detailed usage patterns

## logging
**Purpose:** Action logs (moves, deletions, protections, etc)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| log_id | INT | NO | | |
| log_type | VARBINARY(32) | NO | | |
| log_action | VARBINARY(32) | NO | | |
| log_timestamp | BINARY(14) | NO | | |
| log_actor | BIGINT | NO | | |
| log_namespace | INT | NO | | |
| log_title | VARBINARY(255) | NO | | |
| log_page | INT | YES | | |
| log_comment_id | BIGINT | NO | | |
| log_params | BLOB | NO | | |
| log_deleted | TINYINT | NO | | |
| log_namespace, | log_title | NO | | |
| log_actor, | log_type | NO | | |
| log_type, | log_action | NO | | |

**Indexes:**
- INDEX log_type_time (log_type, log_timestamp)
- INDEX log_actor_time (log_actor, log_timestamp)
- INDEX log_page_time (
- INDEX log_times (log_timestamp)
- INDEX log_actor_type_time (
- INDEX log_page_id_time (log_page, log_timestamp)
- INDEX log_type_action (
- PRIMARY KEY(log_id)

**Common Uses:**
- See schema references for detailed usage patterns

## objectcache
**Purpose:** General object cache storage

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| keyname | VARBINARY(255) | NO | | |
| value | MEDIUMBLOB | YES | | |
| exptime | BINARY(14) | NO | | |

**Indexes:**
- INDEX exptime (exptime)
- PRIMARY KEY(keyname)

**Common Uses:**
- See schema references for detailed usage patterns

## oldimage
**Purpose:** Previous file upload versions

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| oi_name | VARBINARY(255) | NO | | |
| oi_archive_name | VARBINARY(255) | NO | | |
| oi_size | BIGINT | NO | | |
| oi_width | INT | NO | | |
| oi_height | INT | NO | | |
| oi_bits | INT | NO | | |
| oi_description_id | BIGINT | NO | | |
| oi_actor | BIGINT | NO | | |
| oi_timestamp | BINARY(14) | NO | | |
| oi_metadata | MEDIUMBLOB | NO | | |
| oi_media_type | ENUM | NO | | |
| 'UNKNOWN', | UNKNOWN | NO | | |
| 'VIDEO', | UNKNOWN | NO | | |
| 'TEXT', | UNKNOWN | NO | | |
| '3D' | UNKNOWN | NO | | |
| oi_major_mime | ENUM | NO | | |
| 'unknown', | UNKNOWN | NO | | |
| 'image', | UNKNOWN | NO | | |
| 'model', | UNKNOWN | NO | | |
| oi_minor_mime | VARBINARY(100) | NO | | |
| oi_deleted | TINYINT | NO | | |
| oi_sha1 | VARBINARY(32) | NO | | |
| oi_name | UNKNOWN | NO | | |
| oi_archive_name(14) | UNKNOWN | NO | | |
| oi_sha1(10) | UNKNOWN | NO | | |

**Indexes:**
- INDEX oi_actor_timestamp (oi_actor, oi_timestamp)
- INDEX oi_name_timestamp (oi_name, oi_timestamp)
- INDEX oi_name_archive_name (
- INDEX oi_sha1 (
- INDEX oi_timestamp (oi_timestamp)

**Common Uses:**
- See schema references for detailed usage patterns

## page
**Purpose:** Wiki pages (core table)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| page_id | INT | NO | | |
| page_namespace | INT | NO | | |
| page_title | VARBINARY(255) | NO | | |
| page_is_redirect | TINYINT | NO | | |
| page_is_new | TINYINT | NO | | |
| page_random | DOUBLE | NO | | |
| page_touched | BINARY(14) | NO | | |
| page_links_updated | BINARY(14) | YES | | |
| page_latest | INT | NO | | |
| page_len | INT | NO | | |
| page_content_model | VARBINARY(32) | YES | | |
| page_lang | VARBINARY(35) | YES | | |
| page_is_redirect, | page_namespace | NO | | |
| page_len | UNKNOWN | NO | | |

**Indexes:**
- UNIQUE INDEX page_name_title (page_namespace, page_title)
- INDEX page_random (page_random)
- INDEX page_len (page_len)
- INDEX page_redirect_namespace_len (
- PRIMARY KEY(page_id)

**Common Uses:**
- See schema references for detailed usage patterns

## page_props
**Purpose:** Page properties and metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| pp_page | INT | NO | | |
| pp_propname | VARBINARY(60) | NO | | |
| pp_value | BLOB | NO | | |
| pp_sortkey | FLOAT | YES | | |

**Indexes:**
- UNIQUE INDEX pp_propname_page (pp_propname, pp_page)
- UNIQUE INDEX pp_propname_sortkey_page (pp_propname, pp_sortkey, pp_page)
- PRIMARY KEY(pp_page, pp_propname)

**Common Uses:**
- See schema references for detailed usage patterns

## page_restrictions
**Purpose:** Page protection restrictions

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| pr_id | INT | NO | | |
| pr_page | INT | NO | | |
| pr_type | VARBINARY(60) | NO | | |
| pr_level | VARBINARY(60) | NO | | |
| pr_cascade | TINYINT | NO | | |
| pr_expiry | VARBINARY(14) | YES | | |

**Indexes:**
- UNIQUE INDEX pr_pagetype (pr_page, pr_type)
- INDEX pr_typelevel (pr_type, pr_level)
- INDEX pr_level (pr_level)
- INDEX pr_cascade (pr_cascade)
- PRIMARY KEY(pr_id)

**Common Uses:**
- See schema references for detailed usage patterns

## pagelinks
**Purpose:** Links from one page to another

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| pl_from | INT | NO | | |
| pl_target_id | BIGINT | NO | | |
| pl_from_namespace | INT | NO | | |
| pl_from_namespace, | pl_target_id | NO | | |
| pl_from | UNKNOWN | NO | | |

**Indexes:**
- INDEX pl_target_id (pl_target_id, pl_from)
- INDEX pl_backlinks_namespace_target_id (
- PRIMARY KEY(pl_from, pl_target_id)

**Common Uses:**
- See schema references for detailed usage patterns

## protected_titles
**Purpose:** Protected/reserved page titles

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| pt_namespace | INT | NO | | |
| pt_title | VARBINARY(255) | NO | | |
| pt_user | INT | NO | | |
| pt_reason_id | BIGINT | NO | | |
| pt_timestamp | BINARY(14) | NO | | |
| pt_expiry | VARBINARY(14) | NO | | |
| pt_create_perm | VARBINARY(60) | NO | | |

**Indexes:**
- INDEX pt_timestamp (pt_timestamp)
- PRIMARY KEY(pt_namespace, pt_title)

**Common Uses:**
- See schema references for detailed usage patterns

## querycache
**Purpose:** Cached query results

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| qc_type | VARBINARY(32) | NO | | |
| qc_value | INT | NO | | |
| qc_namespace | INT | NO | | |
| qc_title | VARBINARY(255) | NO | | |

**Indexes:**
- INDEX qc_type (qc_type, qc_value)

**Common Uses:**
- See schema references for detailed usage patterns

## querycache_info
**Purpose:** Query cache metadata

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| qci_type | VARBINARY(32) | NO | | |
| qci_timestamp | BINARY(14) | NO | | |

**Indexes:**
- PRIMARY KEY(qci_type)

**Common Uses:**
- See schema references for detailed usage patterns

## querycachetwo
**Purpose:** Additional cached query results

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| qcc_type | VARBINARY(32) | NO | | |
| qcc_value | INT | NO | | |
| qcc_namespace | INT | NO | | |
| qcc_title | VARBINARY(255) | NO | | |
| qcc_namespacetwo | INT | NO | | |
| qcc_titletwo | VARBINARY(255) | NO | | |
| qcc_type, | qcc_namespace | NO | | |
| qcc_type, | qcc_namespacetwo | NO | | |

**Indexes:**
- INDEX qcc_type (qcc_type, qcc_value)
- INDEX qcc_title (
- INDEX qcc_titletwo (

**Common Uses:**
- See schema references for detailed usage patterns

## recentchanges
**Purpose:** Recent changes feed

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| rc_id | BIGINT | NO | | |
| rc_timestamp | BINARY(14) | NO | | |
| rc_actor | BIGINT | NO | | |
| rc_namespace | INT | NO | | |
| rc_title | VARBINARY(255) | NO | | |
| rc_comment_id | BIGINT | NO | | |
| rc_minor | TINYINT | NO | | |
| rc_bot | TINYINT | NO | | |
| rc_cur_id | INT | NO | | |
| rc_this_oldid | INT | NO | | |
| rc_last_oldid | INT | NO | | |
| rc_source | VARBINARY(16) | NO | | |
| rc_patrolled | TINYINT | NO | | |
| rc_ip | VARBINARY(40) | NO | | |
| rc_old_len | INT | YES | | |
| rc_new_len | INT | YES | | |
| rc_deleted | TINYINT | NO | | |
| rc_logid | INT | NO | | |
| rc_log_type | VARBINARY(255) | YES | | |
| rc_log_action | VARBINARY(255) | YES | | |
| rc_params | BLOB | YES | | |
| rc_namespace, | rc_title | NO | | |
| rc_source, | rc_namespace | NO | | |
| rc_namespace, | rc_source | NO | | |
| rc_timestamp | UNKNOWN | NO | | |

**Indexes:**
- INDEX rc_timestamp (rc_timestamp)
- INDEX rc_namespace_title_timestamp (
- INDEX rc_cur_id (rc_cur_id)
- INDEX rc_source_name_timestamp (
- INDEX rc_ip (rc_ip)
- INDEX rc_ns_actor (rc_namespace, rc_actor)
- INDEX rc_actor (rc_actor, rc_timestamp)
- INDEX rc_name_source_patrolled_timestamp (
- INDEX rc_this_oldid (rc_this_oldid)
- PRIMARY KEY(rc_id)

**Common Uses:**
- See schema references for detailed usage patterns

## redirect
**Purpose:** Page redirect targets

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| rd_from | INT | NO | | |
| rd_namespace | INT | NO | | |
| rd_title | VARBINARY(255) | NO | | |
| rd_interwiki | VARCHAR(32) | YES | | |
| rd_fragment | VARBINARY(255) | YES | | |

**Indexes:**
- INDEX rd_ns_title (rd_namespace, rd_title, rd_from)
- PRIMARY KEY(rd_from)

**Common Uses:**
- See schema references for detailed usage patterns

## revision
**Purpose:** Page revisions (edit history)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| rev_id | BIGINT | NO | | |
| rev_page | INT | NO | | |
| rev_comment_id | BIGINT | NO | | |
| rev_actor | BIGINT | NO | | |
| rev_timestamp | BINARY(14) | NO | | |
| rev_minor_edit | TINYINT | NO | | |
| rev_deleted | TINYINT | NO | | |
| rev_len | INT | YES | | |
| rev_parent_id | BIGINT | YES | | |
| rev_page, | rev_actor | NO | | |

**Indexes:**
- INDEX rev_timestamp (rev_timestamp)
- INDEX rev_page_timestamp (rev_page, rev_timestamp)
- INDEX rev_actor_timestamp (rev_actor, rev_timestamp, rev_id)
- INDEX rev_page_actor_timestamp (
- PRIMARY KEY(rev_id)

**Common Uses:**
- See schema references for detailed usage patterns

## searchindex
**Purpose:** Full-text search index

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| si_page | INT | NO | | |
| si_title | MEDIUMTEXT | NO | | |
| si_text | MEDIUMTEXT | NO | | |
| FULLTEXT | INDEX | NO | | |
| FULLTEXT | INDEX | NO | | |

**Indexes:**
- PRIMARY KEY(si_page)

**Common Uses:**
- See schema references for detailed usage patterns

## site_identifiers
**Purpose:** Site identifiers

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| si_type | VARBINARY(32) | NO | | |
| si_key | VARBINARY(32) | NO | | |
| si_site | INT | NO | | |

**Indexes:**
- INDEX si_site (si_site)
- INDEX si_key (si_key)
- PRIMARY KEY(si_type, si_key)

**Common Uses:**
- See schema references for detailed usage patterns

## site_stats
**Purpose:** Wiki statistics (page count, user count, etc)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ss_row_id | INT | NO | | |
| ss_total_edits | BIGINT | YES | | |
| ss_good_articles | BIGINT | YES | | |
| ss_total_pages | BIGINT | YES | | |
| ss_users | BIGINT | YES | | |
| ss_active_users | BIGINT | YES | | |
| ss_images | BIGINT | YES | | |

**Indexes:**
- PRIMARY KEY(ss_row_id)

**Common Uses:**
- See schema references for detailed usage patterns

## sites
**Purpose:** Configured sites for multi-wiki installations

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| site_id | INT | NO | | |
| site_global_key | VARBINARY(64) | NO | | |
| site_type | VARBINARY(32) | NO | | |
| site_group | VARBINARY(32) | NO | | |
| site_source | VARBINARY(32) | NO | | |
| site_language | VARBINARY(35) | NO | | |
| site_protocol | VARBINARY(32) | NO | | |
| site_domain | VARCHAR(255) | NO | | |
| site_data | BLOB | NO | | |
| site_forward | TINYINT(1) | NO | | |
| site_config | BLOB | NO | | |

**Indexes:**
- UNIQUE INDEX site_global_key (site_global_key)
- PRIMARY KEY(site_id)

**Common Uses:**
- See schema references for detailed usage patterns

## slot_roles
**Purpose:** Content slot role definitions

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| role_id | INT | NO | | |
| role_name | VARBINARY(64) | NO | | |

**Indexes:**
- UNIQUE INDEX role_name (role_name)
- PRIMARY KEY(role_id)

**Common Uses:**
- See schema references for detailed usage patterns

## slots
**Purpose:** Content slots for MCR (multiple slots per revision)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| slot_revision_id | BIGINT | NO | | |
| slot_role_id | SMALLINT | NO | | |
| slot_content_id | BIGINT | NO | | |
| slot_origin | BIGINT | NO | | |
| slot_revision_id, | slot_origin | NO | | |

**Indexes:**
- INDEX slot_revision_origin_role (
- PRIMARY KEY(slot_revision_id, slot_role_id)

**Common Uses:**
- See schema references for detailed usage patterns

## templatelinks
**Purpose:** Template transclusions in pages

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| tl_from | INT | NO | | |
| tl_target_id | BIGINT | NO | | |
| tl_from_namespace | INT | NO | | |
| tl_from_namespace, | tl_target_id | NO | | |
| tl_from | UNKNOWN | NO | | |

**Indexes:**
- INDEX tl_target_id (tl_target_id, tl_from)
- INDEX tl_backlinks_namespace_target_id (
- PRIMARY KEY(tl_from, tl_target_id)

**Common Uses:**
- See schema references for detailed usage patterns

## text
**Purpose:** DEPRECATED - Old revision text storage (use content table)

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| old_id | INT | NO | | |
| old_text | MEDIUMBLOB | NO | | |
| old_flags | TINYBLOB | NO | | |

**Indexes:**
- PRIMARY KEY(old_id)

**Common Uses:**
- See schema references for detailed usage patterns

## updatelog
**Purpose:** Schema update history

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ul_key | VARCHAR(255) | NO | | |
| ul_value | BLOB | YES | | |

**Indexes:**
- PRIMARY KEY(ul_key)

**Common Uses:**
- See schema references for detailed usage patterns

## uploadstash
**Purpose:** Temporary upload staging area

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| us_id | INT | NO | | |
| us_user | INT | NO | | |
| us_key | VARCHAR(255) | NO | | |
| us_orig_path | VARCHAR(255) | NO | | |
| us_path | VARCHAR(255) | NO | | |
| us_source_type | VARCHAR(50) | YES | | |
| us_timestamp | BINARY(14) | NO | | |
| us_status | VARCHAR(50) | NO | | |
| us_chunk_inx | INT | YES | | |
| us_props | BLOB | YES | | |
| us_size | BIGINT | NO | | |
| us_sha1 | VARCHAR(31) | NO | | |
| us_mime | VARCHAR(255) | YES | | |
| us_media_type | ENUM | NO | | |
| 'UNKNOWN', | UNKNOWN | NO | | |
| 'VIDEO', | UNKNOWN | NO | | |
| 'TEXT', | UNKNOWN | NO | | |
| '3D' | UNKNOWN | NO | | |
| us_image_width | INT | YES | | |
| us_image_height | INT | YES | | |
| us_image_bits | SMALLINT | YES | | |

**Indexes:**
- INDEX us_user (us_user)
- UNIQUE INDEX us_key (us_key)
- INDEX us_timestamp (us_timestamp)
- PRIMARY KEY(us_id)

**Common Uses:**
- See schema references for detailed usage patterns

## user
**Purpose:** User account information

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| user_id | INT | NO | | |
| user_name | VARBINARY(255) | NO | | |
| user_real_name | VARBINARY(255) | NO | | |
| user_password | TINYBLOB | NO | | |
| user_newpassword | TINYBLOB | NO | | |
| user_newpass_time | BINARY(14) | YES | | |
| user_email | TINYTEXT | NO | | |
| user_touched | BINARY(14) | NO | | |
| user_token | BINARY(32) | NO | | |
| user_email_authenticated | BINARY(14) | YES | | |
| user_email_token | BINARY(32) | YES | | |
| user_email_token_expires | BINARY(14) | YES | | |
| user_registration | BINARY(14) | YES | | |
| user_editcount | INT | YES | | |
| user_password_expires | VARBINARY(14) | YES | | |
| user_is_temp | TINYINT(1) | NO | | |
| user_email(50) | UNKNOWN | NO | | |

**Indexes:**
- UNIQUE INDEX user_name (user_name)
- INDEX user_email_token (user_email_token)
- INDEX user_email (
- PRIMARY KEY(user_id)

**Common Uses:**
- See schema references for detailed usage patterns

## user_autocreate_serial
**Purpose:** Auto-created user sequence

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| uas_shard | INT | NO | | |
| uas_year | SMALLINT | NO | | |
| uas_value | INT | NO | | |

**Indexes:**
- PRIMARY KEY(uas_shard, uas_year)

**Common Uses:**
- See schema references for detailed usage patterns

## user_former_groups
**Purpose:** Former group memberships

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ufg_user | INT | NO | | |
| ufg_group | VARBINARY(255) | NO | | |

**Indexes:**
- PRIMARY KEY(ufg_user, ufg_group)

**Common Uses:**
- See schema references for detailed usage patterns

## user_groups
**Purpose:** Current user group memberships

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| ug_user | INT | NO | | |
| ug_group | VARBINARY(255) | NO | | |
| ug_expiry | VARBINARY(14) | YES | | |

**Indexes:**
- INDEX ug_group (ug_group)
- INDEX ug_expiry (ug_expiry)
- PRIMARY KEY(ug_user, ug_group)

**Common Uses:**
- See schema references for detailed usage patterns

## user_newtalk
**Purpose:** New talk message flags

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| user_id | INT | NO | | |
| user_ip | VARBINARY(40) | NO | | |
| user_last_timestamp | BINARY(14) | YES | | |

**Indexes:**
- INDEX un_user_id (user_id)
- INDEX un_user_ip (user_ip)

**Common Uses:**
- See schema references for detailed usage patterns

## user_properties
**Purpose:** User preferences and settings

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| up_user | INT | NO | | |
| up_property | VARBINARY(255) | NO | | |
| up_value | BLOB | YES | | |

**Indexes:**
- INDEX up_property (up_property)
- PRIMARY KEY(up_user, up_property)

**Common Uses:**
- See schema references for detailed usage patterns

## watchlist
**Purpose:** User watchlist entries

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| wl_id | INT | NO | | |
| wl_user | INT | NO | | |
| wl_namespace | INT | NO | | |
| wl_title | VARBINARY(255) | NO | | |
| wl_notificationtimestamp | BINARY(14) | YES | | |
| wl_user, | wl_notificationtimestamp | NO | | |

**Indexes:**
- UNIQUE INDEX wl_user (wl_user, wl_namespace, wl_title)
- INDEX wl_namespace_title (wl_namespace, wl_title)
- INDEX wl_user_notificationtimestamp (
- PRIMARY KEY(wl_id)

**Common Uses:**
- See schema references for detailed usage patterns

## watchlist_expiry
**Purpose:** Watchlist entry expiry times

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| we_item | INT | NO | | |
| we_expiry | BINARY(14) | NO | | |

**Indexes:**
- INDEX we_expiry (we_expiry)
- PRIMARY KEY(we_item)

**Common Uses:**
- See schema references for detailed usage patterns

## watchlist_label
**Purpose:** Custom watchlist labels

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| wll_id | INT | NO | | |
| wll_user | INT | NO | | |
| wll_name | VARBINARY(255) | NO | | |

**Indexes:**
- UNIQUE INDEX wll_user_name (wll_user, wll_name)
- PRIMARY KEY(wll_id)

**Common Uses:**
- See schema references for detailed usage patterns

## watchlist_label_member
**Purpose:** Watchlist label membership

**Fields:**
| Field | Type | NULL | Key | Description |
|-------|------|------|-----|-------------|
| wlm_label | INT | NO | | |
| wlm_item | INT | NO | | |

**Indexes:**
- INDEX wlm_item (wlm_item)
- PRIMARY KEY(wlm_label, wlm_item)

**Common Uses:**
- See schema references for detailed usage patterns
