# Common Wikimedia Gerrit Workflows

This document provides practical examples of common Gerrit code review workflows using `git-review` for Wikimedia projects.

## Table of Contents

- [Getting Started](#getting-started)
- [Submitting Changes](#submitting-changes)
- [Reviewing Changes](#reviewing-changes)
- [Working with Patchsets](#working-with-patchsets)
- [Phabricator Integration](#phabricator-integration)
- [Topics and Dependencies](#topics-and-dependencies)
- [Advanced Workflows](#advanced-workflows)
- [SSH Commands](#ssh-commands)
- [Automation Examples](#automation-examples)

## Getting Started

### Initial Repository Setup

```bash
# Clone a Wikimedia repository
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/core.git
cd mediawiki

# Or use HTTPS (after configuring SSH)
git clone https://gerrit.wikimedia.org/r/mediawiki/core.git

# Setup git-review (one-time)
git review -s --verbose

# Verify setup
cat .gitreview
```

### Common Wikimedia Repositories

```bash
# MediaWiki Core
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/core.git

# Popular Extensions
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/extensions/CiteThisPage.git
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/extensions/VisualEditor.git
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/extensions/Wikibase.git

# Popular Skins
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/skins/Vector.git
git clone ssh://gerrit.wikimedia.org:29418/mediawiki/skins/MinervaNeue.git

# Operations
git clone ssh://gerrit.wikimedia.org:29418/operations/puppet.git

# Toolforge
git clone ssh://gerrit.wikimedia.org:29418/labs/tools/mytool.git

# Sandbox (for practice)
git clone ssh://gerrit.wikimedia.org:29418/sandbox.git
```

### Configure Commit Hook

```bash
# Install commit-msg hook for Change-Id generation
git review -s

# Verify hook is installed
ls -l .git/hooks/commit-msg

# Test with a commit
git commit --allow-empty -m "test: verify Change-Id generation"
git log -1
# Should see "Change-Id: I..." in commit message
```

### Branch Configuration

Some repositories use `main` instead of `master`:

```bash
# Check default branch
git branch -r | head

# Configure for main branch if needed
git config --add gitreview.branch main
```

## Submitting Changes

### Basic Submission Workflow

```bash
# Create feature branch (use Phabricator task if available)
git checkout -b T123456-feature-name origin/master

# Make changes
vim includes/SomeFile.php

# Commit with descriptive message
git commit -m "Add new feature for user profiles

This adds a REST endpoint that returns user profile data.

Bug: T123456
Change-Id: Ixxx
"

# Submit for review
git review
```

### Submit with Topic

```bash
# Group related changes under a topic
git commit -m "Part 1: Add user model"
git review -t user-profile-feature

# Additional changes in same topic
git checkout main
git checkout -b feature/user-api
# ... make changes ...
git commit -m "Part 2: Add user API"
git review -t user-profile-feature
```

### Submit with Reviewers

```bash
# Add reviewers when submitting
git review --reviewers username@wikimedia.org

# Add multiple reviewers
git review \
  --reviewers backend-team@wikimedia.org \
  --reviewers security-team@wikimedia.org
```

### Submit Draft/WIP Changes

```bash
# Submit as work-in-progress
git review -D

# Later, publish the change via Gerrit web UI
# or use SSH:
ssh -p 29418 user@gerrit.wikimedia.org gerrit review 123456 --publish
```

### Dry-Run Before Submitting

```bash
# See what would be submitted
git review -n

# Review the output, then submit
git review
```

## Reviewing Changes

### Download Change for Review

```bash
# Download specific change
git review -d 123456

# This creates branch: review/username/topic
git branch
# * review/alice/user-api
#   main

# Review the code
git log -p HEAD^..HEAD
git diff main..HEAD

# Test the change
composer test
phpunit

# Return to main
git checkout main
```

### Download Specific Patchset

```bash
# Download patchset 3 of change 123456
git review -d 123456,3

# Compare patchsets
git review -d 123456,2
PATCHSET_2=$(git rev-parse HEAD)
git review -d 123456,3
git diff $PATCHSET_2..HEAD
```

### Cherry-pick for Quick Testing

```bash
# Apply change without creating branch
git checkout main
git review -x 123456

# Now the change is on main (don't push!)
# Test it
composer install
phpunit

# Discard when done
git reset --hard origin/master
```

### Compare Changes

```bash
# Compare your local work to remote change
git review -m 123456

# Shows diff between your changes and the review
```

## Working with Patchsets

### Update Your Change

```bash
# Download your change
git review -d 123456

# Make requested changes
vim includes/SomeFile.php

# Amend the commit (preserves Change-Id)
git commit --amend

# Upload new patchset
git review
```

### Rebase on Latest Main

```bash
# Download your change
git review -d 123456

# Rebase on latest main
git fetch origin
git rebase origin/master

# Upload rebased patchset
git review
```

### Submit Without Rebase

```bash
# Submit exactly as-is (no rebase)
git review -R

# Useful when you've carefully tested specific commits
```

### Split a Change

```bash
# Download the change
git review -d 123456

# Reset to split commits
git reset HEAD^

# Create first commit
git add file1.php
git commit -m "Part 1: Add data model"
git review -t feature-name

# Create second commit
git add file2.php
git commit -m "Part 2: Add API endpoint"
git review -t feature-name
```

### Squash Multiple Commits

```bash
# If you have multiple commits that should be one
git rebase -i HEAD~3

# In editor, change:
#   pick abc123 commit 1
#   pick def456 commit 2
#   pick ghi789 commit 3
# To:
#   pick abc123 commit 1
#   squash def456 commit 2
#   squash ghi789 commit 3

# Upload squashed change
git review
```

## Phabricator Integration

### Include Task in Commit Message

```bash
# Include Phabricator task
git commit -m "Fix null pointer exception in parser

The parser was throwing an exception when handling empty input.
Added null check to prevent crashes.

Bug: T123456
Change-Id: Iabc123def456
"
```

### Create Branch from Task

```bash
# Branch named after Phabricator task
git checkout -b T123456-fix-bug origin/master

# Work on the fix
# ... make changes ...

git commit -m "Fix null pointer exception

Bug: T123456
Change-Id: Ixxx
"

git review -t T123456
```

### Query Changes by Task

```bash
# Find changes related to a Phabricator task
ssh -p 29418 user@gerrit.wikimedia.org \
  gerrit query "Bug: T123456"

# Or search commit message
ssh -p 29418 user@gerrit.wikimedia.org \
  gerrit query --format=JSON message:T123456
```

### Auto-link from Phabricator

When you include `Bug: T123456` in your commit message, Gerrit automatically links the change to the Phabricator task. No manual linking needed.

## Topics and Dependencies

### Create Topic Chain

```bash
# First change in series
git checkout main
git checkout -b feature/step1
# ... make changes ...
git commit -m "Step 1: Add database schema"
git review -t multi-step-feature

# Second change (depends on first)
git checkout -b feature/step2
# ... make changes ...
git commit -m "Step 2: Add API endpoint"
git review -t multi-step-feature

# Third change
git checkout -b feature/step3
# ... make changes ...
git commit -m "Step 3: Add UI components"
git review -t multi-step-feature
```

### Update Change in Chain

```bash
# Download the middle change
git review -d 123457

# Make updates
git commit --amend

# Rebase dependent changes
git review

# Update dependent changes too
git review -d 123458
git rebase review/user/step2
git review
```

### View All Changes in Topic

```bash
# Query changes by topic
ssh -p 29418 user@gerrit.wikimedia.org \
  gerrit query topic:multi-step-feature status:open

# Or via web:
# https://gerrit.wikimedia.org/r/#/q/topic:multi-step-feature
```

## Advanced Workflows

### Work on Multiple Changes

```bash
# Create multiple independent changes
git checkout main
git checkout -b feature/change1
# ... work ...
git commit -m "Add feature 1"
git review

git checkout main
git checkout -b feature/change2
# ... work ...
git commit -m "Add feature 2"
git review

# List local review branches
git branch | grep review/
```

### Recover from Mistakes

```bash
# Forgot to amend, created new change instead
# Download the wrong new change
git review -d 123458

# Check both commits
git log -2 --oneline

# Squash them
git rebase -i HEAD~2
# Mark second commit as 'squash'

# Upload corrected change
git review
```

### Backport to Release Branch

```bash
# Download change from main
git review -d 123456

# Create backport branch
git checkout -b wmf/1.40.0-wikibase origin/wmf/1.40.0-wikibase

# Cherry-pick the change
git cherry-pick review/user/feature

# Resolve conflicts if needed
# ... fix conflicts ...
git add .
git cherry-pick --continue

# Submit to stable branch
git review
```

### Finish and Clean Up

```bash
# Submit and clean up local branch
git review -f

# This does:
# 1. Submits the change
# 2. Deletes local branch
# 3. Switches back to main
```

## SSH Commands

### Query Changes

```bash
# List open changes
ssh -p 29418 user@gerrit.wikimedia.org gerrit query status:open

# List your changes
ssh -p 29418 user@gerrit.wikimedia.org gerrit query owner:self status:open

# Find changes by project
ssh -p 29418 user@gerrit.wikimedia.org gerrit query project:mediawiki/core

# Find changes by topic
ssh -p 29418 user@gerrit.wikimedia.org gerrit query topic:T123456

# Complex query
ssh -p 29418 user@gerrit.wikimedia.org gerrit query \
  'project:mediawiki/extensions/CiteThisPage AND status:open AND -age:7d'

# Get JSON output
ssh -p 29418 user@gerrit.wikimedia.org gerrit query \
  --format=JSON status:open project:mediawiki/core
```

### Review from Command Line

```bash
# Approve change
ssh -p 29418 user@gerrit.wikimedia.org gerrit review \
  123456,3 --verified +1 --code-review +2 --message "'LGTM!'"

# Request changes
ssh -p 29418 user@gerrit.wikimedia.org gerrit review \
  123456,3 --code-review -1 --message "'Please fix the error handling'"

# Submit change
ssh -p 29418 user@gerrit.wikimedia.org gerrit review \
  123456,3 --submit
```

### Abandon/Restore Changes

```bash
# Abandon change
ssh -p 29418 user@gerrit.wikimedia.org gerrit review \
  123456 --abandon --message "'No longer needed'"

# Restore change
ssh -p 29418 user@gerrit.wikimedia.org gerrit review \
  123456 --restore --message "'Actually still needed'"
```

### Manage Topics

```bash
# Set topic
ssh -p 29418 user@gerrit.wikimedia.org gerrit set-topic \
  123456 feature-name

# Remove topic
ssh -p 29418 user@gerrit.wikimedia.org gerrit set-topic \
  123456 ""
```

## Automation Examples

### Daily Review Queue

```bash
#!/bin/bash
# Check your review queue each morning

echo "=== Changes Waiting for Your Review ==="
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON \
  'status:open AND reviewer:self -owner:self' | \
  jq -r 'select(.number != null) | "  #\(.number): \(.subject) (@\(.owner.username))"'

echo -e "\n=== Your Changes Needing Attention ==="
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON \
  'status:open AND owner:self' | \
  jq -r 'select(.number != null) | "  #\(.number): \(.subject) (Score: \(.currentPatchSet.approvals[0].value // "not reviewed"))"'
```

### Auto-sync with Latest Changes

```bash
#!/bin/bash
# Update all local review branches

for branch in $(git branch | grep review/); do
  echo "Updating $branch..."
  git checkout $branch

  # Fetch latest patchset
  CHANGE_NUM=$(git log -1 --format=%B | grep -oP 'Change-Id: I\K[a-f0-9]+' | head -1)

  if [ -n "$CHANGE_NUM" ]; then
    # Find change number from Change-Id
    NUM=$(ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
      --format=JSON change:I$CHANGE_NUM | \
      jq -r 'select(.number != null) | .number')

    if [ -n "$NUM" ]; then
      git review -d $NUM
    fi
  fi
done

git checkout main
```

### Submit Change Chain

```bash
#!/bin/bash
# Submit multiple changes in order

TOPIC="feature-name"

# Get all changes in topic, sorted by number
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON topic:$TOPIC status:open | \
  jq -r 'select(.number != null) | .number' | \
  sort -n | \
  while read num; do
    echo "Reviewing change $num..."

    # Download and test
    git review -d $num

    # Run tests
    if composer test; then
      echo "Tests passed for $num"

      # Approve via SSH
      ssh -p 29418 $USER@gerrit.wikimedia.org gerrit review \
        $num --verified +1 --message "'Automated verification passed'"
    else
      echo "Tests failed for $num - stopping"
      break
    fi
  done

git checkout main
```

### Monitor Change Status

```bash
#!/bin/bash
# Monitor specific change for updates

CHANGE_NUM=$1
INTERVAL=${2:-60}  # Check every 60 seconds

echo "Monitoring change $CHANGE_NUM..."

LAST_UPDATED=""
while true; do
  INFO=$(ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
    --format=JSON $CHANGE_NUM)

  UPDATED=$(echo "$INFO" | jq -r '.lastUpdated')
  STATUS=$(echo "$INFO" | jq -r '.status')

  if [ "$UPDATED" != "$LAST_UPDATED" ]; then
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Change $CHANGE_NUM updated - Status: $STATUS"

    # Show latest comments
    echo "$INFO" | jq -r '.comments[]? | "  \(.reviewer.username): \(.message)"'

    LAST_UPDATED=$UPDATED

    # Exit if merged or abandoned
    if [ "$STATUS" = "MERGED" ] || [ "$STATUS" = "ABANDONED" ]; then
      echo "Change $STATUS - exiting monitor"
      break
    fi
  fi

  sleep $INTERVAL
done
```

### Generate Weekly Report

```bash
#!/bin/bash
# Weekly activity report

WEEK_AGO=$(date -d '7 days ago' '+%Y-%m-%d')

echo "=== Gerrit Activity Report (last 7 days) ==="

echo -e "\nChanges Merged:"
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON \
  "status:merged AND after:$WEEK_AGO" | \
  jq -r 'select(.number != null) | "  #\(.number): \(.subject) (@\(.owner.username))"'

echo -e "\nChanges Abandoned:"
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON \
  "status:abandoned AND after:$WEEK_AGO" | \
  jq -r 'select(.number != null) | "  #\(.number): \(.subject) (@\(.owner.username))"'

echo -e "\nActive Changes (still open):"
ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
  --format=JSON \
  "status:open AND after:$WEEK_AGO" | \
  jq -r 'select(.number != null) | "  #\(.number): \(.subject) (@\(.owner.username))"'
```

## Tips for Efficient Workflows

### Git Aliases

Add to `~/.gitconfig`:

```ini
[alias]
    # git-review shortcuts
    gr = review
    grd = review -d
    grx = review -x
    grf = review -f
    grn = review -n
```

Usage:
```bash
git gr              # Submit review
git grd 123456     # Download change
git grx 123456     # Cherry-pick change
git grf            # Submit and finish
```

### Bash Functions

Add to `~/.bashrc`:

```bash
# Download and checkout Gerrit change
gr() {
  git review -d "$1"
}

# Query Gerrit changes
gq() {
  ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query "$@"
}

# Review from command line
gapprove() {
  ssh -p 29418 $USER@gerrit.wikimedia.org gerrit review \
    "$1" --verified +1 --code-review +2 --message "'$2'"
}

# List my open changes
mychanges() {
  ssh -p 29418 $USER@gerrit.wikimedia.org gerrit query \
    --format=JSON 'owner:self status:open' | \
    jq -r 'select(.number != null) | "\(.number)\t\(.subject)"'
}
```

### Environment Variables

```bash
# Set Gerrit username
export GERRIT_USER=myusername

# Create wrapper for SSH
gerrit() {
  ssh -p 29418 $GERRIT_USER@gerrit.wikimedia.org gerrit "$@"
}

# Usage:
gerrit query status:open
gerrit review 123456 --code-review +2
```

### Pre-push Hook

Validate before pushing to Gerrit:

```bash
# .git/hooks/pre-push
#!/bin/bash

# Check for Change-Id
if ! git log -1 --format=%B | grep -q '^Change-Id:'; then
  echo "Error: Missing Change-Id in commit message"
  echo "Run: git review -s (to install commit-msg hook)"
  exit 1
fi

# Check for Bug: T123456 (optional but recommended for Wikimedia)
if ! git log -1 --format=%B | grep -q '^Bug:'; then
  echo "Warning: Consider including Bug: T123456 in commit message"
fi

# Run tests (if available)
if [ -f composer.json ]; then
  if ! composer test 2>/dev/null; then
    echo "Warning: Tests failed"
  fi
fi

exit 0
```

```bash
chmod +x .git/hooks/pre-push
```

## Additional Resources

- [MediaWiki Gerrit Tutorial](https://www.mediawiki.org/wiki/Gerrit/Tutorial)
- [Gerrit Advanced Usage](https://www.mediawiki.org/wiki/Gerrit/Advanced_usage)
- [Commit Message Guidelines](https://www.mediawiki.org/wiki/Gerrit/Commit_message_guidelines)
- [Gerrit Troubleshooting](https://www.mediawiki.org/wiki/Gerrit/Troubleshooting)
- [git-review Manual](https://docs.opendev.org/opendev/git-review/latest/)
- [Gerrit Documentation](https://gerrit.wikimedia.org/r/Documentation/)
