# Wiki Agent Skills

A collection of skills for AI coding agents focused on Wikimedia projects. Skills are packaged instructions that extend agent capabilities for working with Wikipedia, Wikidata, MediaWiki, and Wikimedia design systems.

Skills follow the [Agent Skills](https://agentskills.io/) format.

## Available Skills

- **[wikipedia-editor-research](skills/wikipedia-editor-research/)** - Draft Wikipedia articles with proper Wikitext, citations, and NPOV compliance
- **[wikidata-natural-query](skills/wikidata-natural-query/)** - Query Wikidata using natural language for entity information and relationships
- **[wikipedia-rest-api](skills/wikipedia-rest-api/)** - Comprehensive guide to Wikipedia REST API with code generation for multiple languages
- **[mediawiki-database-tables](skills/mediawiki-database-tables/)** - Master MediaWiki database schema with optimized query patterns
- **[mediawiki-extension-development](skills/mediawiki-extension-development/)** - Create MediaWiki extensions from setup to production deployment
- **[codex-design-tokens](skills/codex-design-tokens/)** - Build UIs using Wikimedia Codex design tokens for consistent styling
- **[wikimedia-gerrit](skills/wikimedia-gerrit/)** - Work with Wikimedia Gerrit code review using git-review and SSH commands

## Installation

```bash
npx skills add git@gitlab.wikimedia.org:santhosh/wiki-skills.git
```

## Usage

Skills are automatically available once installed. The agent will use them when relevant tasks are detected.

**Examples:**
```
Draft a Wikipedia article about Marie Curie's Nobel Prizes
```
```
What is the population of France? (uses Wikidata)
```
```
Create a MediaWiki extension that adds a special page for user statistics
```
```
Create a simple website listing latest 10 contributors to a given wiki page using Codex design tokens
```
```
Write a SQL query to find MediaWiki pages created last month
```

## Skill Structure

Each skill contains:
- `SKILL.md` - Instructions for the agent
- `references/` - Supporting documentation (optional)
- `assets/` - Template files for output (optional)

## License

MIT
