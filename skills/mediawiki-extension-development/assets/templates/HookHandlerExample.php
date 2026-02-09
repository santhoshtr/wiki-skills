<?php
/**
 * Example hook handler for MediaWiki extension
 * 
 * Demonstrates modern hook handler pattern with:
 * - Interface implementation for type safety
 * - Dependency injection via services
 * - Multiple hooks in one handler
 * - Proper documentation
 */

namespace MediaWiki\Extension\MyExtension\Hooks;

use MediaWiki\Hook\BeforePageDisplayHook;
use MediaWiki\Hook\ParserFirstCallInitHook;
use MediaWiki\Page\Hook\PageSaveCompleteHook;
use MediaWiki\Revision\RevisionRecord;
use OutputPage;
use Parser;
use ParserOutput;
use Skin;
use User;
use WANObjectCache;
use WikiPage;

/**
 * Main hook handler for MyExtension
 * 
 * Implements multiple hook interfaces for different extension points.
 */
class MainHookHandler implements
	BeforePageDisplayHook,
	ParserFirstCallInitHook,
	PageSaveCompleteHook
{
	/** @var WANObjectCache */
	private $cache;
	
	/**
	 * Constructor with dependency injection
	 * 
	 * Services are injected via extension.json HookHandlers section.
	 * 
	 * @param WANObjectCache $cache WAN object cache service
	 */
	public function __construct( WANObjectCache $cache ) {
		$this->cache = $cache;
	}
	
	/**
	 * Handle BeforePageDisplay hook
	 * 
	 * Called before page HTML is sent to browser. Use to add CSS/JS modules,
	 * modify headers, or inject HTML.
	 * 
	 * @param OutputPage $out OutputPage object
	 * @param Skin $skin Skin object
	 * @return void
	 */
	public function onBeforePageDisplay( $out, $skin ): void {
		$title = $out->getTitle();
		
		// Only load on main namespace pages
		if ( !$title->inNamespace( NS_MAIN ) ) {
			return;
		}
		
		// Add JavaScript and CSS modules
		$out->addModules( 'ext.myextension.init' );
		$out->addModuleStyles( 'ext.myextension.styles' );
		
		// Add JavaScript configuration
		$out->addJsConfigVars( [
			'myExtensionEnabled' => true,
			'myExtensionVersion' => '1.0',
		] );
		
		// Add custom HTML to page
		$out->addHTML( '<div class="myextension-notice">' .
			wfMessage( 'myextension-page-notice' )->escaped() .
			'</div>'
		);
	}
	
	/**
	 * Handle ParserFirstCallInit hook
	 * 
	 * Called when parser is initialized. Use to register parser functions,
	 * tags, and variables.
	 * 
	 * @param Parser $parser Parser object
	 * @return void
	 */
	public function onParserFirstCallInit( $parser ) {
		// Register custom tag: <myextension>content</myextension>
		$parser->setHook( 'myextension', [ $this, 'renderTag' ] );
		
		// Register parser function: {{#myfunction:arg1|arg2}}
		$parser->setFunctionHook( 'myfunction', [ $this, 'renderFunction' ] );
	}
	
	/**
	 * Render custom tag
	 * 
	 * @param string $input Content between tags
	 * @param array $args Tag attributes
	 * @param Parser $parser Parser object
	 * @param \PPFrame $frame Parser frame
	 * @return string HTML output
	 */
	public function renderTag( $input, array $args, $parser, $frame ) {
		// Get attributes with defaults
		$color = $args['color'] ?? 'black';
		$size = $args['size'] ?? 'normal';
		
		// Validate input
		if ( empty( trim( $input ) ) ) {
			return '<div class="error">' .
				wfMessage( 'myextension-tag-empty' )->escaped() .
				'</div>';
		}
		
		// Build output
		$classes = [ 'myextension-output', "size-$size" ];
		$styles = "color: " . htmlspecialchars( $color ) . ";";
		
		$output = \Html::openElement( 'div', [
			'class' => implode( ' ', $classes ),
			'style' => $styles,
		] );
		
		// Parse wikitext in content
		$parsed = $parser->recursiveTagParse( $input, $frame );
		$output .= $parsed;
		
		$output .= \Html::closeElement( 'div' );
		
		// Add tracking category
		$parser->addTrackingCategory( 'myextension-pages-category' );
		
		return $output;
	}
	
	/**
	 * Render parser function
	 * 
	 * @param Parser $parser Parser object
	 * @param string $arg1 First argument
	 * @param string $arg2 Second argument (optional)
	 * @return array [ output, options ]
	 */
	public function renderFunction( $parser, $arg1 = '', $arg2 = '' ) {
		// Process arguments
		$result = strtoupper( $arg1 );
		if ( $arg2 ) {
			$result .= ' - ' . strtolower( $arg2 );
		}
		
		// Return array with output and parsing options
		return [
			$result,
			'noparse' => false,  // Parse result as wikitext
			'isHTML' => false,   // Result is not HTML
		];
	}
	
	/**
	 * Handle PageSaveComplete hook
	 * 
	 * Called after page is saved successfully. Use for logging, notifications,
	 * cache invalidation, or triggering workflows.
	 * 
	 * @param WikiPage $wikiPage Page that was saved
	 * @param User $user User who saved the page
	 * @param string $summary Edit summary
	 * @param int $flags Edit flags
	 * @param RevisionRecord $revisionRecord New revision
	 * @param \MediaWiki\Storage\EditResult $editResult Edit result object
	 * @return void
	 */
	public function onPageSaveComplete(
		$wikiPage,
		$user,
		$summary,
		$flags,
		$revisionRecord,
		$editResult
	) {
		$title = $wikiPage->getTitle();
		
		// Only process pages in main namespace
		if ( !$title->inNamespace( NS_MAIN ) ) {
			return;
		}
		
		// Log edit to custom table
		$this->logEdit( $wikiPage, $user, $revisionRecord );
		
		// Invalidate cache for this page
		$this->invalidateCache( $title->getArticleID() );
		
		// Queue background job for processing
		$this->queueProcessingJob( $wikiPage, $revisionRecord );
	}
	
	/**
	 * Log edit to custom database table
	 * 
	 * @param WikiPage $wikiPage Page that was saved
	 * @param User $user User who saved
	 * @param RevisionRecord $revisionRecord New revision
	 */
	private function logEdit( WikiPage $wikiPage, User $user, RevisionRecord $revisionRecord ) {
		$dbw = wfGetDB( DB_PRIMARY );
		
		$dbw->insert(
			'myextension_edits',
			[
				'edit_page_id' => $wikiPage->getId(),
				'edit_page_title' => $wikiPage->getTitle()->getPrefixedText(),
				'edit_user_id' => $user->getId(),
				'edit_user_name' => $user->getName(),
				'edit_revision_id' => $revisionRecord->getId(),
				'edit_timestamp' => $dbw->timestamp(),
			],
			__METHOD__
		);
	}
	
	/**
	 * Invalidate cache for page
	 * 
	 * @param int $pageId Page ID
	 */
	private function invalidateCache( $pageId ) {
		$key = $this->cache->makeKey( 'myextension', 'pagedata', $pageId );
		$this->cache->delete( $key );
	}
	
	/**
	 * Queue background job for processing
	 * 
	 * @param WikiPage $wikiPage Page that was saved
	 * @param RevisionRecord $revisionRecord New revision
	 */
	private function queueProcessingJob( WikiPage $wikiPage, RevisionRecord $revisionRecord ) {
		// Example: Queue job to update search index or external system
		$job = new \MediaWiki\Extension\MyExtension\Jobs\ProcessPageJob(
			$wikiPage->getTitle(),
			[
				'revId' => $revisionRecord->getId(),
				'pageId' => $wikiPage->getId(),
			]
		);
		
		\JobQueueGroup::singleton()->push( $job );
	}
}
