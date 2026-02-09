# Wikimedia Deployment Checklist

<!-- grep: "deployment", "Wikimedia", "production", "security", "performance", "review", "WMF" -->

Requirements and process for deploying extensions to Wikimedia production wikis (Wikipedia, Wiktionary, etc.).

## Overview

Deploying to Wikimedia Foundation (WMF) wikis requires extensive review and testing. The process can take months to years depending on extension complexity, security implications, and available reviewer capacity.

**Important**: This is for Wikimedia-hosted wikis only. Third-party installations have different requirements.

## Prerequisites

### 1. Extension Maturity

- ✓ Stable, tested codebase
- ✓ Active maintenance and support
- ✓ Clear use case and value proposition
- ✓ Community consensus (if user-facing)

### 2. Code Quality

- ✓ Follows [MediaWiki coding conventions](https://www.mediawiki.org/wiki/Manual:Coding_conventions)
- ✓ Comprehensive PHPDoc comments
- ✓ No deprecated API usage
- ✓ Passes automated linting (phpcs, jshint, etc.)

### 3. Testing

- ✓ PHPUnit tests with good coverage
- ✓ Integration tests
- ✓ Manual testing on multiple wikis
- ✓ Performance testing (see Performance section)

### 4. Documentation

- ✓ Complete extension documentation page on mediawiki.org
- ✓ Help pages for users (if applicable)
- ✓ Technical documentation for developers
- ✓ All messages documented in qqq.json

### 5. Security

- ✓ Security review completed
- ✓ No SQL injection vulnerabilities
- ✓ No XSS vulnerabilities
- ✓ Proper input validation and output escaping
- ✓ CSRF protection for state-changing operations

## Deployment Process

### Step 1: Create Phabricator Task

Create a task in [Phabricator](https://phabricator.wikimedia.org/):

**Task template**:
```
Title: Deploy Extension:MyExtension to production

Description:
Extension: https://www.mediawiki.org/wiki/Extension:MyExtension
Repository: https://gerrit.wikimedia.org/r/plugins/gitiles/mediawiki/extensions/MyExtension

Purpose:
[Clear explanation of what the extension does and why it's needed]

Proposed deployment:
- Test wikis: testwiki, test2wiki
- Beta cluster: Yes
- Initial production wikis: [specific wikis or wiki groups]
- Full deployment: [timeline]

Security considerations:
[Any security-relevant features, data handling, etc.]

Performance impact:
[Expected performance impact, mitigation strategies]

Dependencies:
[Other extensions, services, or infrastructure requirements]

Configuration:
[Any required configuration in wmf-config]
```

**Tags**: Add appropriate project tags (MediaWiki-extensions, Security-Team if sensitive, Performance-Team if impact expected)

### Step 2: Code Review

All code must go through Gerrit review:

1. **Submit patches**: Push code to Gerrit
2. **Address feedback**: Respond to reviewer comments
3. **Iterate**: Update patches based on feedback
4. **Get approval**: Receive +2 from authorized reviewer

**Review criteria**:
- Code quality and style
- Security implications
- Performance impact
- Backward compatibility
- Test coverage

### Step 3: Security Review

For extensions handling sensitive data, user content, or authentication:

1. Request security team review in Phabricator
2. Address security concerns
3. Document security measures
4. Get security team sign-off

**Security checklist**:
- [ ] All user input validated
- [ ] All output escaped appropriately
- [ ] SQL queries use parameterized statements
- [ ] CSRF tokens used for state changes
- [ ] Permission checks for all actions
- [ ] No information disclosure
- [ ] Secure defaults
- [ ] Audit logging for sensitive operations

### Step 4: Performance Review

Extensions must not degrade wiki performance:

1. **Measure baseline**: Test current performance
2. **Test with extension**: Measure performance impact
3. **Optimize**: Address bottlenecks
4. **Document impact**: Provide performance metrics

**Performance considerations**:
- Database query efficiency
- Caching strategy
- API response times
- Page load time impact
- Resource usage (memory, CPU)

### Step 5: Configuration

Add configuration to `wmf-config`:

1. **Create configuration patch**: Define settings in operations/mediawiki-config
2. **Test in beta**: Deploy to beta cluster first
3. **Review**: Get operations team review
4. **Gradual rollout**: Deploy to test wikis, then gradually to production

**Configuration example**:
```php
// In wmf-config/InitialiseSettings.php

'wgMyExtensionEnabled' => [
	'default' => false,
	'testwiki' => true,
	'test2wiki' => true,
],

'wgMyExtensionSetting' => [
	'default' => 'default-value',
	'enwiki' => 'en-specific-value',
],
```

### Step 6: Beta Cluster Deployment

Test on beta cluster before production:

1. Deploy to beta.wmflabs.org
2. Test all functionality
3. Monitor for errors
4. Fix issues before production

### Step 7: Staged Production Rollout

**Never deploy to all wikis at once**. Use staged rollout:

1. **Test wikis**: testwiki, test2wiki (few users, low risk)
2. **Small wikis**: Selected small wikis (monitor closely)
3. **Medium wikis**: Gradual expansion
4. **Large wikis**: Major wikis like enwiki (after proven stable)

**Rollout timeline**: Minimum 1 week between stages, often longer.

### Step 8: Monitoring

After deployment, monitor:

- Error logs
- Performance metrics
- User reports
- Database performance
- API usage

**Rollback plan**: Be prepared to disable extension if issues arise.

## Code Requirements

### Security

#### Input Validation

```php
// ✓ Validate all user input
$input = $request->getText( 'input' );
if ( !preg_match( '/^[a-zA-Z0-9_-]+$/', $input ) ) {
	throw new InvalidArgumentException( 'Invalid input format' );
}
```

#### Output Escaping

```php
// ✓ Escape HTML output
$output->addHTML( Html::element( 'div', [], $userInput ) );

// ✓ Escape in messages
$msg = $this->msg( 'key', $userInput )->escaped();

// ✗ Never do this
$output->addHTML( "<div>$userInput</div>" ); // XSS vulnerability!
```

#### SQL Safety

```php
// ✓ Use parameterized queries
$dbr->select(
	'myextension_table',
	'*',
	[ 'field' => $userInput ], // Automatically escaped
	__METHOD__
);

// ✗ Never concatenate user input
$sql = "SELECT * FROM table WHERE field = '$userInput'"; // SQL injection!
```

#### CSRF Protection

```php
// For forms
$form = HTMLForm::factory( 'ooui', $formDescriptor, $this->getContext() );
// Token automatically added

// For custom forms
$token = $this->getUser()->getEditToken();
// Include token in form, verify on submission
if ( !$this->getUser()->matchEditToken( $request->getVal( 'token' ) ) ) {
	// Invalid token, reject
}
```

#### Permission Checks

```php
// Check permissions before actions
if ( !$this->getUser()->isAllowed( 'myextension-action' ) ) {
	throw new PermissionsError( 'myextension-action' );
}

// For special pages
public function __construct() {
	parent::__construct( 'MyPage', 'myextension-use' ); // Require right
}
```

### Performance

#### Database Optimization

```php
// ✓ Use DB_REPLICA for reads
$dbr = wfGetDB( DB_REPLICA );

// ✓ Select only needed fields
$dbr->select( 'table', [ 'id', 'name' ], $conds, __METHOD__ );

// ✓ Use appropriate indexes
// Add index on frequently queried columns

// ✓ Limit result sets
$dbr->select( 'table', '*', $conds, __METHOD__, [ 'LIMIT' => 100 ] );

// ✗ Avoid SELECT *
// ✗ Avoid queries in loops
// ✗ Avoid full table scans
```

#### Caching

```php
// Use WANObjectCache for expensive operations
$cache = MediaWikiServices::getInstance()->getMainWANObjectCache();
$key = $cache->makeKey( 'myextension', 'data', $id );

$data = $cache->getWithSetCallback(
	$key,
	$cache::TTL_HOUR,
	function () use ( $id ) {
		// Expensive operation here
		return $this->fetchData( $id );
	}
);
```

#### Lazy Loading

```php
// Only load resources when needed
public function onBeforePageDisplay( $out, $skin ): void {
	// Only on specific pages
	if ( $out->getTitle()->inNamespace( NS_MAIN ) ) {
		$out->addModules( 'ext.myextension' );
	}
}
```

#### Job Queue

```php
// Heavy processing in jobs, not in requests
$job = new MyJob( $title, $params );
JobQueueGroup::singleton()->push( $job );
```

### Compatibility

#### MediaWiki Version Support

```json
{
	"requires": {
		"MediaWiki": ">= 1.39.0"
	}
}
```

Support current and at least one previous LTS version.

#### Backward Compatibility

Don't break existing installations:
- Maintain database schema migrations
- Keep old configuration options with deprecation notices
- Provide upgrade paths

#### Forward Compatibility

Avoid deprecated APIs:
```php
// ✓ Use modern APIs
MediaWikiServices::getInstance()->getMainConfig();

// ✗ Don't use globals directly
global $wgSomeSetting; // Deprecated pattern
```

### Testing

#### PHPUnit Tests

```php
class MyExtensionTest extends MediaWikiIntegrationTestCase {
	protected $tablesUsed = [ 'myextension_table' ];
	
	public function testFeature() {
		$result = MyExtension::doSomething( $input );
		$this->assertEquals( $expected, $result );
	}
}
```

**Coverage requirements**: Aim for >80% code coverage

#### Integration Tests

Test extension with:
- Other extensions enabled
- Different configurations
- Various user permissions
- Multiple wikis/languages

#### Load Testing

For extensions expecting high traffic:
- Simulate realistic load
- Measure response times
- Identify bottlenecks
- Test caching effectiveness

### Documentation

#### Extension Page

Minimum documentation on mediawiki.org:

```wiki
{{Extension
|name        = MyExtension
|status      = stable
|author      = Your Name
|description = What it does
|version     = 1.0.0
|license     = GPL-2.0-or-later
}}

== Features ==
* Feature 1
* Feature 2

== Installation ==
{{ExtensionInstall}}

== Configuration ==
; <code>$wgMyExtensionSetting</code>
: Description and default value

== Usage ==
How to use the extension

== See also ==
* Related pages
```

#### Code Documentation

```php
/**
 * Process user input and store result
 * 
 * @param string $input User-provided input
 * @param User $user Current user
 * @return bool True on success, false on failure
 * @throws InvalidArgumentException If input is invalid
 */
public function processInput( $input, $user ) {
	// Implementation
}
```

#### Message Documentation

Complete qqq.json for all messages:
```json
{
	"myextension-message": "Description of where and how this message is used. Parameters:\n* $1 - First parameter description\n* $2 - Second parameter description"
}
```

## Common Blockers

### 1. Security Vulnerabilities

Most common issues:
- XSS vulnerabilities (unescaped output)
- SQL injection (string concatenation)
- CSRF attacks (no token validation)
- Permission bypasses (missing checks)

**Solution**: Thorough security review and testing

### 2. Performance Problems

Common issues:
- Expensive database queries
- No caching
- Resources loaded on every page
- Jobs blocking requests

**Solution**: Performance profiling and optimization

### 3. Incomplete Testing

Issues:
- No unit tests
- Untested edge cases
- No integration testing
- Insufficient load testing

**Solution**: Comprehensive test suite

### 4. Poor Documentation

Problems:
- Missing configuration docs
- No usage examples
- Undocumented messages
- No deployment notes

**Solution**: Complete documentation

### 5. Code Quality

Issues:
- Doesn't follow coding conventions
- Uses deprecated APIs
- Poor error handling
- Unclear code structure

**Solution**: Code review and refactoring

## Timeline Expectations

**Typical deployment timeline**:

- Initial proposal: Submit
- Code review: 1-4 weeks (iterative)
- Security review: 1-8 weeks
- Beta deployment: 1-2 weeks testing
- Test wiki deployment: 1 week
- Gradual rollout: 2-8 weeks
- Full deployment: Several months

**Total**: 3 months to 2+ years

**Factors affecting timeline**:
- Extension complexity
- Security sensitivity
- Performance impact
- Reviewer availability
- Number of revisions needed
- Community feedback

## Maintenance After Deployment

### Ongoing Responsibilities

- Monitor error logs
- Respond to bug reports
- Address security issues promptly
- Update for new MediaWiki versions
- Review and merge contributions
- Keep documentation current

### Updates and Changes

For deployed extensions:
- All changes go through code review
- Security-sensitive changes need security review
- Performance-impacting changes need testing
- Configuration changes go through wmf-config
- Gradual rollout for significant changes

## Resources

- **Deployment documentation**: https://wikitech.wikimedia.org/wiki/How_to_deploy_code
- **Security best practices**: https://www.mediawiki.org/wiki/Security_for_developers
- **Performance guidelines**: https://www.mediawiki.org/wiki/Performance
- **Wikimedia-specific guide**: https://www.mediawiki.org/wiki/Writing_an_extension_for_deployment
- **Phabricator**: https://phabricator.wikimedia.org/
- **Gerrit**: https://gerrit.wikimedia.org/

## Contact

- **Phabricator**: Create tasks with appropriate tags
- **IRC**: #wikimedia-dev on Libera.Chat
- **Mailing list**: wikitech-l@lists.wikimedia.org
- **Technical blog**: https://techblog.wikimedia.org/

## Summary Checklist

Before requesting deployment:

- [ ] Extension is stable and well-tested
- [ ] Comprehensive documentation exists
- [ ] All security requirements met
- [ ] Performance impact measured and acceptable
- [ ] Code follows MediaWiki conventions
- [ ] PHPUnit tests with good coverage
- [ ] All messages documented in qqq.json
- [ ] No deprecated API usage
- [ ] Configuration requirements documented
- [ ] Phabricator task created
- [ ] Code reviewed and approved
- [ ] Security review completed (if applicable)
- [ ] Tested on beta cluster
- [ ] Rollout plan defined
- [ ] Monitoring plan in place
- [ ] Rollback procedure documented

**Remember**: Wikimedia deployment is a privilege, not a right. Be patient, responsive to feedback, and committed to maintaining high quality standards.
